@extends('layouts.app')

@section('title', 'Shopping Cart - Crafty Corner')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary mb-3">
            <i class="fas fa-shopping-cart me-2"></i>Your Shopping Cart
        </h2>
        <p class="text-muted lead">Review your selected items from Tanzanian artisans</p>
    </div>

    <!-- Cart Content -->
    <div class="row">
        <div class="col-lg-8">
            <!-- Cart Items Container -->
            <div class="card shadow-sm border-0" id="cart-items-container">
                <div class="card-header bg-gradient-warm text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Cart Items (<span id="cart-count">0</span>)
                    </h5>
                </div>
                <div class="card-body p-0" id="cart-items-list">
                    <!-- Cart items will be populated by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>Order Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="summary-row d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <span class="fw-bold" id="cart-subtotal">0 Tsh</span>
                    </div>
                    <div class="summary-row d-flex justify-content-between mb-3">
                        <span>Estimated Delivery:</span>
                        <span class="text-muted" id="delivery-fee">Calculate at checkout</span>
                    </div>
                    <hr>
                    <div class="summary-row d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total:</span>
                        <span class="fw-bold fs-5 text-primary" id="cart-total">0 Tsh</span>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-lg" id="checkout-btn" disabled>
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </button>
                        <a href="{{ route('products') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="trust-badges mt-4 text-center">
                        <small class="text-muted d-block mb-2">Secure Shopping</small>
                        <div class="badges">
                            <i class="fas fa-shield-alt text-success me-2"></i>
                            <i class="fas fa-lock text-primary me-2"></i>
                            <i class="fas fa-truck text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Empty Cart State -->
    <div class="empty-cart-state text-center py-5" id="empty-cart" style="display: none;">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
        <h3 class="text-muted">Your cart is empty</h3>
        <p class="text-muted mb-4">Discover amazing handcrafted products from Tanzanian artisans</p>
        <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-shopping-bag me-2"></i>Start Shopping
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --warm-orange: #FF6B35;
        --warm-gold: #F7931E;
        --warm-brown: #8B4513;
        --cream: #FFF8E7;
    }

    .bg-gradient-warm {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
    }

    .text-primary {
        color: var(--warm-brown) !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--warm-gold) 0%, var(--warm-orange) 100%);
        transform: translateY(-1px);
    }

    .cart-item {
        border-bottom: 1px solid #eee;
        transition: all 0.3s ease;
    }

    .cart-item:hover {
        background: var(--cream);
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .quantity-btn {
        width: 30px;
        height: 30px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .quantity-btn:hover {
        background: var(--warm-orange);
        color: white;
        border-color: var(--warm-orange);
    }

    .remove-btn {
        color: #dc3545;
        cursor: pointer;
        padding: 5px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }

    .remove-btn:hover {
        background: #dc3545;
        color: white;
    }

    .trust-badges i {
        font-size: 1.2rem;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = [];
    
    // Load cart from localStorage
    function loadCart() {
        const cartData = localStorage.getItem('cart');
        cart = cartData ? JSON.parse(cartData) : [];
        renderCart();
        updateCartSummary();
    }

    // Save cart to localStorage
    function saveCart() {
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    // Render cart items
    function renderCart() {
        const container = document.getElementById('cart-items-list');
        const emptyState = document.getElementById('empty-cart');
        const cartContainer = document.getElementById('cart-items-container');
        
        if (cart.length === 0) {
            cartContainer.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        cartContainer.style.display = 'block';
        emptyState.style.display = 'none';
        
        container.innerHTML = '';
        
        cart.forEach((item, index) => {
            const cartItem = createCartItemHTML(item, index);
            container.appendChild(cartItem);
        });

        document.getElementById('cart-count').textContent = cart.length;
    }

    // Create cart item HTML
    function createCartItemHTML(item, index) {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'cart-item p-4 fade-in';
        
        itemDiv.innerHTML = `
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="${item.image || '/images/default-product.svg'}" 
                         alt="${item.name}" 
                         class="product-image img-fluid">
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-primary mb-1">${item.name}</h6>
                    <p class="text-muted small mb-1">by ${item.seller_name || 'Artisan'}</p>
                    <p class="text-muted small">${item.description || ''}</p>
                </div>
                <div class="col-md-2 text-center">
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="fw-bold">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2 text-center">
                    <p class="fw-bold text-success mb-0">${formatPrice(item.price)} Tsh</p>
                    <small class="text-muted">per item</small>
                </div>
                <div class="col-md-1 text-center">
                    <p class="fw-bold fs-6 mb-0">${formatPrice(item.price * item.quantity)} Tsh</p>
                </div>
                <div class="col-md-1 text-center">
                    <i class="fas fa-trash remove-btn" onclick="removeItem(${index})" 
                       title="Remove item"></i>
                </div>
            </div>
        `;
        
        return itemDiv;
    }

    // Update quantity
    window.updateQuantity = function(index, change) {
        if (cart[index]) {
            cart[index].quantity = Math.max(1, cart[index].quantity + change);
            saveCart();
            renderCart();
            updateCartSummary();
        }
    }

    // Remove item
    window.removeItem = function(index) {
        if (confirm('Are you sure you want to remove this item?')) {
            cart.splice(index, 1);
            saveCart();
            renderCart();
            updateCartSummary();
        }
    }

    // Update cart summary
    function updateCartSummary() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        
        document.getElementById('cart-subtotal').textContent = formatPrice(subtotal) + ' Tsh';
        document.getElementById('cart-total').textContent = formatPrice(subtotal) + ' Tsh';
        
        const checkoutBtn = document.getElementById('checkout-btn');
        if (cart.length > 0) {
            checkoutBtn.disabled = false;
            checkoutBtn.onclick = proceedToCheckout;
        } else {
            checkoutBtn.disabled = true;
            checkoutBtn.onclick = null;
        }
    }

    // Format price
    function formatPrice(price) {
        return new Intl.NumberFormat('en-TZ').format(Math.round(price));
    }

    // Proceed to checkout
    function proceedToCheckout() {
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }
        
        // Redirect to checkout
        window.location.href = '{{ route("checkout.summary") }}';
    }

    // Initialize cart
    loadCart();

    // Listen for cart updates from other pages
    window.addEventListener('storage', function(e) {
        if (e.key === 'cart') {
            loadCart();
        }
    });
});

// Expose addToCart function for other pages
window.addToCart = function(product) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    // Check if item already exists
    const existingIndex = cart.findIndex(item => item.product_id === product.product_id);
    
    if (existingIndex !== -1) {
        cart[existingIndex].quantity += (product.quantity || 1);
    } else {
        cart.push({
            product_id: product.product_id,
            name: product.name,
            price: product.price,
            quantity: product.quantity || 1,
            image: product.image,
            seller_name: product.seller_name,
            description: product.description
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // Show notification
    showNotification('Item added to cart!', 'success');
    
    // Trigger storage event for cart page if open
    window.dispatchEvent(new StorageEvent('storage', {
        key: 'cart',
        newValue: JSON.stringify(cart)
    }));
};

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}
</script>
@endpush