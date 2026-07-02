<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\EscrowLedger;
use App\Models\User;
use App\Models\SellerProfile;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OrderConfirmationController extends Controller
{
    /**
     * Financial ledger service for handling escrow operations
     */
    protected FinancialLedgerService $financialLedgerService;

    /**
     * Constructor - Initialize financial ledger service
     */
    public function __construct(FinancialLedgerService $financialLedgerService)
    {
        $this->financialLedgerService = $financialLedgerService;
    }

    /**
     * Confirm delivery and process wallet payout for buyer ($FR21, $FR10, $FR22)
     * Phase 9: Buyer Delivery Confirmation & Wallet Payout Engine
     */
    public function confirmDelivery(Request $request, int $orderItemId): JsonResponse
    {
        try {
            return DB::transaction(function () use ($request, $orderItemId) {
                
                // Validate request data
                $validatedData = $this->validateDeliveryConfirmation($request);
                
                // Load order item with necessary relationships
                $orderItem = OrderItem::with([
                    'order.buyer', 
                    'seller.sellerProfile', 
                    'product',
                    'escrowLedger'
                ])
                ->lockForUpdate() // Prevent concurrent modifications
                ->findOrFail($orderItemId);

                // Authorization Guard: Ensure authenticated user is the buyer ($FR21)
                $this->validateBuyerAuthorization($orderItem);

                // Validate order item is eligible for delivery confirmation
                $this->validateDeliveryEligibility($orderItem);

                // Locate and update escrow ledger status ($FR10)
                $escrowEntry = $this->processEscrowStatusShift($orderItem);

                // Credit seller wallet with vendor amount (Wallet Update Engine)
                $this->processWalletPayout($orderItem, $escrowEntry);

                // Update item delivery status ($FR22)
                $this->updateDeliveryStatus($orderItem, $validatedData);

                // Log successful delivery confirmation for audit trail
                $this->logDeliveryConfirmation($orderItem, $escrowEntry);

                return response()->json([
                    'success' => true,
                    'message' => 'Delivery confirmed successfully. Seller payment has been released.',
                    'order_item_id' => $orderItemId,
                    'order_number' => $orderItem->order->order_number,
                    'product_name' => $orderItem->product_name,
                    'seller_name' => $orderItem->seller->full_name,
                    'vendor_amount_released' => number_format($escrowEntry->vendor_amount_held_tsh, 2) . ' Tsh',
                    'delivery_status' => 'delivered',
                    'confirmed_at' => now()->toISOString()
                ]);

            });
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Delivery confirmation failed', [
                'order_item_id' => $orderItemId,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Delivery confirmation failed. Please try again.',
                'error_code' => 'DELIVERY_CONFIRMATION_FAILED'
            ], 500);
        }
    }

    /**
     * Validate delivery confirmation request data
     */
    private function validateDeliveryConfirmation(Request $request): array
    {
        $rules = [
            'confirmation_notes' => 'nullable|string|max:500',
            'rating' => 'nullable|integer|min:1|max:5',
            'review_comment' => 'nullable|string|max:1000'
        ];

        $messages = [
            'rating.min' => 'Rating must be at least 1 star',
            'rating.max' => 'Rating cannot exceed 5 stars',
            'confirmation_notes.max' => 'Confirmation notes cannot exceed 500 characters',
            'review_comment.max' => 'Review comment cannot exceed 1000 characters'
        ];

        return $request->validate($rules, $messages);
    }

    /**
     * Authorization Guard: Ensure authenticated user is the buyer ($FR21)
     */
    private function validateBuyerAuthorization(OrderItem $orderItem): void
    {
        $authenticatedUserId = Auth::id();
        $orderBuyerId = $orderItem->order->buyer_id;

        if ($authenticatedUserId !== $orderBuyerId) {
            throw new \Exception(
                "Authorization failed. Only the buyer who placed this order can confirm delivery. " .
                "Expected buyer ID: {$orderBuyerId}, Authenticated user ID: {$authenticatedUserId}"
            );
        }

        // Additional check: Ensure user has buyer role
        if (Auth::user()->role !== 'buyer') {
            throw new \Exception("Access denied. Buyer role required for delivery confirmation.");
        }

        Log::info('Buyer authorization validated', [
            'order_item_id' => $orderItem->id,
            'order_id' => $orderItem->order_id,
            'buyer_id' => $orderBuyerId,
            'authenticated_user_id' => $authenticatedUserId
        ]);
    }

    /**
     * Validate order item is eligible for delivery confirmation
     */
    private function validateDeliveryEligibility(OrderItem $orderItem): void
    {
        // Check if already delivered
        if ($orderItem->tracking_status === OrderItem::TRACKING_STATUS_DELIVERED) {
            throw new \Exception("This item has already been marked as delivered.");
        }

        // Check if order item is cancelled
        if ($orderItem->tracking_status === OrderItem::TRACKING_STATUS_CANCELLED) {
            throw new \Exception("Cannot confirm delivery for cancelled items.");
        }

        // Check if escrow is still held
        if ($orderItem->escrow_state !== OrderItem::ESCROW_STATE_HELD) {
            throw new \Exception("Escrow funds are not in held status. Current state: {$orderItem->escrow_state}");
        }

        // Check if item should be in processing or shipped status
        $allowedStatuses = [
            OrderItem::TRACKING_STATUS_PROCESSING,
            OrderItem::TRACKING_STATUS_CONFIRMED,
            OrderItem::TRACKING_STATUS_SHIPPED
        ];

        if (!in_array($orderItem->tracking_status, $allowedStatuses)) {
            throw new \Exception("Item must be in processing, confirmed, or shipped status to confirm delivery. Current status: {$orderItem->tracking_status}");
        }
    }

    /**
     * Escrow Status Shift: Change escrow status from 'held' to 'released' ($FR10)
     */
    private function processEscrowStatusShift(OrderItem $orderItem): EscrowLedger
    {
        // Locate corresponding escrow ledger entry
        $escrowEntry = EscrowLedger::where('order_item_id', $orderItem->id)
            ->where('status', EscrowLedger::STATUS_HELD)
            ->lockForUpdate()
            ->first();

        if (!$escrowEntry) {
            throw new \Exception("No held escrow entry found for order item ID: {$orderItem->id}");
        }

        // Validate escrow amounts
        if ($escrowEntry->vendor_amount_held_tsh <= 0) {
            throw new \Exception("Invalid vendor amount in escrow: {$escrowEntry->vendor_amount_held_tsh}");
        }

        // Change status from 'held' to 'released'
        $escrowEntry->update([
            'status' => EscrowLedger::STATUS_RELEASED,
            'released_at' => now(),
            'notes' => 'Released via buyer delivery confirmation'
        ]);

        Log::info('Escrow status shifted to released', [
            'escrow_ledger_id' => $escrowEntry->id,
            'order_item_id' => $orderItem->id,
            'vendor_amount' => $escrowEntry->vendor_amount_held_tsh,
            'commission_amount' => $escrowEntry->commission_held_tsh,
            'released_at' => $escrowEntry->released_at
        ]);

        return $escrowEntry;
    }

    /**
     * Wallet Update Engine: Credit vendor amount to seller's wallet
     */
    private function processWalletPayout(OrderItem $orderItem, EscrowLedger $escrowEntry): void
    {
        $seller = $orderItem->seller;
        $sellerProfile = $seller->sellerProfile;

        if (!$sellerProfile) {
            throw new \Exception("Seller profile not found for user ID: {$seller->id}");
        }

        $vendorAmount = $escrowEntry->vendor_amount_held_tsh;
        $previousBalance = $sellerProfile->wallet_balance_tsh ?? 0;
        $newBalance = $previousBalance + $vendorAmount;

        // Credit the vendor amount to seller's wallet
        $sellerProfile->update([
            'wallet_balance_tsh' => $newBalance,
            'lifetime_sales_tsh' => ($sellerProfile->lifetime_sales_tsh ?? 0) + $vendorAmount
        ]);

        Log::info('Seller wallet credited successfully', [
            'seller_id' => $seller->id,
            'seller_name' => $seller->full_name,
            'order_item_id' => $orderItem->id,
            'vendor_amount_credited' => $vendorAmount,
            'previous_balance' => $previousBalance,
            'new_balance' => $newBalance,
            'lifetime_sales' => $sellerProfile->lifetime_sales_tsh
        ]);
    }

    /**
     * Item Delivery Status: Update tracking status to 'delivered' ($FR22)
     */
    private function updateDeliveryStatus(OrderItem $orderItem, array $validatedData): void
    {
        // Update order item status to delivered
        $orderItem->update([
            'tracking_status' => OrderItem::TRACKING_STATUS_DELIVERED,
            'escrow_state' => OrderItem::ESCROW_STATE_RELEASED,
            'product_snapshot' => array_merge($orderItem->product_snapshot ?? [], [
                'delivery_confirmed_at' => now()->toISOString(),
                'confirmation_notes' => $validatedData['confirmation_notes'] ?? null,
                'buyer_rating' => $validatedData['rating'] ?? null,
                'buyer_review' => $validatedData['review_comment'] ?? null
            ])
        ]);

        // Update master order delivery status if all items are delivered
        $this->updateMasterOrderStatus($orderItem->order);

        Log::info('Order item delivery status updated', [
            'order_item_id' => $orderItem->id,
            'order_id' => $orderItem->order_id,
            'new_tracking_status' => OrderItem::TRACKING_STATUS_DELIVERED,
            'new_escrow_state' => OrderItem::ESCROW_STATE_RELEASED,
            'confirmation_notes' => $validatedData['confirmation_notes'] ?? null
        ]);
    }

    /**
     * Update master order status if all items are delivered
     */
    private function updateMasterOrderStatus(Order $masterOrder): void
    {
        $orderItems = $masterOrder->orderItems;
        $totalItems = $orderItems->count();
        $deliveredItems = $orderItems->where('tracking_status', OrderItem::TRACKING_STATUS_DELIVERED)->count();

        // If all items are delivered, mark the master order as delivered
        if ($totalItems > 0 && $deliveredItems === $totalItems) {
            $masterOrder->update([
                'order_status' => Order::STATUS_DELIVERED,
                'delivery_status' => Order::DELIVERY_STATUS_DELIVERED,
                'delivered_at' => now()
            ]);

            Log::info('Master order marked as delivered', [
                'order_id' => $masterOrder->id,
                'order_number' => $masterOrder->order_number,
                'total_items' => $totalItems,
                'delivered_items' => $deliveredItems,
                'delivered_at' => $masterOrder->delivered_at
            ]);
        }
    }

    /**
     * Log comprehensive delivery confirmation for audit trail
     */
    private function logDeliveryConfirmation(OrderItem $orderItem, EscrowLedger $escrowEntry): void
    {
        Log::info('Delivery confirmation completed successfully', [
            'phase' => 'Phase 9: Buyer Delivery Confirmation & Wallet Payout Engine',
            'order_item_id' => $orderItem->id,
            'order_id' => $orderItem->order_id,
            'order_number' => $orderItem->order->order_number,
            'product_id' => $orderItem->product_id,
            'product_name' => $orderItem->product_name,
            'buyer_id' => $orderItem->order->buyer_id,
            'buyer_name' => $orderItem->order->buyer->full_name,
            'seller_id' => $orderItem->seller_id,
            'seller_name' => $orderItem->seller->full_name,
            'escrow_ledger_id' => $escrowEntry->id,
            'commission_amount' => $escrowEntry->commission_held_tsh,
            'vendor_amount_released' => $escrowEntry->vendor_amount_held_tsh,
            'total_amount' => $escrowEntry->total_amount_tsh,
            'previous_tracking_status' => 'processing/confirmed/shipped',
            'new_tracking_status' => OrderItem::TRACKING_STATUS_DELIVERED,
            'previous_escrow_state' => OrderItem::ESCROW_STATE_HELD,
            'new_escrow_state' => OrderItem::ESCROW_STATE_RELEASED,
            'confirmed_at' => now()->toISOString(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }

    /**
     * Get delivery confirmation form data for buyer
     */
    public function getDeliveryConfirmationData(Request $request, int $orderItemId): JsonResponse
    {
        try {
            $orderItem = OrderItem::with([
                'order.buyer',
                'product',
                'seller.sellerProfile',
                'escrowLedger'
            ])->findOrFail($orderItemId);

            // Verify buyer authorization
            if (Auth::id() !== $orderItem->order->buyer_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. You can only view your own orders.'
                ], 403);
            }

            // Check if eligible for confirmation
            $isEligible = in_array($orderItem->tracking_status, [
                OrderItem::TRACKING_STATUS_PROCESSING,
                OrderItem::TRACKING_STATUS_CONFIRMED,
                OrderItem::TRACKING_STATUS_SHIPPED
            ]) && $orderItem->escrow_state === OrderItem::ESCROW_STATE_HELD;

            return response()->json([
                'success' => true,
                'order_item' => [
                    'id' => $orderItem->id,
                    'product_name' => $orderItem->product_name,
                    'product_image' => $orderItem->product->getImageUrl(),
                    'quantity' => $orderItem->quantity,
                    'unit_price' => number_format($orderItem->unit_price_tsh, 2) . ' Tsh',
                    'subtotal' => number_format($orderItem->subtotal_tsh, 2) . ' Tsh',
                    'tracking_status' => $orderItem->tracking_status,
                    'tracking_status_display' => $orderItem->tracking_status_display,
                    'seller_name' => $orderItem->seller->full_name,
                    'shop_name' => $orderItem->seller->sellerProfile->shop_name ?? 'N/A'
                ],
                'order' => [
                    'id' => $orderItem->order->id,
                    'order_number' => $orderItem->order->order_number,
                    'order_status' => $orderItem->order->order_status
                ],
                'confirmation_eligible' => $isEligible,
                'confirmation_message' => $isEligible 
                    ? 'This item is ready for delivery confirmation.'
                    : 'This item is not eligible for delivery confirmation at this time.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get delivery confirmation data', [
                'order_item_id' => $orderItemId,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load delivery confirmation data.'
            ], 500);
        }
    }

    /**
     * Get buyer's delivery confirmation history
     */
    public function getDeliveryHistory(Request $request): JsonResponse
    {
        try {
            $buyerId = Auth::id();
            
            $orderItems = OrderItem::with([
                'order',
                'product',
                'seller.sellerProfile',
                'escrowLedger'
            ])
            ->whereHas('order', function ($query) use ($buyerId) {
                $query->where('buyer_id', $buyerId);
            })
            ->where('tracking_status', OrderItem::TRACKING_STATUS_DELIVERED)
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

            return response()->json([
                'success' => true,
                'delivery_history' => $orderItems->map(function ($item) {
                    return [
                        'order_item_id' => $item->id,
                        'order_number' => $item->order->order_number,
                        'product_name' => $item->product_name,
                        'seller_name' => $item->seller->full_name,
                        'shop_name' => $item->seller->sellerProfile->shop_name ?? 'N/A',
                        'quantity' => $item->quantity,
                        'subtotal' => number_format($item->subtotal_tsh, 2) . ' Tsh',
                        'delivered_at' => $item->updated_at->toISOString(),
                        'confirmation_notes' => $item->product_snapshot['confirmation_notes'] ?? null,
                        'buyer_rating' => $item->product_snapshot['buyer_rating'] ?? null
                    ];
                }),
                'pagination' => [
                    'current_page' => $orderItems->currentPage(),
                    'total_pages' => $orderItems->lastPage(),
                    'total_items' => $orderItems->total(),
                    'per_page' => $orderItems->perPage()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get delivery history', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load delivery history.'
            ], 500);
        }
    }
}