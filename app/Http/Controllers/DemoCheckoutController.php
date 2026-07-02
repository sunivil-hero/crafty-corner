<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\DeliveryAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DemoCheckoutController extends Controller
{
    /**
     * Simple demo checkout process - bypasses complex validation for Tanzanian payment demo
     */
    public function processCheckoutDemo(Request $request)
    {
        Log::info('Demo checkout process started', [
            'user_id' => Auth::id(),
            'user' => Auth::user() ? Auth::user()->toArray() : null,
            'request_data' => $request->all(),
            'headers' => $request->headers->all()
        ]);

        // Check if user is authenticated
        if (!Auth::check()) {
            Log::error('Demo checkout: User not authenticated');
            return response()->json([
                'success' => false,
                'message' => 'Authentication required. Please log in to continue.',
                'error_code' => 'UNAUTHENTICATED',
                'redirect' => route('login')
            ], 401);
        }

        // Additional CSRF validation
        if (!$request->hasHeader('X-CSRF-TOKEN') && !$request->has('_token')) {
            Log::error('Demo checkout: Missing CSRF token in request');
            return response()->json([
                'success' => false,
                'message' => 'Security token missing. Please refresh the page and try again.',
                'error_code' => 'CSRF_TOKEN_MISSING'
            ], 419);
        }

        try {
            return DB::transaction(function () use ($request) {
                // Handle both JSON and form submissions
                $cartItems = null;
                $deliveryData = null;
                
                if ($request->has('cart_items_json')) {
                    // Form-based submission (fallback)
                    Log::info('Demo checkout: Processing form-based submission');
                    $cartItems = json_decode($request->input('cart_items_json'), true);
                    $deliveryData = json_decode($request->input('delivery_address_json'), true);
                } else {
                    // JSON-based submission (normal)
                    Log::info('Demo checkout: Processing JSON-based submission');
                    $cartItems = $request->input('cart_items');
                    $deliveryData = $request->input('delivery_address');
                }
                
                if (!$cartItems || !$deliveryData) {
                    throw new \Exception('Missing cart items or delivery address data');
                }
                // Validation rules for both JSON and form submissions
                $validationRules = [];
                
                if ($request->has('cart_items_json')) {
                    // Form-based validation
                    $validationRules = [
                        'cart_items_json' => 'required|json',
                        'delivery_address_json' => 'required|json'
                    ];
                } else {
                    // JSON-based validation
                    $validationRules = [
                        'cart_items' => 'required|array|min:1',
                        'cart_items.*.product_id' => 'required|integer|exists:products,id',
                        'cart_items.*.quantity' => 'required|integer|min:1',
                        'delivery_address.full_name' => 'required|string|max:255',
                        'delivery_address.phone_number' => 'required|string|max:15',
                        'delivery_address.region' => 'required|string',
                        'delivery_address.district' => 'required|string', 
                        'delivery_address.street' => 'required|string'
                    ];
                }
                
                Log::info('Demo checkout: Starting validation', [
                    'validation_rules' => $validationRules,
                    'has_cart_items' => !empty($cartItems),
                    'has_delivery_data' => !empty($deliveryData)
                ]);
                
                $request->validate($validationRules);
                
                Log::info('Demo checkout: Validation passed');

                $buyer = Auth::user();
                
                Log::info('Demo checkout: Processing cart items', [
                    'buyer_id' => $buyer->id,
                    'cart_items_count' => count($cartItems),
                    'delivery_data' => $deliveryData
                ]);
                
                // Create a simple delivery address record
                $deliveryAddress = DeliveryAddress::create([
                    'user_id' => $buyer->id,
                    'receiver_name' => $deliveryData['full_name'],
                    'receiver_phone' => $deliveryData['phone_number'],
                    'region' => $deliveryData['region'],
                    'district' => $deliveryData['district'],
                    'street_address' => $deliveryData['street'],
                    'landmark' => $deliveryData['house_number'] ?? null,
                    'delivery_instructions' => $deliveryData['additional_info'] ?? null,
                    'is_default' => false
                ]);
                
                Log::info('Demo checkout: Delivery address created', ['address_id' => $deliveryAddress->id]);
                
                // Calculate totals
                $grandTotal = 0;
                $orderItems = [];
                
                foreach ($cartItems as $cartItem) {
                    $product = Product::find($cartItem['product_id']);
                    if (!$product) {
                        throw new \Exception("Product with ID {$cartItem['product_id']} not found");
                    }
                    
                    if ($product->stock_quantity < $cartItem['quantity']) {
                        throw new \Exception("Insufficient stock for product: {$product->name}. Available: {$product->stock_quantity}, Requested: {$cartItem['quantity']}");
                    }
                    
                    $itemTotal = $product->price_tsh * $cartItem['quantity'];
                    $grandTotal += $itemTotal;
                    
                    $orderItems[] = [
                        'product' => $product,
                        'quantity' => $cartItem['quantity'],
                        'unit_price' => $product->price_tsh,
                        'subtotal' => $itemTotal
                    ];
                }
                
                if (empty($orderItems)) {
                    throw new \Exception('No valid products found in cart');
                }
                
                $commission = $grandTotal * 0.10;
                $deliveryFee = $grandTotal >= 50000 ? 0 : ($grandTotal >= 20000 ? 2000 : 5000);
                $finalTotal = $grandTotal + $commission + $deliveryFee;

                Log::info('Demo checkout: Calculated totals', [
                    'grand_total' => $grandTotal,
                    'commission' => $commission,
                    'delivery_fee' => $deliveryFee,
                    'final_total' => $finalTotal
                ]);

                // Create master order
                $masterOrder = Order::create([
                    'order_number' => 'DEMO-' . strtoupper(uniqid()),
                    'buyer_id' => $buyer->id,
                    'seller_id' => $orderItems[0]['product']->seller_id, // Use first seller as primary
                    'delivery_address_id' => $deliveryAddress->id,
                    'subtotal_tsh' => $grandTotal,
                    'commission_tsh' => $commission,
                    'delivery_fee_tsh' => $deliveryFee,
                    'total_tsh' => $finalTotal,
                    'order_status' => 'pending',
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                    'order_notes' => 'Demo checkout order'
                ]);

                Log::info('Demo checkout: Master order created', ['order_id' => $masterOrder->id]);

                // Create order items
                foreach ($orderItems as $item) {
                    $product = $item['product'];
                    $orderItem = OrderItem::create([
                        'order_id' => $masterOrder->id,
                        'product_id' => $product->id,
                        'seller_id' => $product->seller_id,
                        'product_name' => $product->name,
                        'product_description' => $product->short_description,
                        'product_sku' => $product->sku ?? null,
                        'quantity' => $item['quantity'],
                        'unit_price_tsh' => $item['unit_price'],
                        'subtotal_tsh' => $item['subtotal'],
                        'product_snapshot' => [
                            'id' => $product->id,
                            'name' => $product->name,
                            'description' => $product->short_description,
                            'price_tsh' => $product->price_tsh,
                            'sku' => $product->sku,
                            'category_id' => $product->category_id,
                            'seller_id' => $product->seller_id,
                            'created_at' => $product->created_at,
                            'image_url' => $product->getImageUrl()
                        ]
                    ]);
                    
                    // Update stock
                    $product->decrement('stock_quantity', $item['quantity']);
                    
                    Log::info('Demo checkout: Order item created', [
                        'order_item_id' => $orderItem->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity']
                    ]);
                }

                Log::info('Demo checkout successful', [
                    'user_id' => $buyer->id,
                    'order_id' => $masterOrder->id,
                    'total' => $finalTotal
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Demo order created successfully!',
                    'master_order_id' => $masterOrder->id,
                    'order_number' => $masterOrder->order_number,
                    'total_amount' => $finalTotal,
                    'redirect_url' => route('payments.show', ['masterOrderId' => $masterOrder->id])
                ]);
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Demo checkout validation failed', [
                'user_id' => Auth::id(),
                'validation_errors' => $e->errors(),
                'input_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_flatten($e->errors())),
                'errors' => $e->errors(),
                'error_code' => 'VALIDATION_FAILED'
            ], 422);
        } catch (\Exception $e) {
            Log::error('Demo checkout failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Demo order processing failed: ' . $e->getMessage(),
                'error_code' => 'DEMO_CHECKOUT_FAILED'
            ], 500);
        }
    }
}