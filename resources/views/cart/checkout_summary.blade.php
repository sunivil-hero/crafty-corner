@extends('layouts.app')

@section('title', 'Checkout Summary - Crafty Corner')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary mb-3">
                    <i class="fas fa-shopping-cart me-2"></i>Checkout Summary
                </h2>
                <p class="text-muted lead">Review your order from multiple artisan shops</p>
            </div>

            <!-- Progress Indicator -->
            <div class="checkout-progress mb-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="step completed">
                        <div class="step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Cart Review</span>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="step active">
                        <div class="step-circle">2</div>
                        <span class="step-label">Order Summary</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="step">
                        <div class="step-circle">3</div>
                        <span class="step-label">Payment</span>
                    </div>
                </div>
            </div>

            <!-- Main Checkout Layout -->
            <div class="row g-4">
                <!-- Order Details Column -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-primary">
                                <i class="fas fa-list-ul me-2"></i>Your Order Details
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <!-- Seller Groups ($NFR8) -->
                            @forelse($sellerGroups as $sellerGroup)
                                <div class="seller-group border-bottom">
                                    <!-- Seller Header -->
                                    <div class="seller-header bg-gradient-light p-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div class="shop-avatar me-3">
                                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="fas fa-store text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-primary">{{ $sellerGroup['shop_name'] }}</h6>
                                                    <small class="text-muted">
                                                        <i class="fas fa-user me-1"></i>{{ $sellerGroup['seller_name'] }}
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="seller-subtotal">
                                                <span class="badge bg-primary px-3 py-2">
                                                    <strong>{{ $sellerGroup['shop_name'] }} Subtotal: {{ number_format($sellerGroup['subtotal']) }} Tsh</strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Items from this seller -->
                                    <div class="seller-items">
                                        @foreach($sellerGroup['items'] as $item)
                                            <div class="item-row p-3 border-bottom">
                                                <div class="row align-items-center">
                                                    <!-- Product Image -->
                                                    <div class="col-md-2">
                                                        <div class="product-thumbnail">
                                                            <img src="{{ $item['product']->getImageUrl() }}" 
                                                                 alt="{{ $item['product']->name }}"
                                                                 class="img-fluid rounded shadow-sm"
                                                                 style="width: 80px; height: 80px; object-fit: cover;">
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Product Details -->
                                                    <div class="col-md-5">
                                                        <h6 class="product-name mb-2 text-dark">{{ $item['product']->name }}</h6>
                                                        <p class="text-muted small mb-2">{{ Str::limit($item['product']->short_description, 80) }}</p>
                                                        @if($item['product']->hasDiscount())
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-danger me-2">{{ $item['product']->getDiscountPercentage() }}% OFF</span>
                                                                <small class="text-muted text-decoration-line-through">
                                                                    {{ number_format($item['product']->original_price_tsh) }} Tsh
                                                                </small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Quantity -->
                                                    <div class="col-md-2 text-center">
                                                        <div class="quantity-display">
                                                            <span class="fw-bold text-primary">Qty: {{ $item['quantity'] }}</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Unit Price -->
                                                    <div class="col-md-2 text-center">
                                                        <div class="unit-price">
                                                            <span class="fw-bold text-success">{{ number_format($item['unit_price']) }} Tsh</span>
                                                            <small class="text-muted d-block">per item</small>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Item Subtotal -->
                                                    <div class="col-md-1 text-end">
                                                        <div class="item-subtotal">
                                                            <span class="fw-bold text-dark fs-6">{{ number_format($item['subtotal']) }} Tsh</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <!-- Empty Cart State -->
                                <div class="empty-cart-state text-center py-5">
                                    <div class="mb-4">
                                        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                                        <h4 class="text-muted">Your cart is empty</h4>
                                        <p class="text-muted">Add some products to your cart and they will appear here.</p>
                                    </div>
                                    <div class="d-grid gap-2 col-md-6 mx-auto">
                                        <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                                            <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                                        </a>
                                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-home me-2"></i>Back to Home
                                        </a>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Delivery Address Card -->
                    <div class="card shadow-sm border-0 mt-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-primary">
                                <i class="fas fa-map-marker-alt me-2"></i>Delivery Address
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="delivery-address-display" class="text-muted">
                                <p class="mb-1"><i class="fas fa-info-circle me-2"></i>Address will be confirmed in the next step</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Breakdown by Seller -->
                            <div class="seller-breakdown mb-4">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-store me-2"></i>Sellers Breakdown
                                </h6>
                                @forelse($sellerGroups as $sellerGroup)
                                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                        <div>
                                            <small class="fw-bold text-primary">{{ $sellerGroup['shop_name'] }}</small>
                                            <br>
                                            <small class="text-muted">{{ count($sellerGroup['items']) }} item(s)</small>
                                        </div>
                                        <span class="fw-bold text-success">{{ number_format($sellerGroup['subtotal']) }} Tsh</span>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-shopping-cart mb-2"></i>
                                        <p class="mb-0">Cart will be populated from localStorage</p>
                                    </div>
                                @endforelse
                            </div>

                            <hr>

                            <!-- Cost Breakdown -->
                            <div class="cost-breakdown">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal:</span>
                                    <span class="fw-bold subtotal-value">{{ number_format($grandTotal) }} Tsh</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Platform Commission (10%):</span>
                                    <span class="fw-bold text-info commission-value">{{ number_format($commission) }} Tsh</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">
                                        Delivery Fee:
                                        @if($deliveryFee == 0)
                                            <small class="text-success">(Free!)</small>
                                        @endif
                                    </span>
                                    <span class="fw-bold delivery-value {{ $deliveryFee == 0 ? 'text-success' : '' }}">
                                        {{ $deliveryFee == 0 ? 'FREE' : number_format($deliveryFee) . ' Tsh' }}
                                    </span>
                                </div>
                                
                                <hr class="border-primary">
                                
                                <!-- Grand Total ($NFR8) -->
                                <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-gradient-primary text-white rounded">
                                    <span class="fs-5 fw-bold">
                                        <i class="fas fa-tags me-2"></i>Grand Total:
                                    </span>
                                    <span class="fs-4 fw-bold grand-total-value">{{ number_format($finalTotal) }} Tsh</span>
                                </div>
                            </div>

                            <!-- Order Info -->
                            <div class="order-info mb-4">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="info-card text-center p-2 bg-light rounded">
                                            <div class="text-primary fs-5 fw-bold">{{ count($sellerGroups) }}</div>
                                            <small class="text-muted">Sellers</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="info-card text-center p-2 bg-light rounded">
                                            <div class="text-primary fs-5 fw-bold">{{ array_sum(array_column($sellerGroups, 'items')) }}</div>
                                            <small class="text-muted">Items</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-primary btn-lg fw-bold" onclick="proceedToPayment()">
                                    <i class="fas fa-credit-card me-2"></i>Proceed to Payment
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for fallback checkout submission -->
<form id="fallback-checkout-form" action="{{ route('checkout.demo') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="cart_items_json" id="cart_items_json">
    <input type="hidden" name="delivery_address_json" id="delivery_address_json">
</form>

<!-- Delivery Address Modal -->
<div class="modal fade" id="deliveryAddressModal" tabindex="-1" aria-labelledby="deliveryAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deliveryAddressModalLabel">
                    <i class="fas fa-map-marker-alt me-2"></i>Delivery Address
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="deliveryAddressForm">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="phone_number" name="phone_number" 
                                   placeholder="+255 or 0" pattern="^(\+255|0)[67][0-9]{8}$" required>
                        </div>
                        <div class="col-md-6">
                            <label for="region" class="form-label">Region <span class="text-danger">*</span></label>
                            <select class="form-select" id="region" name="region" required>
                                <option value="">Select Region</option>
                                <option value="Dar es Salaam">Dar es Salaam</option>
                                <option value="Mwanza">Mwanza</option>
                                <option value="Arusha">Arusha</option>
                                <option value="Dodoma">Dodoma</option>
                                <option value="Mbeya">Mbeya</option>
                                <option value="Morogoro">Morogoro</option>
                                <option value="Tanga">Tanga</option>
                                <option value="Kagera">Kagera</option>
                                <option value="Iringa">Iringa</option>
                                <option value="Ruvuma">Ruvuma</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="district" class="form-label">District <span class="text-danger">*</span></label>
                            <select class="form-select" id="district" name="district" required>
                                <option value="">Select District</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="street" class="form-label">Street Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="street" name="street" required>
                        </div>
                        <div class="col-md-6">
                            <label for="house_number" class="form-label">House Number</label>
                            <input type="text" class="form-control" id="house_number" name="house_number">
                        </div>
                        <div class="col-12">
                            <label for="additional_info" class="form-label">Additional Information</label>
                            <textarea class="form-control" id="additional_info" name="additional_info" rows="2" 
                                      placeholder="Landmarks, building details, etc."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveDeliveryAddress()">Save Address</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Warm marketplace brand identity ($NFR7) */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
    }
    
    .bg-gradient-light {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .checkout-progress {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }
    
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        font-weight: bold;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
    }
    
    .step.completed .step-circle {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }
    
    .step.active .step-circle {
        background: #FF6B35;
        border-color: #FF6B35;
        color: white;
    }
    
    .progress-line {
        flex: 1;
        height: 2px;
        background: #dee2e6;
        margin: 18px -2px 0;
        position: relative;
        z-index: 1;
    }
    
    .progress-line.completed {
        background: #28a745;
    }
    
    .step-label {
        font-size: 0.875rem;
        color: #6c757d;
        text-align: center;
    }
    
    .step.completed .step-label,
    .step.active .step-label {
        color: #495057;
        font-weight: 600;
    }
    
    .seller-group:last-child {
        border-bottom: none !important;
    }
    
    .item-row:last-child {
        border-bottom: none !important;
    }
    
    .product-thumbnail img {
        transition: transform 0.2s ease;
    }
    
    .product-thumbnail img:hover {
        transform: scale(1.05);
    }
    
    .seller-subtotal .badge {
        font-size: 0.9rem;
    }
    
    .info-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    // Global variables
    let cartItems = [];
    let sellerGroups = {};
    let checkoutUrls = {
        process: '{{ route("checkout.process-summary") }}', // New streamlined process
        payment: '{{ route("payment.methods") }}'
    };

    // Tanzania regions and districts data for validation
    const tanzaniaLocations = {
        'Dar es Salaam': ['Kinondoni', 'Ilala', 'Temeke', 'Ubungo', 'Kigamboni'],
        'Mwanza': ['Ilemela', 'Nyamagana', 'Misungwi', 'Kwimba', 'Magu'],
        'Arusha': ['Arusha City', 'Arumeru', 'Karatu', 'Longido', 'Monduli'],
        'Dodoma': ['Dodoma Municipal', 'Chamwino', 'Kondoa', 'Mpwapwa', 'Kongwa'],
        'Mbeya': ['Mbeya City', 'Mbeya Rural', 'Chunya', 'Kyela', 'Mbarali'],
        'Morogoro': ['Morogoro Municipal', 'Morogoro Rural', 'Kilombero', 'Ulanga', 'Mvomero'],
        'Tanga': ['Tanga City', 'Muheza', 'Korogwe', 'Handeni', 'Kilifi'],
        'Kagera': ['Bukoba Municipal', 'Bukoba Rural', 'Muleba', 'Biharamulo', 'Ngara'],
        'Iringa': ['Iringa Municipal', 'Iringa Rural', 'Mufindi', 'Kilolo', 'Njombe'],
        'Ruvuma': ['Songea Municipal', 'Songea Rural', 'Mbinga', 'Namtumbo', 'Tunduru']
    };

    /**
     * Get CSRF token from meta tag or form input with debugging
     */
    function getCSRFToken() {
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
            const token = metaToken.getAttribute('content');
            console.log('CSRF token found from meta tag:', token ? 'Present' : 'Missing');
            return token;
        }
        
        const hiddenToken = document.querySelector('input[name="_token"]');
        if (hiddenToken) {
            const token = hiddenToken.value;
            console.log('CSRF token found from hidden input:', token ? 'Present' : 'Missing');
            return token;
        }
        
        console.error('CSRF token not found in meta tag or hidden input');
        return null;
    }

    /**
     * Fallback form-based checkout submission
     */
    function submitCheckoutViaForm(checkoutData) {
        const form = document.getElementById('fallback-checkout-form');
        if (!form) return false;
        
        // Populate hidden form fields
        document.getElementById('cart_items_json').value = JSON.stringify(checkoutData.cart_items);
        document.getElementById('delivery_address_json').value = JSON.stringify(checkoutData.delivery_address);
        
        // Submit the form
        form.submit();
        return true;
    }

    /**
     * Refresh CSRF token from server
     */
    async function refreshCSRFToken() {
        try {
            const response = await fetch('/csrf-token');
            const data = await response.json();
            
            // Update meta tag
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            if (metaToken) {
                metaToken.setAttribute('content', data.token);
            }
            
            console.log('CSRF token refreshed');
            return data.token;
        } catch (error) {
            console.error('Failed to refresh CSRF token:', error);
            return null;
        }
    }

    /**
     * Load cart items from localStorage and validate structure
     */
    function loadCartFromStorage() {
        try {
            const cartData = localStorage.getItem('cart');
            if (cartData) {
                const parsed = JSON.parse(cartData);
                // Ensure cart is an array
                if (Array.isArray(parsed)) {
                    cartItems = parsed;
                    console.log('Cart loaded from localStorage:', cartItems);
                    return cartItems;
                } else {
                    console.warn('Cart data is not an array, clearing localStorage');
                    localStorage.removeItem('cart');
                    return [];
                }
            } else {
                console.log('No cart data found in localStorage');
                return [];
            }
        } catch (error) {
            console.error('Error loading cart from localStorage:', error);
            localStorage.removeItem('cart'); // Clear corrupted data
            return [];
        }
    }

    /**
     * Group cart items by seller/artisan with improved error handling
     */
    async function groupItemsBySeller(items) {
        const groups = {};
        let grandTotal = 0;
        const loadingIndicator = showLoadingIndicator('Loading cart items...');

        for (const item of items) {
            try {
                // Validate item structure
                if (!item.product_id || !item.quantity) {
                    console.warn('Invalid cart item structure:', item);
                    continue;
                }

                // Fetch product details including seller info
                const response = await fetch(`/api/products/${item.product_id}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCSRFToken()
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const product = await response.json();
                
                // Validate product data
                if (!product.seller_id || !product.price_tsh) {
                    console.warn('Invalid product data:', product);
                    continue;
                }

                const sellerId = product.seller_id;
                const shopName = product.seller?.seller_profile?.shop_name || 
                                product.seller?.full_name || 
                                `Seller ${sellerId}`;
                const itemSubtotal = parseFloat(product.price_tsh) * parseInt(item.quantity);

                // Initialize seller group if not exists
                if (!groups[sellerId]) {
                    groups[sellerId] = {
                        seller_id: sellerId,
                        shop_name: shopName,
                        seller_name: product.seller?.full_name || 'Unknown Seller',
                        items: [],
                        subtotal: 0
                    };
                }

                // Add item to seller group
                groups[sellerId].items.push({
                    product: product,
                    quantity: parseInt(item.quantity),
                    unit_price: parseFloat(product.price_tsh),
                    subtotal: itemSubtotal
                });

                groups[sellerId].subtotal += itemSubtotal;
                grandTotal += itemSubtotal;

            } catch (error) {
                console.error(`Error fetching product ${item.product_id}:`, error);
                showNotification('Failed to load some products. Please refresh.', 'warning');
            }
        }

        hideLoadingIndicator(loadingIndicator);
        
        return {
            groups: groups,
            grandTotal: grandTotal
        };
    }

    /**
     * Update the checkout summary display with formatted numbers ($NFR8)
     */
    function updateCheckoutSummary(sellerData) {
        const { groups, grandTotal } = sellerData;
        const commission = Math.round(grandTotal * 0.10); // 10% commission
        let deliveryFee = 0;

        // Calculate delivery fee based on total
        if (grandTotal >= 50000) {
            deliveryFee = 0; // Free delivery for orders over 50k Tsh
        } else if (grandTotal >= 20000) {
            deliveryFee = 2000; // 2k Tsh for orders 20k-49.9k
        } else {
            deliveryFee = 5000; // 5k Tsh for orders under 20k
        }

        const finalTotal = grandTotal + commission + deliveryFee;

        // Update summary values with proper formatting ($NFR8)
        const summaryElements = {
            subtotal: document.querySelector('.cost-breakdown .subtotal-value'),
            commission: document.querySelector('.cost-breakdown .commission-value'),
            deliveryFee: document.querySelector('.cost-breakdown .delivery-value'),
            grandTotal: document.querySelector('.cost-breakdown .grand-total-value')
        };

        if (summaryElements.subtotal) {
            summaryElements.subtotal.textContent = formatTshAmount(grandTotal);
        }
        if (summaryElements.commission) {
            summaryElements.commission.textContent = formatTshAmount(commission);
        }
        if (summaryElements.deliveryFee) {
            summaryElements.deliveryFee.textContent = deliveryFee === 0 ? 'FREE' : formatTshAmount(deliveryFee);
            summaryElements.deliveryFee.className = deliveryFee === 0 ? 'fw-bold text-success' : 'fw-bold';
        }
        if (summaryElements.grandTotal) {
            summaryElements.grandTotal.textContent = formatTshAmount(finalTotal);
        }

        // Update seller breakdown
        updateSellerBreakdown(groups);
        
        // Update item count display
        updateItemCounts(groups);

        // Store for checkout processing
        sellerGroups = groups;
        window.checkoutTotals = {
            subtotal: grandTotal,
            commission: commission,
            deliveryFee: deliveryFee,
            total: finalTotal
        };

        console.log('Checkout totals updated:', window.checkoutTotals);
    }

    /**
     * Update seller breakdown section with proper formatting
     */
    function updateSellerBreakdown(groups) {
        const breakdownContainer = document.querySelector('.seller-breakdown');
        if (!breakdownContainer) return;

        // Clear existing content (keep title)
        const title = breakdownContainer.querySelector('h6');
        breakdownContainer.innerHTML = '';
        if (title) {
            breakdownContainer.appendChild(title);
        }

        // Add seller breakdown items
        Object.values(groups).forEach(group => {
            const sellerDiv = document.createElement('div');
            sellerDiv.className = 'd-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded';
            
            sellerDiv.innerHTML = `
                <div>
                    <small class="fw-bold text-primary">${escapeHtml(group.shop_name)}</small>
                    <br>
                    <small class="text-muted">${group.items.length} item(s)</small>
                </div>
                <span class="fw-bold text-success">${formatTshAmount(group.subtotal)}</span>
            `;
            
            breakdownContainer.appendChild(sellerDiv);
        });
    }

    /**
     * Update item counts in the info cards
     */
    function updateItemCounts(groups) {
        const sellerCountElement = document.querySelector('.info-card .text-primary');
        const totalItemsElement = document.querySelectorAll('.info-card .text-primary')[1];
        
        if (sellerCountElement) {
            sellerCountElement.textContent = Object.keys(groups).length;
        }
        
        if (totalItemsElement) {
            const totalItems = Object.values(groups).reduce((sum, group) => {
                return sum + group.items.reduce((itemSum, item) => itemSum + item.quantity, 0);
            }, 0);
            totalItemsElement.textContent = totalItems;
        }
    }

    /**
     * Format TSH amounts with proper number formatting ($NFR8)
     */
    function formatTshAmount(amount) {
        return new Intl.NumberFormat('en-TZ', {
            style: 'decimal',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(Math.round(amount)) + ' Tsh';
    }

    /**
     * Escape HTML to prevent XSS
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Show loading indicator
     */
    function showLoadingIndicator(message = 'Loading...') {
        const indicator = document.createElement('div');
        indicator.className = 'loading-indicator position-fixed top-50 start-50 translate-middle bg-primary text-white p-3 rounded shadow';
        indicator.style.zIndex = '9999';
        indicator.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(indicator);
        return indicator;
    }

    /**
     * Hide loading indicator
     */
    function hideLoadingIndicator(indicator) {
        if (indicator && indicator.parentNode) {
            indicator.parentNode.removeChild(indicator);
        }
    }

    /**
     * Show notification
     */
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }

    /**
     * Handle region change to populate districts
     */
    function handleRegionChange() {
        const regionSelect = document.getElementById('region');
        const districtSelect = document.getElementById('district');
        
        if (!regionSelect || !districtSelect) return;

        regionSelect.addEventListener('change', function() {
            const selectedRegion = this.value;
            
            // Clear existing options
            districtSelect.innerHTML = '<option value="">Select District</option>';
            
            if (selectedRegion && tanzaniaLocations[selectedRegion]) {
                tanzaniaLocations[selectedRegion].forEach(district => {
                    const option = document.createElement('option');
                    option.value = district;
                    option.textContent = district;
                    districtSelect.appendChild(option);
                });
            }
        });
    }

    /**
     * Save delivery address
     */
    function saveDeliveryAddress() {
        const form = document.getElementById('deliveryAddressForm');
        if (!form) return;

        const formData = new FormData(form);
        
        // Validate form
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        // Update display
        const addressDisplay = document.getElementById('delivery-address-display');
        if (addressDisplay) {
            const fullName = formData.get('full_name');
            const phoneNumber = formData.get('phone_number');
            const region = formData.get('region');
            const district = formData.get('district');
            const street = formData.get('street');
            const houseNumber = formData.get('house_number');
            
            const addressHtml = `
                <p class="mb-1"><strong>${fullName}</strong></p>
                <p class="mb-1"><i class="fas fa-phone me-2"></i>${phoneNumber}</p>
                <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>${street}${houseNumber ? ', House: ' + houseNumber : ''}</p>
                <p class="mb-0"><i class="fas fa-location-dot me-2"></i>${district}, ${region}</p>
            `;
            
            addressDisplay.innerHTML = addressHtml;
        }
        
        // Store address data for checkout
        window.checkoutAddress = Object.fromEntries(formData);
        
        // Close modal
        const modalElement = document.getElementById('deliveryAddressModal');
        if (modalElement && window.bootstrap) {
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) {
                modal.hide();
            }
        }
    }

    /**
     * Proceed to payment with comprehensive validation and secure CSRF handling
     */
    function proceedToPayment() {
        // Validate delivery address
        if (!window.checkoutAddress) {
            showNotification('Please set your delivery address first.', 'warning');
            const modalElement = document.getElementById('deliveryAddressModal');
            if (modalElement && window.bootstrap) {
                const deliveryModal = new bootstrap.Modal(modalElement);
                deliveryModal.show();
            }
            return;
        }
        
        // Validate cart items
        if (!cartItems || cartItems.length === 0) {
            showNotification('Your cart is empty. Please add items to your cart first.', 'error');
            window.location.href = '/products';
            return;
        }

        // Validate seller groups
        if (!sellerGroups || Object.keys(sellerGroups).length === 0) {
            showNotification('Unable to process cart items. Please refresh and try again.', 'error');
            return;
        }
        
        // Prepare grouped cart data for backend processing
        const groupedCartData = Object.values(sellerGroups).map(group => ({
            seller_id: group.seller_id,
            shop_name: group.shop_name,
            seller_name: group.seller_name,
            items: group.items.map(item => ({
                product_id: item.product.id,
                quantity: item.quantity,
                unit_price: item.unit_price,
                subtotal: item.subtotal
            })),
            subtotal: group.subtotal
        }));
        
        // Prepare comprehensive checkout data package
        const checkoutData = {
            cart_items: cartItems.map(item => ({
                product_id: item.product_id,
                quantity: item.quantity
            })),
            grouped_items: groupedCartData,
            delivery_address: window.checkoutAddress,
            totals: window.checkoutTotals,
            seller_count: Object.keys(sellerGroups).length,
            total_items: cartItems.reduce((sum, item) => sum + item.quantity, 0)
        };
        
        console.log('Sending checkout data:', checkoutData);
        
        // Get and validate CSRF token
        const csrfToken = getCSRFToken();
        if (!csrfToken) {
            showNotification('Security token missing. Please refresh the page and try again.', 'danger');
            return;
        }
        
        // Show loading state
        const proceedBtn = document.querySelector('[onclick="proceedToPayment()"]');
        if (proceedBtn) {
            const originalText = proceedBtn.innerHTML;
            proceedBtn.disabled = true;
            proceedBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Order...';
            
            // Send to backend with secure CSRF token
            fetch(checkoutUrls.process, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(checkoutData)
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Checkout response:', data);
                
                if (data.success) {
                    // Clear cart from localStorage after successful checkout summary processing
                    localStorage.removeItem('cart');
                    
                    showNotification('Checkout data processed! Redirecting to payment methods...', 'success');
                    
                    // Use redirect_url from response
                    const redirectUrl = data.redirect_url || checkoutUrls.payment;
                    
                    // Redirect to payment methods page
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 1000);
                } else {
                    throw new Error(data.message || 'Checkout processing failed. Please try again.');
                }
            })
            .catch(async (error) => {
                console.error('Checkout error:', error);
                
                // Check if it's a CSRF error and try to refresh token
                if (error.message.includes('CSRF') || error.message.includes('419') || error.message.includes('token')) {
                    console.log('CSRF error detected, attempting to refresh token...');
                    const newToken = await refreshCSRFToken();
                    
                    if (newToken) {
                        // Retry the request with fresh token
                        try {
                            const retryResponse = await fetch(checkoutUrls.process, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': newToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify(checkoutData)
                            });
                            
                            if (retryResponse.ok) {
                                const retryData = await retryResponse.json();
                                if (retryData.success) {
                                    localStorage.removeItem('cart');
                                    showNotification('Order created successfully! Redirecting to payment...', 'success');
                                    setTimeout(() => {
                                        window.location.href = retryData.redirect_url || `${checkoutUrls.payment}${retryData.master_order_id}`;
                                    }, 1500);
                                    return; // Exit successfully
                                }
                            }
                        } catch (retryError) {
                            console.error('Retry failed:', retryError);
                        }
                    }
                }
                
                showNotification(error.message || 'An error occurred during checkout. Please try again.', 'danger');
                
                // If it's still a CSRF error after retry, try form submission
                if (error.message.includes('CSRF') || error.message.includes('419') || error.message.includes('token')) {
                    console.log('Trying form-based submission as final fallback...');
                    if (submitCheckoutViaForm(checkoutData)) {
                        return; // Form submission started, exit here
                    }
                    
                    // If form submission also failed, offer page refresh
                    setTimeout(() => {
                        if (confirm('There seems to be a security token issue. Would you like to refresh the page and try again?')) {
                            window.location.reload();
                        }
                    }, 2000);
                }
                
                // Restore button state
                proceedBtn.disabled = false;
                proceedBtn.innerHTML = originalText;
            });
        }
    }

    /**
     * Initialize checkout page with comprehensive error handling
     */
    async function initializeCheckout() {
        console.log('Initializing checkout...');
        
        // Load cart from localStorage
        cartItems = loadCartFromStorage();
        
        if (cartItems.length === 0) {
            console.warn('No items in cart, redirecting to products page');
            showNotification('Your cart is empty. Redirecting to products...', 'info');
            setTimeout(() => {
                window.location.href = '/products';
            }, 2000);
            return;
        }

        try {
            // Show loading state
            const loadingIndicator = showLoadingIndicator('Loading your cart...');
            
            // Group items by seller
            const sellerData = await groupItemsBySeller(cartItems);
            
            // Validate that we have valid seller data
            if (!sellerData.groups || Object.keys(sellerData.groups).length === 0) {
                throw new Error('Unable to process cart items. Please refresh and try again.');
            }
            
            // Update the display
            updateCheckoutSummary(sellerData);
            
            hideLoadingIndicator(loadingIndicator);
            console.log('Checkout initialized successfully');
            showNotification('Cart loaded successfully!', 'success');
            
        } catch (error) {
            console.error('Error initializing checkout:', error);
            showNotification('Error loading cart data. Please refresh the page.', 'danger');
            
            // Show fallback UI or redirect
            setTimeout(() => {
                window.location.href = '/cart';
            }, 3000);
        }
    }

    // Document ready initialization with enhanced setup
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing checkout page...');
        
        // Initialize region/district handling
        handleRegionChange();
        
        // Initialize checkout data
        initializeCheckout();
        
        // Show delivery address modal on page load if no address is set
        setTimeout(() => {
            if (!window.checkoutAddress) {
                const modalElement = document.getElementById('deliveryAddressModal');
                if (modalElement && window.bootstrap) {
                    const deliveryModal = new bootstrap.Modal(modalElement);
                    deliveryModal.show();
                }
            }
        }, 1000);
        
        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.ctrlKey) {
                proceedToPayment();
            }
        });
    });

    // Expose functions to global scope for onclick handlers
    window.saveDeliveryAddress = saveDeliveryAddress;
    window.proceedToPayment = proceedToPayment;
    window.formatTshAmount = formatTshAmount;
</script>
@endpush