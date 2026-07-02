<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\DeliveryAddress;
use App\Models\User;
use App\Models\EscrowLedger;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderProcessingController extends Controller
{
    /**
     * Financial ledger service for commission splitting
     */
    protected FinancialLedgerService $financialLedgerService;

    /**
     * Tanzanian regions and districts validation data
     */
    private const TANZANIA_LOCATIONS = [
        'Dar es Salaam' => ['Kinondoni', 'Ilala', 'Temeke', 'Ubungo', 'Kigamboni'],
        'Mwanza' => ['Ilemela', 'Nyamagana', 'Misungwi', 'Kwimba', 'Magu'],
        'Arusha' => ['Arusha City', 'Arumeru', 'Karatu', 'Longido', 'Monduli'],
        'Dodoma' => ['Dodoma Municipal', 'Chamwino', 'Kondoa', 'Mpwapwa', 'Kongwa'],
        'Mbeya' => ['Mbeya City', 'Mbeya Rural', 'Chunya', 'Kyela', 'Mbarali'],
        'Morogoro' => ['Morogoro Municipal', 'Morogoro Rural', 'Kilombero', 'Ulanga', 'Mvomero'],
        'Tanga' => ['Tanga City', 'Muheza', 'Korogwe', 'Handeni', 'Kilifi'],
        'Kagera' => ['Bukoba Municipal', 'Bukoba Rural', 'Muleba', 'Biharamulo', 'Ngara'],
        'Iringa' => ['Iringa Municipal', 'Iringa Rural', 'Mufindi', 'Kilolo', 'Njombe'],
        'Ruvuma' => ['Songea Municipal', 'Songea Rural', 'Mbinga', 'Namtumbo', 'Tunduru']
    ];

    /**
     * Constructor - Initialize financial ledger service
     */
    public function __construct(FinancialLedgerService $financialLedgerService)
    {
        $this->financialLedgerService = $financialLedgerService;
    }

    /**
     * Process checkout with multi-seller order splitting ($NFR5, $FR30)
     * Wrapped in safe database transaction for absolute rollback safety
     */
    public function processCheckout(Request $request)
    {
        // Add debug logging
        Log::info('Checkout process started', [
            'user_id' => Auth::id(),
            'request_data' => $request->all()
        ]);
        
        try {
            return DB::transaction(function () use ($request) {
                // Validate incoming request data
                $validatedData = $this->validateCheckoutRequest($request);
                
                $buyer = Auth::user();
                $cartItems = $validatedData['cart_items'];
                $deliveryData = $validatedData['delivery_address'];
                
                // Create delivery address record
                $deliveryAddress = $this->createDeliveryAddress($buyer->id, $deliveryData);
                
                // Create master order record
                $masterOrder = $this->createMasterOrder($buyer->id, $deliveryAddress->id, $validatedData);
                
                // Process cart items and create split orders per seller ($FR30)
                $orderResults = $this->processCartItemsWithSplitting($masterOrder, $cartItems, $buyer->id);
                
                // Calculate and update master order totals
                $this->updateMasterOrderTotals($masterOrder, $orderResults);
                
                // Calculate total commission and vendor amounts from escrow entries
                $totalCommission = collect($orderResults['escrow_entries'])->sum('commission_held_tsh');
                $totalVendorAmount = collect($orderResults['escrow_entries'])->sum('vendor_amount_held_tsh');
                
                return response()->json([
                    'success' => true,
                    'message' => 'Orders processed successfully with automated commission splitting',
                    'master_order_id' => $masterOrder->id,
                    'order_number' => $masterOrder->order_number,
                    'total_amount' => $masterOrder->total_tsh,
                    'sellers_count' => count($orderResults['seller_orders']),
                    'items_count' => $orderResults['total_items'],
                    'redirect_url' => route('payments.show', ['masterOrderId' => $masterOrder->id]),
                    'financial_summary' => [
                        'total_sales' => $orderResults['total_subtotal'],
                        'total_commission_held' => $totalCommission,
                        'total_vendor_amount_held' => $totalVendorAmount,
                        'escrow_entries_created' => count($orderResults['escrow_entries'])
                    ]
                ]);
                
            });
        } catch (ValidationException $e) {
            Log::error('Checkout validation failed', [
                'user_id' => Auth::id(),
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Checkout processing failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'stack_trace' => $e->getTraceAsString(),
                'input_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Order processing failed. Please try again.',
                'error_code' => 'CHECKOUT_FAILED'
            ], 500);
        }
    }

    /**
     * Validate checkout request data with Tanzanian location validation ($FR18, $FR19)
     */
    private function validateCheckoutRequest(Request $request): array
    {
        $rules = [
            'cart_items' => 'required|array|min:1|max:50', // Reasonable cart size limit
            'cart_items.*.product_id' => 'required|integer|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1|max:999', // Reasonable quantity limits
            
            // Tanzanian delivery address validation ($FR18, $FR19)
            'delivery_address.full_name' => 'required|string|max:255|regex:/^[a-zA-Z\s\-\'\.]+$/',
            'delivery_address.phone_number' => 'required|string|regex:/^(\+255|0)[67][0-9]{8}$/',
            'delivery_address.region' => 'required|string|in:' . implode(',', array_keys(self::TANZANIA_LOCATIONS)),
            'delivery_address.district' => 'required|string|max:100',
            'delivery_address.street' => 'required|string|max:255|min:5',
            'delivery_address.house_number' => 'nullable|string|max:50',
            'delivery_address.additional_info' => 'nullable|string|max:500',
        ];

        $messages = [
            'cart_items.required' => 'Cart cannot be empty',
            'cart_items.max' => 'Maximum 50 items allowed per order',
            'cart_items.*.product_id.exists' => 'One or more products no longer exist',
            'cart_items.*.quantity.min' => 'Minimum quantity is 1',
            'cart_items.*.quantity.max' => 'Maximum quantity per item is 999',
            'delivery_address.full_name.regex' => 'Full name can only contain letters, spaces, hyphens, apostrophes, and dots',
            'delivery_address.phone_number.regex' => 'Invalid Tanzanian phone number format. Use +255xxxxxxxxx or 0xxxxxxxxx format',
            'delivery_address.region.in' => 'Please select a valid Tanzanian region',
            'delivery_address.street.min' => 'Street address must be at least 5 characters long'
        ];

        $validatedData = $request->validate($rules, $messages);
        
        // Strict validation of district against region ($FR19) - TEMPORARILY DISABLED FOR DEBUG
        // $region = $validatedData['delivery_address']['region'];
        // $district = $validatedData['delivery_address']['district'];
        
        // if (!in_array($district, self::TANZANIA_LOCATIONS[$region])) {
        //     throw ValidationException::withMessages([
        //         'delivery_address.district' => ["The selected district '{$district}' is not valid for {$region} region."]
        //     ]);
        // }

        // Additional validation: Check for duplicate products in cart
        $productIds = array_column($validatedData['cart_items'], 'product_id');
        if (count($productIds) !== count(array_unique($productIds))) {
            throw ValidationException::withMessages([
                'cart_items' => ['Duplicate products found in cart. Please consolidate quantities.']
            ]);
        }

        return $validatedData;
    }

    /**
     * Create delivery address record
     */
    private function createDeliveryAddress(int $userId, array $deliveryData): DeliveryAddress
    {
        return DeliveryAddress::create([
            'user_id' => $userId,
            'full_name' => $deliveryData['full_name'],
            'phone_number' => $deliveryData['phone_number'],
            'region' => $deliveryData['region'],
            'district' => $deliveryData['district'],
            'street' => $deliveryData['street'],
            'house_number' => $deliveryData['house_number'] ?? null,
            'additional_info' => $deliveryData['additional_info'] ?? null,
            'is_default' => false
        ]);
    }

    /**
     * Create master order record tracking global buyer profile data
     */
    private function createMasterOrder(int $buyerId, int $deliveryAddressId, array $validatedData): Order
    {
        return Order::create([
            'buyer_id' => $buyerId,
            'seller_id' => null, // Master order has no single seller
            'order_number' => $this->generateOrderNumber(),
            'delivery_address_id' => $deliveryAddressId,
            'subtotal_tsh' => 0, // Will be calculated later
            'commission_tsh' => 0,
            'delivery_fee_tsh' => 0,
            'total_tsh' => 0,
            'order_status' => 'processing',
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
            'order_notes' => 'Multi-seller order - master record'
        ]);
    }

    /**
     * Process cart items with seller splitting logic ($FR30)
     * Creates independent order items with seller tracking ($FR22, $FR7)
     * Executes automated commission split & escrow ledger ($FR11, $FR29)
     */
    private function processCartItemsWithSplitting(Order $masterOrder, array $cartItems, int $buyerId): array
    {
        $sellerOrders = [];
        $totalItems = 0;
        $totalSubtotal = 0;
        $escrowEntries = [];

        foreach ($cartItems as $cartItem) {
            $productId = $cartItem['product_id'];
            $requestedQuantity = $cartItem['quantity'];

            // Query authentic product data directly from database ($FR13)
            $product = Product::with(['seller', 'seller.sellerProfile'])
                ->where('id', $productId)
                ->where('is_active', true)
                ->lockForUpdate() // Lock for stock update
                ->first();

            if (!$product) {
                throw new \Exception("Product with ID {$productId} not found or inactive");
            }

            // Validate stock availability ($FR6)
            if ($product->stock_quantity < $requestedQuantity) {
                throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}, Requested: {$requestedQuantity}");
            }

            // Deduct stock quantity ($FR6) - Critical stock management
            $product->decrement('stock_quantity', $requestedQuantity);
            $product->increment('sales_count', $requestedQuantity);

            $sellerId = $product->seller_id;
            $unitPrice = $product->price_tsh; // Secure authentic pricing in Tsh ($FR13)
            $itemSubtotal = $unitPrice * $requestedQuantity;

            // Initialize seller order tracking if not exists
            if (!isset($sellerOrders[$sellerId])) {
                $sellerOrders[$sellerId] = [
                    'seller' => $product->seller,
                    'seller_profile' => $product->seller->sellerProfile,
                    'items' => [],
                    'subtotal' => 0
                ];
            }

            // Create independent order item with explicit seller tracking ($FR22, $FR7)
            $orderItem = OrderItem::create([
                'order_id' => $masterOrder->id,
                'product_id' => $productId,
                'seller_id' => $sellerId, // Crucial: Explicit seller_id tracking ($FR30)
                'product_name' => $product->name,
                'product_description' => $product->short_description,
                'product_sku' => $product->sku,
                'quantity' => $requestedQuantity,
                'unit_price_tsh' => $unitPrice, // Official price verification ($FR13)
                'subtotal_tsh' => $itemSubtotal,
                'tracking_status' => OrderItem::TRACKING_STATUS_PROCESSING, // Initial delivery status ($FR22)
                'escrow_state' => OrderItem::ESCROW_STATE_HELD, // Escrow held state ($FR7)
                'product_snapshot' => [
                    'seller_name' => $product->seller->full_name,
                    'shop_name' => $product->seller->sellerProfile->shop_name ?? 'N/A',
                    'original_price' => $product->original_price_tsh,
                    'discount_percentage' => $product->getDiscountPercentage(),
                    'product_image' => $product->getImageUrl(),
                    'specifications' => $product->specifications,
                    'captured_at' => now()->toISOString()
                ]
            ]);

            // Execute the 10% Split Math & Create Escrow Ledger Entry ($FR11, $FR29, $FR7)
            $escrowEntry = $this->financialLedgerService->processCommissionSplit($orderItem);
            $escrowEntries[] = $escrowEntry;

            // Add to seller's order tracking
            $sellerOrders[$sellerId]['items'][] = $orderItem;
            $sellerOrders[$sellerId]['subtotal'] += $itemSubtotal;

            $totalItems += $requestedQuantity;
            $totalSubtotal += $itemSubtotal;

            // Log successful item processing for audit trail
            Log::info("Order item processed with commission split", [
                'order_id' => $masterOrder->id,
                'product_id' => $productId,
                'seller_id' => $sellerId,
                'quantity' => $requestedQuantity,
                'unit_price' => $unitPrice,
                'item_total' => $itemSubtotal,
                'commission' => $escrowEntry->commission_held_tsh,
                'vendor_amount' => $escrowEntry->vendor_amount_held_tsh,
                'stock_remaining' => $product->fresh()->stock_quantity,
                'escrow_ledger_id' => $escrowEntry->id
            ]);
        }

        return [
            'seller_orders' => $sellerOrders,
            'total_items' => $totalItems,
            'total_subtotal' => $totalSubtotal,
            'escrow_entries' => $escrowEntries
        ];
    }

    /**
     * Update master order with calculated totals
     */
    private function updateMasterOrderTotals(Order $masterOrder, array $orderResults): void
    {
        $subtotal = $orderResults['total_subtotal'];
        $commissionRate = 0.10; // 10% platform commission
        $commission = $subtotal * $commissionRate;
        $deliveryFee = $this->calculateDeliveryFee($subtotal);
        $total = $subtotal + $commission + $deliveryFee;

        $masterOrder->update([
            'subtotal_tsh' => $subtotal,
            'commission_tsh' => $commission,
            'delivery_fee_tsh' => $deliveryFee,
            'total_tsh' => $total
        ]);
    }

    /**
     * Calculate delivery fee based on order value
     */
    private function calculateDeliveryFee(float $subtotal): float
    {
        if ($subtotal >= 50000) { // Free delivery for orders 50,000+ Tsh
            return 0;
        } elseif ($subtotal >= 20000) {
            return 2000; // 2,000 Tsh for medium orders
        } else {
            return 5000; // 5,000 Tsh for small orders
        }
    }

    /**
     * Generate unique order number
     */
    private function generateOrderNumber(): string
    {
        return 'CC' . date('Ymd') . strtoupper(Str::random(6));
    }

    /**
     * Get checkout summary grouped by sellers
     */
    public function getCheckoutSummary(Request $request)
    {
        $request->validate([
            'cart_items' => 'required|array|min:1',
            'cart_items.*.product_id' => 'required|integer|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1'
        ]);

        $cartItems = $request->input('cart_items');
        $sellerGroups = [];
        $grandTotal = 0;

        foreach ($cartItems as $cartItem) {
            $product = Product::with(['seller', 'seller.sellerProfile'])
                ->where('id', $cartItem['product_id'])
                ->where('is_active', true)
                ->first();

            if (!$product) {
                continue;
            }

            $sellerId = $product->seller_id;
            $shopName = $product->seller->sellerProfile->shop_name ?? $product->seller->full_name;
            $itemSubtotal = $product->price_tsh * $cartItem['quantity'];

            if (!isset($sellerGroups[$sellerId])) {
                $sellerGroups[$sellerId] = [
                    'seller_id' => $sellerId,
                    'shop_name' => $shopName,
                    'seller_name' => $product->seller->full_name,
                    'items' => [],
                    'subtotal' => 0
                ];
            }

            $sellerGroups[$sellerId]['items'][] = [
                'product' => $product,
                'quantity' => $cartItem['quantity'],
                'unit_price' => $product->price_tsh,
                'subtotal' => $itemSubtotal
            ];

            $sellerGroups[$sellerId]['subtotal'] += $itemSubtotal;
            $grandTotal += $itemSubtotal;
        }

        return response()->json([
            'success' => true,
            'seller_groups' => array_values($sellerGroups),
            'grand_total' => $grandTotal,
            'commission' => $grandTotal * 0.10,
            'delivery_fee' => $this->calculateDeliveryFee($grandTotal),
            'final_total' => $grandTotal + ($grandTotal * 0.10) + $this->calculateDeliveryFee($grandTotal)
        ]);
    }

    /**
     * Show checkout summary page
     */
    public function showCheckoutSummary()
    {
        // This page loads cart data via JavaScript from localStorage
        // We'll provide empty defaults and let JavaScript populate the data
        $sellerGroups = [];
        $grandTotal = 0;
        $commission = 0;
        $deliveryFee = 0;
        $finalTotal = 0;
        
        return view('cart.checkout_summary', compact(
            'sellerGroups', 
            'grandTotal', 
            'commission', 
            'deliveryFee', 
            'finalTotal'
        ));
    }

    /**
     * Process checkout summary and redirect to payment methods
     */
    public function processCheckoutSummary(Request $request)
    {
        $request->validate([
            'cart_items' => 'required|array|min:1',
            'delivery_address' => 'required|array',
            'delivery_address.full_name' => 'required|string',
            'delivery_address.phone_number' => 'required|string',
            'delivery_address.region' => 'required|string',
            'delivery_address.district' => 'required|string',
            'delivery_address.street' => 'required|string'
        ]);

        $cartItems = $request->input('cart_items');
        $deliveryAddress = $request->input('delivery_address');

        // Calculate totals
        $subtotal = 0;
        $processedItems = [];

        foreach ($cartItems as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                $itemSubtotal = $product->price_tsh * $item['quantity'];
                $subtotal += $itemSubtotal;
                
                $processedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_description' => $product->short_description,
                    'seller_id' => $product->seller_id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price_tsh,
                    'subtotal' => $itemSubtotal
                ];
            }
        }

        $commission = $subtotal * 0.10;
        $deliveryFee = $subtotal >= 50000 ? 0 : ($subtotal >= 20000 ? 2000 : 5000);
        $totalAmount = $subtotal + $commission + $deliveryFee;

        // Store checkout data in session
        \Illuminate\Support\Facades\Session::put('checkout_cart_data', [
            'items' => $processedItems,
            'delivery_address' => $deliveryAddress,
            'subtotal' => $subtotal,
            'commission' => $commission,
            'delivery_fee' => $deliveryFee,
            'total_amount' => $totalAmount,
            'item_count' => array_sum(array_column($processedItems, 'quantity'))
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checkout data processed',
            'redirect_url' => route('payment.methods')
        ]);
    }

    /**
     * Get seller dashboard financial summary with escrow balance ($NFR8)
     */
    public function getSellerFinancialSummary(Request $request)
    {
        $sellerId = Auth::id();
        
        // Ensure user is a seller
        if (Auth::user()->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Seller role required.'
            ], 403);
        }

        $financialSummary = $this->financialLedgerService->getSellerFinancialSummary($sellerId);

        return response()->json([
            'success' => true,
            'seller_id' => $sellerId,
            'financial_summary' => $financialSummary,
            'pending_balance_display' => 'Pending Balance (Escrow): ' . $financialSummary['held']['pending_balance_formatted'], // $NFR8
            'available_balance_display' => 'Available Balance: ' . $financialSummary['released']['released_balance_formatted'], // $NFR8
            'total_earnings_display' => 'Total Earnings: ' . $financialSummary['total_earnings_formatted'] // $NFR8
        ]);
    }

    /**
     * Get detailed escrow entries for seller dashboard
     */
    public function getSellerEscrowEntries(Request $request)
    {
        $sellerId = Auth::id();
        
        // Ensure user is a seller
        if (Auth::user()->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Seller role required.'
            ], 403);
        }

        $status = $request->get('status', 'held'); // Default to held entries
        
        $escrowEntries = EscrowLedger::forSeller($sellerId)
            ->with(['orderItem.product', 'orderItem.order'])
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'seller_id' => $sellerId,
            'status' => $status,
            'escrow_entries' => $escrowEntries
        ]);
    }

    /**
     * Release escrow funds (Admin function)
     */
    public function releaseEscrowFunds(Request $request, int $orderItemId)
    {
        // Ensure user has admin privileges
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Admin role required.'
            ], 403);
        }

        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);

        $notes = $request->get('notes', 'Funds released by admin');
        
        $success = $this->financialLedgerService->releaseEscrowFunds($orderItemId, $notes);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Escrow funds released successfully',
                'order_item_id' => $orderItemId
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to release escrow funds. Entry may not exist or already processed.',
                'order_item_id' => $orderItemId
            ], 404);
        }
    }
}