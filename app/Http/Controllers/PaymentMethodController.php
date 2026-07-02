<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class PaymentMethodController extends Controller
{
    /**
     * Show payment method selection page
     */
    public function showPaymentMethods(Request $request)
    {
        // Get cart data from session or localStorage (we'll pass it via request)
        $cartData = Session::get('checkout_cart_data');
        
        if (!$cartData) {
            return redirect()->route('cart')->with('error', 'Your cart is empty or session expired.');
        }

        // Available payment methods for Tanzania
        $paymentMethods = [
            'mix_by_yas' => [
                'name' => 'Mix by Yas',
                'description' => 'Fast and secure mobile money payments',
                'logo' => '/images/payment-logos/mix-by-yas.jpg',
                'type' => 'mobile_money',
                'default' => true
            ],
            'vodacom_mpesa' => [
                'name' => 'Vodacom M-Pesa',
                'description' => 'Pay using your M-Pesa wallet',
                'logo' => '/images/payment-logos/mpesa.png',
                'type' => 'mobile_money',
                'default' => false
            ],
            'airtel_money' => [
                'name' => 'Airtel Money',
                'description' => 'Quick mobile money payments',
                'logo' => '/images/payment-logos/airtel-money.png',
                'type' => 'mobile_money',
                'default' => false
            ],
            'halopesa' => [
                'name' => 'HaloPesa',
                'description' => 'Secure mobile wallet payment',
                'logo' => '/images/payment-logos/halopesa.png',
                'type' => 'mobile_money',
                'default' => false
            ],
            'card_payment' => [
                'name' => 'Credit / Debit Card',
                'description' => 'Secure card payment',
                'logo' => '/images/payment-logos/visa-mastercard.svg',
                'type' => 'card',
                'default' => false
            ]
        ];

        return view('payments.payment-methods', compact('paymentMethods', 'cartData'));
    }

    /**
     * Process payment method selection and show payment details
     */
    public function showPaymentDetails(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'phone_number' => 'required_if:payment_method,mix_by_yas,vodacom_mpesa,airtel_money,halopesa|nullable|string'
        ]);

        $paymentMethod = $request->input('payment_method');
        $phoneNumber = $request->input('phone_number');
        
        // Get cart data
        $cartData = Session::get('checkout_cart_data');
        
        if (!$cartData) {
            return redirect()->route('cart')->with('error', 'Your cart session expired.');
        }

        // Generate order and transaction references
        $orderNumber = 'ORD-' . strtoupper(uniqid());
        $transactionId = 'TXN-' . strtoupper(uniqid());
        $referenceNumber = 'REF-' . mt_rand(100000, 999999);

        // Store payment details in session for processing
        Session::put('payment_details', [
            'payment_method' => $paymentMethod,
            'phone_number' => $phoneNumber,
            'order_number' => $orderNumber,
            'transaction_id' => $transactionId,
            'reference_number' => $referenceNumber,
            'amount' => $cartData['total_amount']
        ]);

        $paymentMethods = [
            'mix_by_yas' => [
                'name' => 'Mix by Yas',
                'logo' => '/images/payment-logos/mix-by-yas.jpg'
            ],
            'vodacom_mpesa' => [
                'name' => 'Vodacom M-Pesa',
                'logo' => '/images/payment-logos/mpesa.png'
            ],
            'airtel_money' => [
                'name' => 'Airtel Money',
                'logo' => '/images/payment-logos/airtel-money.png'
            ],
            'halopesa' => [
                'name' => 'HaloPesa',
                'logo' => '/images/payment-logos/halopesa.png'
            ],
            'card_payment' => [
                'name' => 'Credit / Debit Card',
                'logo' => '/images/payment-logos/visa-mastercard.svg'
            ]
        ];

        $selectedMethod = $paymentMethods[$paymentMethod];

        return view('payments.payment-details', compact(
            'selectedMethod', 
            'phoneNumber', 
            'orderNumber', 
            'transactionId', 
            'referenceNumber', 
            'cartData'
        ));
    }

    /**
     * Process demo payment
     */
    public function processPayment(Request $request)
    {
        $paymentDetails = Session::get('payment_details');
        $cartData = Session::get('checkout_cart_data');

        if (!$paymentDetails || !$cartData) {
            return response()->json([
                'success' => false,
                'message' => 'Payment session expired'
            ]);
        }

        try {
            // Simulate processing delay
            sleep(2);

            // Calculate commission (5% platform fee)
            $commissionRate = 0.05;
            $subtotal = $cartData['subtotal'];
            $commission = $subtotal * $commissionRate;
            $deliveryFee = $cartData['delivery_fee'] ?? 0;
            $totalAmount = $cartData['total_amount'];

            // For multi-seller scenarios, we'll create a master order without seller_id
            $sellerIds = collect($cartData['items'])->pluck('seller_id')->unique();
            $isSingleSeller = $sellerIds->count() === 1;
            $mainSellerId = $isSingleSeller ? $sellerIds->first() : null;

            // Create order record
            $order = \App\Models\Order::create([
                'order_number' => $paymentDetails['order_number'],
                'buyer_id' => Auth::id(),
                'seller_id' => $mainSellerId, // null for multi-seller orders
                'subtotal_tsh' => $subtotal,
                'commission_tsh' => $commission,
                'delivery_fee_tsh' => $deliveryFee,
                'total_tsh' => $totalAmount,
                'order_status' => 'confirmed',
                'payment_status' => 'paid',
                'delivery_status' => 'pending'
            ]);

            // Create order items
            foreach ($cartData['items'] as $item) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'seller_id' => $item['seller_id'] ?? 1,
                    'product_name' => $item['product_name'],
                    'product_description' => $item['product_description'] ?? '',
                    'quantity' => $item['quantity'],
                    'unit_price_tsh' => $item['unit_price'],
                    'subtotal_tsh' => $item['subtotal'],
                    'product_snapshot' => json_encode($item)
                ]);
            }

            // For multi-seller orders, create separate payments for each seller
            if (!$isSingleSeller) {
                // Group items by seller and create individual payments
                $itemsBySeller = collect($cartData['items'])->groupBy('seller_id');
                
                foreach ($itemsBySeller as $sellerId => $sellerItems) {
                    $sellerSubtotal = collect($sellerItems)->sum('subtotal');
                    $sellerCommission = $sellerSubtotal * $commissionRate;
                    $sellerAmount = $sellerSubtotal - $sellerCommission;
                    $sellerDeliveryFee = $deliveryFee / $itemsBySeller->count(); // Split delivery equally

                    \App\Models\Payment::create([
                        'order_id' => $order->id,
                        'buyer_id' => Auth::id(),
                        'seller_id' => $sellerId ?? 1,
                        'payment_method' => $this->mapPaymentMethod($paymentDetails['payment_method']),
                        'transaction_reference' => $paymentDetails['reference_number'] . '-S' . $sellerId,
                        'external_reference' => $paymentDetails['transaction_id'],
                        'amount_paid_tsh' => $sellerSubtotal + $sellerDeliveryFee,
                        'commission_tsh' => $sellerCommission,
                        'seller_amount_tsh' => $sellerAmount,
                        'platform_fee_tsh' => 0,
                        'payment_status' => 'completed',
                        'escrow_status' => 'held',
                        'payment_provider' => $paymentDetails['payment_method'],
                        'reference_number' => $paymentDetails['reference_number'] . '-S' . $sellerId,
                        'amount_tsh' => $sellerSubtotal + $sellerDeliveryFee,
                        'phone_number' => $paymentDetails['phone_number'],
                        'notes' => 'Demo payment - automatically approved',
                        'processed_at' => now()
                    ]);
                }
            } else {
                // Single seller - create one payment
                $sellerAmount = $subtotal - $commission;
                
                \App\Models\Payment::create([
                    'order_id' => $order->id,
                    'buyer_id' => Auth::id(),
                    'seller_id' => $mainSellerId ?? 1,
                    'payment_method' => $this->mapPaymentMethod($paymentDetails['payment_method']),
                    'transaction_reference' => $paymentDetails['reference_number'],
                    'external_reference' => $paymentDetails['transaction_id'],
                    'amount_paid_tsh' => $totalAmount,
                    'commission_tsh' => $commission,
                    'seller_amount_tsh' => $sellerAmount,
                    'platform_fee_tsh' => 0,
                    'payment_status' => 'completed',
                    'escrow_status' => 'held',
                    'payment_provider' => $paymentDetails['payment_method'],
                    'reference_number' => $paymentDetails['reference_number'],
                    'amount_tsh' => $totalAmount,
                    'phone_number' => $paymentDetails['phone_number'],
                    'notes' => 'Demo payment - automatically approved',
                    'processed_at' => now()
                ]);
            }

            // Clear sessions
            Session::forget(['checkout_cart_data', 'payment_details']);

            return response()->json([
                'success' => true,
                'message' => 'Payment successful!',
                'transaction_id' => $paymentDetails['transaction_id'],
                'reference_number' => $paymentDetails['reference_number'],
                'order_number' => $paymentDetails['order_number'],
                'redirect_url' => route('payment.success', ['orderId' => $order->id])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Map payment method names to database enum values
     */
    private function mapPaymentMethod($paymentMethod)
    {
        $mapping = [
            'mix_by_yas' => 'mobile_money',
            'vodacom_mpesa' => 'mobile_money',
            'airtel_money' => 'mobile_money',
            'halopesa' => 'mobile_money',
            'card_payment' => 'card'
        ];

        return $mapping[$paymentMethod] ?? 'mobile_money';
    }

    /**
     * Show payment success page
     */
    public function paymentSuccess($orderId)
    {
        $order = \App\Models\Order::with(['orderItems.product', 'payment'])->findOrFail($orderId);
        
        // Verify order belongs to current user
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order');
        }

        return view('payments.success', compact('order'));
    }
}