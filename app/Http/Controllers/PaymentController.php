<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected $financialLedgerService;

    public function __construct(FinancialLedgerService $financialLedgerService)
    {
        $this->financialLedgerService = $financialLedgerService;
    }

    /**
     * Display payment page for a master order
     */
    public function showPaymentPage($masterOrderId): View
    {
        // Find the master order with all related data
        $masterOrder = Order::with([
            'orderItems.product.seller.sellerProfile',
            'orderItems.product.images',
            'orderItems.product.category',
            'buyer'
        ])
        ->where('id', $masterOrderId)
        ->where('buyer_id', Auth::id())
        ->where('is_master_order', true)
        ->firstOrFail();

        // Get all sub-orders for this master order
        $subOrders = Order::with(['orderItems.product.seller.sellerProfile'])
            ->where('master_order_id', $masterOrderId)
            ->where('is_master_order', false)
            ->get();

        // Calculate totals
        $subtotal = $masterOrder->orderItems->sum(function($item) {
            return $item->quantity * $item->unit_price_tsh;
        });
        
        $commission = $masterOrder->platform_commission_tsh ?? ($subtotal * 0.10);
        $deliveryFee = $masterOrder->delivery_fee_tsh ?? 0;
        $totalAmount = $subtotal + $commission + $deliveryFee;

        // Available payment methods for Tanzania
        $paymentMethods = [
            'mobile_money' => [
                'name' => 'Mobile Money',
                'providers' => [
                    'mpesa' => [
                        'name' => 'M-Pesa (Vodacom)',
                        'logo' => '/images/payments/mpesa.png',
                        'fee_rate' => 0.01, // 1%
                        'description' => 'Pay with your Vodacom M-Pesa account'
                    ],
                    'tigopesa' => [
                        'name' => 'Tigo Pesa',
                        'logo' => '/images/payments/tigopesa.png', 
                        'fee_rate' => 0.01,
                        'description' => 'Pay with your Tigo Pesa account'
                    ],
                    'halopesa' => [
                        'name' => 'HaloPesa (Halotel)',
                        'logo' => '/images/payments/halopesa.png',
                        'fee_rate' => 0.01,
                        'description' => 'Pay with your HaloPesa account'
                    ],
                    'airtelmoney' => [
                        'name' => 'Airtel Money',
                        'logo' => '/images/payments/airtelmoney.png',
                        'fee_rate' => 0.01,
                        'description' => 'Pay with your Airtel Money account'
                    ]
                ]
            ],
            'bank_transfer' => [
                'name' => 'Bank Transfer',
                'description' => 'Direct bank transfer (may take 1-3 business days)',
                'fee_rate' => 0.005, // 0.5%
                'banks' => [
                    'CRDB Bank',
                    'NMB Bank', 
                    'NBC Bank',
                    'Stanbic Bank',
                    'Standard Chartered Bank',
                    'Exim Bank',
                    'PBZ Bank'
                ]
            ],
            'cash_on_delivery' => [
                'name' => 'Cash on Delivery',
                'description' => 'Pay when you receive your order',
                'fee_rate' => 0.02, // 2% handling fee
                'available_regions' => ['Dar es Salaam', 'Arusha', 'Mwanza', 'Dodoma']
            ]
        ];

        return view('payments.payment', compact(
            'masterOrder',
            'subOrders',
            'subtotal',
            'commission', 
            'deliveryFee',
            'totalAmount',
            'paymentMethods'
        ));
    }

    /**
     * Process payment submission
     */
    public function processPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'master_order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:mobile_money,bank_transfer,cash_on_delivery',
            'payment_provider' => 'nullable|string|max:50',
            'phone_number' => 'nullable|string|max:15',
            'bank_name' => 'nullable|string|max:100',
            'reference_number' => 'nullable|string|max:100',
            'payment_notes' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();
        
        try {
            // Get master order
            $masterOrder = Order::with('orderItems')
                ->where('id', $validated['master_order_id'])
                ->where('buyer_id', Auth::id())
                ->where('is_master_order', true)
                ->firstOrFail();

            // Calculate payment amount
            $subtotal = $masterOrder->orderItems->sum(function($item) {
                return $item->quantity * $item->unit_price_tsh;
            });
            
            $commission = $masterOrder->platform_commission_tsh ?? ($subtotal * 0.10);
            $deliveryFee = $masterOrder->delivery_fee_tsh ?? 0;
            
            // Calculate payment method fee
            $paymentFee = $this->calculatePaymentFee(
                $subtotal + $commission + $deliveryFee, 
                $validated['payment_method'], 
                $validated['payment_provider'] ?? null
            );
            
            $totalAmount = $subtotal + $commission + $deliveryFee + $paymentFee;

            // Create payment record
            $payment = Payment::create([
                'order_id' => $masterOrder->id,
                'buyer_id' => Auth::id(),
                'seller_id' => null, // Master order payment
                'amount_tsh' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_provider' => $validated['payment_provider'],
                'payment_status' => $this->getInitialPaymentStatus($validated['payment_method']),
                'reference_number' => $validated['reference_number'] ?? $this->generatePaymentReference(),
                'phone_number' => $validated['phone_number'],
                'bank_name' => $validated['bank_name'],
                'notes' => $validated['payment_notes'],
                'fee_tsh' => $paymentFee,
                'processed_at' => $this->shouldAutoComplete($validated['payment_method']) ? now() : null,
                'confirmed_at' => null // Will be set when admin confirms
            ]);

            // Update master order payment status
            $masterOrder->update([
                'payment_status' => $payment->payment_status,
                'payment_method' => $validated['payment_method'],
                'total_amount_tsh' => $totalAmount
            ]);

            // Create transaction record
            Transaction::create([
                'buyer_id' => Auth::id(),
                'seller_id' => null,
                'order_id' => $masterOrder->id,
                'payment_id' => $payment->id,
                'transaction_type' => 'payment',
                'amount_tsh' => $totalAmount,
                'status' => 'pending',
                'reference_number' => $payment->reference_number,
                'description' => "Payment for Order #{$masterOrder->order_number}"
            ]);

            // Update sub-orders status
            Order::where('master_order_id', $masterOrder->id)
                ->where('is_master_order', false)
                ->update([
                    'payment_status' => $payment->payment_status,
                    'payment_method' => $validated['payment_method']
                ]);

            DB::commit();

            // Handle different payment methods
            $redirectRoute = $this->handlePaymentMethodLogic($payment, $request);
            
            return redirect()->route($redirectRoute, ['payment' => $payment->id])
                ->with('success', 'Payment submitted successfully! You will be notified when it\'s confirmed.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment processing failed', [
                'user_id' => Auth::id(),
                'order_id' => $validated['master_order_id'],
                'error' => $e->getMessage()
            ]);

            return back()->withErrors(['payment' => 'Payment processing failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Show payment success page
     */
    public function paymentSuccess($paymentId): View
    {
        $payment = Payment::with([
            'order.orderItems.product',
            'order.buyer',
            'transaction'
        ])
        ->where('id', $paymentId)
        ->where('buyer_id', Auth::id())
        ->firstOrFail();

        return view('payments.success', compact('payment'));
    }

    /**
     * Show payment confirmation page (for admin)
     */
    public function paymentConfirmation($paymentId): View
    {
        // Admin authorization is handled by route middleware
        
        $payment = Payment::with([
            'order.orderItems.product.seller',
            'order.buyer',
            'transaction'
        ])->findOrFail($paymentId);

        return view('payments.admin-confirmation', compact('payment'));
    }

    /**
     * Confirm payment (admin only)
     */
    public function confirmPayment(Request $request, $paymentId): RedirectResponse
    {
        // Admin authorization is handled by route middleware

        DB::beginTransaction();
        
        try {
            $payment = Payment::with('order.orderItems')->findOrFail($paymentId);
            
            // Update payment status
            $payment->update([
                'payment_status' => 'completed',
                'confirmed_at' => now(),
                'confirmed_by' => Auth::id(),
                'admin_notes' => $request->input('admin_notes')
            ]);

            // Update order status
            $payment->order->update([
                'payment_status' => 'completed',
                'status' => 'processing'
            ]);

            // Update transaction status
            if ($payment->transaction) {
                $payment->transaction->update(['status' => 'completed']);
            }

            // Create escrow entries for sellers
            $this->financialLedgerService->processOrderPaymentCompletion($payment);

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', 'Payment confirmed successfully! Sellers have been notified.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment confirmation failed', [
                'payment_id' => $paymentId,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return back()->withErrors(['confirmation' => 'Payment confirmation failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Calculate payment method fee
     */
    private function calculatePaymentFee(float $amount, string $method, ?string $provider = null): float
    {
        $feeRates = [
            'mobile_money' => 0.01, // 1%
            'bank_transfer' => 0.005, // 0.5%
            'cash_on_delivery' => 0.02 // 2%
        ];

        $feeRate = $feeRates[$method] ?? 0.01;
        return round($amount * $feeRate);
    }

    /**
     * Get initial payment status based on method
     */
    private function getInitialPaymentStatus(string $method): string
    {
        $statusMap = [
            'mobile_money' => 'pending',
            'bank_transfer' => 'pending', 
            'cash_on_delivery' => 'pending'
        ];

        return $statusMap[$method] ?? 'pending';
    }

    /**
     * Generate payment reference number
     */
    private function generatePaymentReference(): string
    {
        return 'PAY-' . strtoupper(Str::random(8)) . '-' . time();
    }

    /**
     * Check if payment method should auto-complete
     */
    private function shouldAutoComplete(string $method): bool
    {
        // For now, all payments require manual confirmation
        // In the future, integrate with actual payment gateways
        return false;
    }

    /**
     * Handle payment method specific logic
     */
    private function handlePaymentMethodLogic(Payment $payment, Request $request): string
    {
        // For now, all payments go to success page
        // In the future, redirect to external payment gateways
        return 'payments.success';
    }
}