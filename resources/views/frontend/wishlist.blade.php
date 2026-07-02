@extends('layouts.app')

@section('title', 'My Wishlist - Crafty Corner')
@section('meta_description', 'Your saved favorite products from Tanzanian artisans')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-5 fw-bold text-primary mb-3">
                    <i class="fas fa-heart me-3 text-danger"></i>
                    My Wishlist
                </h1>
                <p class="lead text-muted">Your favorite crafts from talented Tanzanian artisans</p>
            </div>
        </div>
    </div>

    @auth
        @if($wishlistItems->count() > 0)
            <!-- Wishlist Items -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="text-primary mb-0">
                            {{ $wishlistItems->count() }} {{ Str::plural('Item', $wishlistItems->count()) }} Saved
                        </h4>
                        <div class="wishlist-actions">
                            <button class="btn btn-outline-danger" onclick="clearAllWishlist()">
                                <i class="fas fa-trash me-2"></i>Clear All
                            </button>
                        </div>
                    </div>

                    <div class="row g-4">
                        @foreach($wishlistItems as $wishlistItem)
                            @php $product = $wishlistItem->product; @endphp
                            <div class="col-lg-4 col-md-6" data-wishlist-item="{{ $product->id }}">
                                <div class="card wishlist-card border-0 shadow-sm h-100">
                                    <div class="position-relative">
                                        <img src="{{ $product->getImageUrl() }}" 
                                             class="card-img-top wishlist-image" 
                                             alt="{{ $product->name }}"
                                             style="height: 250px; object-fit: cover;">
                                        
                                        <!-- Badges -->
                                        <div class="product-badges position-absolute top-0 start-0 m-2">
                                            @if($product->is_featured)
                                                <span class="badge bg-primary mb-1">Featured</span>
                                            @endif
                                            @if($product->hasDiscount())
                                                <span class="badge bg-danger">-{{ $product->getDiscountPercentage() }}%</span>
                                            @endif
                                        </div>

                                        <!-- Remove from Wishlist -->
                                        <button class="btn btn-light btn-sm position-absolute top-0 end-0 m-2 remove-wishlist-btn" 
                                                data-product-id="{{ $product->id }}"
                                                title="Remove from wishlist">
                                            <i class="fas fa-heart text-danger"></i>
                                        </button>
                                    </div>

                                    <div class="card-body d-flex flex-column">
                                        <!-- Product Category -->
                                        @if($product->category)
                                            <span class="badge bg-light text-primary mb-2 align-self-start">
                                                {{ $product->category->name }}
                                            </span>
                                        @endif

                                        <!-- Product Name -->
                                        <h5 class="card-title">
                                            <a href="{{ route('product.details', $product->id) }}" 
                                               class="text-decoration-none text-primary">
                                                {{ $product->name }}
                                            </a>
                                        </h5>

                                        <!-- Product Description -->
                                        <p class="card-text text-muted small flex-grow-1">
                                            {{ Str::limit($product->short_description, 80) }}
                                        </p>

                                        <!-- Seller Info -->
                                        <div class="seller-mini-info mb-3 p-2 bg-light rounded">
                                            <div class="d-flex align-items-center">
                                                <div class="seller-avatar me-2">
                                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                                         style="width: 30px; height: 30px;">
                                                        <i class="fas fa-store text-white small"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <small class="fw-bold">{{ $product->seller->sellerProfile->shop_name ?? $product->seller->full_name }}</small>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-map-marker-alt me-1"></i>
                                                        {{ $product->seller->sellerProfile->location ?? 'Tanzania' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Price and Rating -->
                                        <div class="product-footer">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div class="price-section">
                                                    <span class="h5 text-success fw-bold mb-0">
                                                        {{ number_format($product->price_tsh, 0) }} Tsh
                                                    </span>
                                                    @if($product->hasDiscount())
                                                        <br>
                                                        <small class="text-muted text-decoration-line-through">
                                                            {{ number_format($product->original_price_tsh, 0) }} Tsh
                                                        </small>
                                                    @endif
                                                </div>
                                                <div class="rating-section text-end">
                                                    <div class="stars small">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="fas fa-star{{ $i <= $product->average_rating ? '' : '-o' }} text-warning"></i>
                                                        @endfor
                                                    </div>
                                                    <small class="text-muted d-block">
                                                        ({{ $product->reviews_count }})
                                                    </small>
                                                </div>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="d-grid gap-2">
                                                @if($product->stock_quantity > 0)
                                                    <button class="btn btn-primary add-to-cart-btn" 
                                                            data-product-id="{{ $product->id }}">>
                                                        <i class="fas fa-shopping-cart me-2"></i>
                                                        Add to Cart
                                                    </button>
                                                @else
                                                    <button class="btn btn-secondary" disabled>
                                                        <i class="fas fa-times me-2"></i>
                                                        Out of Stock
                                                    </button>
                                                @endif
                                                
                                                <a href="{{ route('product.details', $product->id) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-2"></i>
                                                    View Details
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Added Date -->
                                        <small class="text-muted mt-2">
                                            <i class="fas fa-clock me-1"></i>
                                            Added {{ $wishlistItem->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Continue Shopping Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="text-center">
                        <h4 class="text-primary mb-3">Discover More Crafts</h4>
                        <p class="text-muted mb-4">Explore our marketplace for more amazing handcrafted products</p>
                        <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Wishlist -->
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="empty-wishlist-icon mb-4">
                            <i class="fas fa-heart-broken fa-5x text-muted"></i>
                        </div>
                        <h3 class="text-muted mb-3">Your Wishlist is Empty</h3>
                        <p class="lead text-muted mb-4">
                            Start exploring our amazing collection of handcrafted products<br>
                            and save your favorites for later!
                        </p>
                        
                        <!-- Quick Actions -->
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-search me-2"></i>
                                Browse Products
                            </a>
                            <a href="{{ route('products', ['category' => 'featured']) }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-star me-2"></i>
                                Featured Items
                            </a>
                        </div>

                        <!-- Benefits Section -->
                        <div class="row mt-5 pt-5">
                            <div class="col-md-4">
                                <div class="benefit-item text-center p-3">
                                    <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                                    <h5 class="text-primary">Save Favorites</h5>
                                    <p class="text-muted">Keep track of products you love for future purchase</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="benefit-item text-center p-3">
                                    <i class="fas fa-bell fa-3x text-primary mb-3"></i>
                                    <h5 class="text-primary">Get Notified</h5>
                                    <p class="text-muted">Receive updates on price changes and availability</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="benefit-item text-center p-3">
                                    <i class="fas fa-share-alt fa-3x text-primary mb-3"></i>
                                    <h5 class="text-primary">Easy Sharing</h5>
                                    <p class="text-muted">Share your favorite finds with friends and family</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Guest User -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="guest-icon mb-4">
                        <i class="fas fa-user-lock fa-5x text-muted"></i>
                    </div>
                    <h3 class="text-muted mb-3">Please Login to View Your Wishlist</h3>
                    <p class="lead text-muted mb-4">
                        Create an account or sign in to save your favorite products<br>
                        and access them anytime, anywhere!
                    </p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>
                            Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endauth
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

    .text-primary {
        color: var(--warm-brown) !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--warm-gold) 0%, var(--warm-orange) 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
    }

    .wishlist-card {
        transition: all 0.3s ease;
    }

    .wishlist-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .wishlist-image {
        transition: transform 0.3s ease;
    }

    .wishlist-card:hover .wishlist-image {
        transform: scale(1.05);
    }

    .remove-wishlist-btn {
        transition: all 0.3s ease;
        border-radius: 50% !important;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .remove-wishlist-btn:hover {
        background: #fff !important;
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .seller-mini-info {
        background: linear-gradient(135deg, #f8f9fa 0%, var(--cream) 100%) !important;
        transition: all 0.3s ease;
    }

    .benefit-item {
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        background: var(--cream);
        border-radius: 8px;
        transform: translateY(-3px);
    }

    .product-badges {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .fade-in {
        animation: fadeIn 0.6s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .empty-wishlist-icon i,
    .guest-icon i {
        opacity: 0.3;
    }

    @media (max-width: 768px) {
        .wishlist-actions {
            text-align: center;
            width: 100%;
            margin-top: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove item from wishlist
    document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            removeFromWishlist(productId);
        });
    });

    // Add to cart from wishlist
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            addToCartFromWishlist(productId);
        });
    });

    // Remove from wishlist function
    window.removeFromWishlist = function(productId) {
        if (!productId) return;

        fetch('/wishlist/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the card with animation
                const wishlistItem = document.querySelector(`[data-wishlist-item="${productId}"]`);
                if (wishlistItem) {
                    wishlistItem.style.transition = 'all 0.3s ease';
                    wishlistItem.style.transform = 'scale(0.8)';
                    wishlistItem.style.opacity = '0';
                    
                    setTimeout(() => {
                        wishlistItem.remove();
                        
                        // Check if wishlist is empty and reload page if needed
                        const remainingItems = document.querySelectorAll('[data-wishlist-item]');
                        if (remainingItems.length === 0) {
                            location.reload();
                        }
                    }, 300);
                }
                
                // Update wishlist counter
                updateWishlistCount(data.wishlist_count);
                showNotification(data.message, 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        });
    };

    // Add to cart from wishlist
    window.addToCartFromWishlist = function(productId) {
        // Get product data from the card
        const wishlistCard = document.querySelector(`[data-wishlist-item="${productId}"]`);
        if (!wishlistCard) return;

        const productName = wishlistCard.querySelector('.card-title a').textContent.trim();
        const productPrice = wishlistCard.querySelector('.price-section .h5').textContent.replace(/[^\d]/g, '');
        const productImage = wishlistCard.querySelector('.wishlist-image').src;
        const sellerName = wishlistCard.querySelector('.seller-mini-info .fw-bold').textContent.trim();
        const productDescription = wishlistCard.querySelector('.card-text').textContent.trim();

        const cartProduct = {
            product_id: parseInt(productId),
            name: productName,
            price: parseFloat(productPrice),
            image: productImage,
            seller_name: sellerName,
            description: productDescription,
            quantity: 1
        };

        // Get existing cart from localStorage
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const existingIndex = cart.findIndex(item => item.product_id === cartProduct.product_id);
        
        if (existingIndex !== -1) {
            cart[existingIndex].quantity += 1;
        } else {
            cart.push(cartProduct);
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        
        // Update cart count
        const cartBadge = document.querySelector('.cart-count');
        if (cartBadge) {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartBadge.textContent = totalItems;
        }

        showNotification('Product added to cart!', 'success');
    };

    // Clear all wishlist
    window.clearAllWishlist = function() {
        if (!confirm('Are you sure you want to remove all items from your wishlist?')) {
            return;
        }

        const productIds = Array.from(document.querySelectorAll('[data-wishlist-item]')).map(el => 
            el.getAttribute('data-wishlist-item')
        );

        Promise.all(productIds.map(id => 
            fetch('/wishlist/remove', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: id })
            })
        )).then(() => {
            location.reload();
        }).catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while clearing wishlist.', 'error');
        });
    };

    // Update wishlist counter in navbar
    function updateWishlistCount(count) {
        const wishlistBadge = document.querySelector('.wishlist-icon .icon-counter');
        if (wishlistBadge) {
            wishlistBadge.textContent = count;
        }
    }

    // Show notification
    function showNotification(message, type) {
        type = type === 'error' ? 'danger' : type;
        const notification = document.createElement('div');
        notification.className = 'alert alert-' + (type || 'info') + ' alert-dismissible fade show position-fixed';
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        
        document.body.appendChild(notification);
        
        setTimeout(function() {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }

    // Add fade-in animation to cards
    document.querySelectorAll('.wishlist-card, .benefit-item').forEach(element => {
        element.classList.add('fade-in');
    });
});
</script>
@endpush