@extends('layouts.app')

@section('title', $product->name . ' - Crafty Corner')
@section('meta_description', $product->short_description)

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products') }}">Products</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('products', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->name, 30) }}</li>
        </ol>
    </nav>

    <!-- Product Details Section -->
    <div class="row g-5">
        <!-- Product Images -->
        <div class="col-lg-6">
            <div class="product-gallery">
                <!-- Main Image -->
                <div class="main-image-container mb-3">
                    <img id="main-product-image" 
                         src="{{ $product->getImageUrl() }}" 
                         alt="{{ $product->name }}"
                         class="img-fluid rounded shadow-sm main-product-image">
                    
                    <!-- Badges -->
                    <div class="product-badges">
                        @if($product->is_featured)
                            <span class="badge bg-primary">Featured</span>
                        @endif
                        @if($product->hasDiscount())
                            <span class="badge bg-danger">-{{ $product->getDiscountPercentage() }}%</span>
                        @endif
                        @if($product->stock_quantity <= 5)
                            <span class="badge bg-warning text-dark">Only {{ $product->stock_quantity }} left</span>
                        @endif
                    </div>
                </div>

                <!-- Thumbnail Gallery -->
                @if($product->images->count() > 1)
                    <div class="thumbnail-gallery">
                        <div class="row g-2">
                            @foreach($product->images->take(4) as $image)
                                <div class="col-3">
                                    <img src="{{ asset('storage/' . $image->image_url) }}" 
                                         alt="{{ $image->alt_text }}"
                                         class="img-fluid rounded thumbnail-image"
                                         onclick="changeMainImage(this.src)">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Information -->
        <div class="col-lg-6">
            <div class="product-info">
                <!-- Product Title & Category -->
                <div class="mb-3">
                    @if($product->category)
                        <span class="badge bg-light text-primary mb-2">{{ $product->category->name }}</span>
                    @endif
                    <h1 class="product-title text-primary mb-2">{{ $product->name }}</h1>
                    <p class="text-muted">SKU: {{ $product->sku }}</p>
                </div>

                <!-- Seller Information -->
                <div class="seller-info mb-4 p-3 bg-light rounded">
                    <div class="d-flex align-items-center">
                        <div class="seller-avatar me-3">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-store text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">{{ $product->seller->sellerProfile->shop_name ?? $product->seller->full_name }}</h6>
                            <p class="text-muted small mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ $product->seller->sellerProfile->location ?? 'Tanzania' }}
                            </p>
                            @if($product->seller->sellerProfile)
                                <div class="seller-rating small">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= ($product->seller->sellerProfile->average_rating ?? 0) ? '' : '-o' }} text-warning"></i>
                                    @endfor
                                    <span class="text-muted">({{ $product->seller->sellerProfile->total_orders ?? 0 }} orders)</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Price & Ratings -->
                <div class="price-rating mb-4">
                    <div class="price-section mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="current-price fs-3 fw-bold text-success">{{ number_format($product->price_tsh, 0) }} Tsh</span>
                            @if($product->hasDiscount())
                                <span class="original-price fs-5 text-muted text-decoration-line-through">{{ number_format($product->original_price_tsh, 0) }} Tsh</span>
                                <span class="badge bg-danger">Save {{ number_format($product->original_price_tsh - $product->price_tsh, 0) }} Tsh</span>
                            @endif
                        </div>
                    </div>

                    <!-- Product Rating -->
                    <div class="rating-section">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $product->average_rating ? '' : '-o' }} text-warning"></i>
                                @endfor
                            </div>
                            <span class="fw-bold">{{ number_format($product->average_rating, 1) }}</span>
                            <span class="text-muted">({{ $product->reviews_count }} {{ Str::plural('review', $product->reviews_count) }})</span>
                        </div>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="description mb-4">
                    <h5 class="fw-bold mb-3">Description</h5>
                    <p class="text-muted">{{ $product->short_description }}</p>
                    @if($product->description && $product->description !== $product->short_description)
                        <div class="full-description" id="full-description" style="display: none;">
                            <p class="text-muted">{{ $product->description }}</p>
                        </div>
                        <button class="btn btn-link p-0 text-primary" onclick="toggleDescription()">
                            <span id="desc-toggle-text">Read More</span> <i class="fas fa-chevron-down" id="desc-toggle-icon"></i>
                        </button>
                    @endif
                </div>

                <!-- Specifications -->
                @if($product->specifications)
                    <div class="specifications mb-4">
                        <h5 class="fw-bold mb-3">Specifications</h5>
                        <div class="specs-list">
                            @foreach($product->specifications as $key => $value)
                                <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                                    <span class="fw-medium">{{ ucfirst($key) }}:</span>
                                    <span class="text-muted">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity & Add to Cart -->
                <div class="purchase-section">
                    <form id="add-to-cart-form" class="mb-4">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="quantity" class="form-label fw-bold">Quantity</label>
                                <div class="quantity-controls d-flex">
                                    <button type="button" class="btn btn-outline-secondary quantity-btn" onclick="adjustQuantity(-1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="quantity" name="quantity" class="form-control text-center mx-2" 
                                           value="1" min="1" max="{{ $product->stock_quantity }}" style="width: 80px;">
                                    <button type="button" class="btn btn-outline-secondary quantity-btn" onclick="adjustQuantity(1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <small class="text-muted">{{ $product->stock_quantity }} available</small>
                            </div>
                            <div class="col-md-8">
                                <div class="d-grid gap-2">
                                    @if($product->stock_quantity > 0)
                                        <button type="button" class="btn btn-primary btn-lg" onclick="addToCart()">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-secondary btn-lg" disabled>
                                            <i class="fas fa-times me-2"></i>Out of Stock
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Action Buttons -->
                    <div class="action-buttons d-flex gap-2 mb-4">
                        <button class="btn btn-outline-primary" data-action="wishlist" data-product-id="{{ $product->id }}">
                            <i class="fas fa-heart me-2"></i>Add to Wishlist
                        </button>
                        <button class="btn btn-outline-info" data-action="share">
                            <i class="fas fa-share-alt me-2"></i>Share
                        </button>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="trust-indicators">
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="trust-item p-2">
                                    <i class="fas fa-shield-alt text-success fs-4 mb-2"></i>
                                    <small class="d-block">Secure Payment</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="trust-item p-2">
                                    <i class="fas fa-truck text-primary fs-4 mb-2"></i>
                                    <small class="d-block">Fast Delivery</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="trust-item p-2">
                                    <i class="fas fa-undo text-info fs-4 mb-2"></i>
                                    <small class="d-block">Easy Returns</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Tabs Section -->
    <div class="product-tabs mt-5">
        <ul class="nav nav-tabs" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
                    Description
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                    Reviews ({{ $product->reviews_count }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button" role="tab">
                    Comments ({{ $product->comments->count() }})
                </button>
            </li>
        </ul>
        <div class="tab-content" id="productTabsContent">
            <!-- Description Tab -->
            <div class="tab-pane fade show active" id="description" role="tabpanel">
                <div class="p-4">
                    <h5 class="fw-bold mb-3">Product Description</h5>
                    <p class="text-muted mb-4">{{ $product->description ?? $product->short_description }}</p>
                    
                    @if($product->specifications)
                        <h6 class="fw-bold mb-3">Specifications</h6>
                        <div class="specifications-table">
                            @foreach($product->specifications as $key => $value)
                                <div class="row border-bottom py-2">
                                    <div class="col-md-4 fw-medium">{{ ucfirst($key) }}</div>
                                    <div class="col-md-8 text-muted">{{ $value }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Reviews Tab -->
            <div class="tab-pane fade" id="reviews" role="tabpanel">
                <div class="p-4">
                    <!-- Add Review Form -->
                    @auth
                    <div class="add-review-section mb-4">
                        <h5 class="fw-bold mb-3">Write a Review</h5>
                        <form id="review-form" class="p-4 bg-light rounded">
                            <div class="row g-3">
                                <!-- Star Rating -->
                                <div class="col-12">
                                    <label class="form-label fw-bold">Your Rating <span class="text-danger">*</span></label>
                                    <div class="star-rating mb-2">
                                        <input type="hidden" id="rating-input" name="rating" value="0" required>
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star star-clickable" data-rating="{{ $i }}" style="cursor: pointer; color: #ddd; font-size: 1.5rem;"></i>
                                        @endfor
                                        <span class="rating-text ms-2 text-muted">Click to rate</span>
                                    </div>
                                </div>
                                
                                <!-- Review Title -->
                                <div class="col-md-6">
                                    <label for="review-title" class="form-label">Review Title (Optional)</label>
                                    <input type="text" class="form-control" id="review-title" name="title" 
                                           placeholder="Great product!" maxlength="100">
                                </div>
                                
                                <!-- Review Text -->
                                <div class="col-12">
                                    <label for="review-text" class="form-label">Your Review (Optional)</label>
                                    <textarea class="form-control" id="review-text" name="review_text" rows="4" 
                                              placeholder="Tell others about your experience with this product..." 
                                              maxlength="2000"></textarea>
                                    <small class="text-muted">Maximum 2000 characters</small>
                                </div>
                                
                                <!-- Submit Button -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-star me-2"></i>Submit Review
                                    </button>
                                    <small class="text-muted ms-3">Your review will be visible to other customers</small>
                                </div>
                            </div>
                        </form>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <a href="{{ route('login') }}" class="alert-link">Login</a> to write a review for this product.
                    </div>
                    @endauth

                    <hr class="my-4">

                    <div class="reviews-summary mb-4">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <div class="average-rating">
                                    <h2 class="display-4 fw-bold text-primary">{{ number_format($product->average_rating, 1) }}</h2>
                                    <div class="stars mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $product->average_rating ? '' : '-o' }} text-warning fs-5"></i>
                                        @endfor
                                    </div>
                                    <p class="text-muted">{{ $product->reviews_count }} {{ Str::plural('review', $product->reviews_count) }}</p>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <!-- Rating Distribution -->
                                @for($i = 5; $i >= 1; $i--)
                                    @php
                                        $ratingCount = $product->reviews->where('rating', $i)->count();
                                        $percentage = $product->reviews_count > 0 ? ($ratingCount / $product->reviews_count) * 100 : 0;
                                    @endphp
                                    <div class="rating-bar d-flex align-items-center mb-2">
                                        <span class="me-2">{{ $i }} <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-grow-1 me-2">
                                            <div class="progress-bar bg-warning" data-width="{{ $percentage }}"></div>
                                        </div>
                                        <span class="text-muted">{{ $ratingCount }}</span>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <!-- Reviews List -->
                    <div class="reviews-list" id="reviews-list">
                        @forelse($product->reviews->where('is_approved', true) as $review)
                            <div class="review-item border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            {{ $review->buyer->full_name }}
                                            @if($review->is_verified_purchase)
                                                <span class="badge bg-success ms-2">Verified Purchase</span>
                                            @endif
                                        </h6>
                                        <div class="stars mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }} text-warning"></i>
                                            @endfor
                                        </div>
                                        @if($review->title)
                                            <h6 class="text-primary mb-1">{{ $review->title }}</h6>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                                @if($review->review_text)
                                    <p class="text-muted mb-0">{{ $review->review_text }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-4" id="no-reviews-message">
                                <i class="fas fa-star-o fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No reviews yet</h5>
                                <p class="text-muted">Be the first to review this product!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Comments Tab -->
            <div class="tab-pane fade" id="comments" role="tabpanel">
                <div class="p-4">
                    <!-- Add Comment Form -->
                    @auth
                    <div class="add-comment-section mb-4">
                        <h5 class="fw-bold mb-3">Leave a Comment</h5>
                        <form id="comment-form" class="p-4 bg-light rounded">
                            <div class="mb-3">
                                <label for="comment-text" class="form-label">Your Comment <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="comment-text" name="comment_text" rows="4" 
                                          placeholder="Ask questions, share thoughts, or discuss this product..." 
                                          maxlength="1000" required></textarea>
                                <small class="text-muted">Maximum 1000 characters</small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-comment me-2"></i>Post Comment
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <a href="{{ route('login') }}" class="alert-link">Login</a> to leave a comment about this product.
                    </div>
                    @endauth

                    <hr class="my-4">

                    <!-- Comments List -->
                    <div class="comments-list" id="comments-list">
                        @forelse($product->comments->where('is_approved', true)->where('parent_id', null) as $comment)
                            <div class="comment-item border-bottom pb-3 mb-3" data-comment-id="{{ $comment->id }}">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-bold mb-0">{{ $comment->user->full_name }}</h6>
                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="text-muted mb-2">{{ $comment->comment_text }}</p>
                                
                                @auth
                                <button class="btn btn-link btn-sm p-0 text-primary reply-btn" data-comment-id="{{ $comment->id }}">
                                    <i class="fas fa-reply me-1"></i>Reply
                                </button>
                                @endauth
                                
                                <!-- Replies -->
                                @if($comment->replies->where('is_approved', true)->count() > 0)
                                    <div class="replies ms-4 mt-3">
                                        @foreach($comment->replies->where('is_approved', true) as $reply)
                                            <div class="reply-item border-start border-primary ps-3 mb-2">
                                                <div class="d-flex justify-content-between align-items-start mb-1">
                                                    <small class="fw-bold">{{ $reply->user->full_name }}</small>
                                                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="small text-muted mb-0">{{ $reply->comment_text }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                
                                <!-- Reply Form (hidden by default) -->
                                @auth
                                <div class="reply-form mt-3" id="reply-form-{{ $comment->id }}" style="display: none;">
                                    <form class="reply-comment-form" data-parent-id="{{ $comment->id }}">
                                        <div class="mb-2">
                                            <textarea class="form-control form-control-sm" name="comment_text" rows="2" 
                                                      placeholder="Write your reply..." maxlength="500" required></textarea>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-reply me-1"></i>Reply
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm cancel-reply" data-comment-id="{{ $comment->id }}">
                                                Cancel
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                @endauth
                            </div>
                        @empty
                            <div class="text-center py-4" id="no-comments-message">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No comments yet</h5>
                                <p class="text-muted">Start the conversation about this product!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="related-products mt-5">
            <h3 class="fw-bold mb-4">Related Products</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card border-0 shadow-sm">
                            <div class="position-relative">
                                <img src="{{ $relatedProduct->getImageUrl() }}" 
                                     class="card-img-top" 
                                     alt="{{ $relatedProduct->name }}"
                                     style="height: 200px; object-fit: cover;">
                                @if($relatedProduct->hasDiscount())
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">-{{ $relatedProduct->getDiscountPercentage() }}%</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">
                                    <a href="{{ route('product.details', $relatedProduct->id) }}" class="text-decoration-none text-primary">
                                        {{ Str::limit($relatedProduct->name, 30) }}
                                    </a>
                                </h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-success">{{ number_format($relatedProduct->price_tsh, 0) }} Tsh</span>
                                    <div class="stars small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $relatedProduct->average_rating ? '' : '-o' }} text-warning"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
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

    .main-product-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        cursor: zoom-in;
        transition: transform 0.3s ease;
    }

    .main-product-image:hover {
        transform: scale(1.05);
    }

    .thumbnail-image {
        width: 100%;
        height: 80px;
        object-fit: cover;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .thumbnail-image:hover {
        border-color: var(--warm-orange);
        transform: scale(1.05);
    }

    .product-badges {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .seller-info {
        background: linear-gradient(135deg, #f8f9fa 0%, var(--cream) 100%) !important;
    }

    .quantity-btn {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .trust-item {
        transition: all 0.3s ease;
    }

    .trust-item:hover {
        background: var(--cream);
        border-radius: 8px;
        transform: translateY(-2px);
    }

    .nav-tabs .nav-link {
        color: var(--warm-brown);
        border: none;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link.active {
        color: var(--warm-orange);
        border-bottom-color: var(--warm-orange);
        background: transparent;
    }

    .rating-bar .progress {
        height: 8px;
    }

    .product-card {
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .breadcrumb-item a {
        color: var(--warm-brown);
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: var(--warm-orange);
    }

    .fade-in {
        animation: fadeIn 0.6s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Star Rating Styles */
    .star-rating .star-clickable {
        transition: color 0.2s ease;
        margin-right: 5px;
    }

    .star-rating .star-clickable:hover,
    .star-rating .star-clickable.active {
        color: #ffc107 !important;
    }

    .star-rating .star-clickable:hover ~ .star-clickable {
        color: #ddd !important;
    }

    /* Form Styles */
    .add-review-section,
    .add-comment-section {
        background: linear-gradient(135deg, #f8f9fa 0%, var(--cream) 100%);
    }

    .reply-form {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }

    .btn-link {
        text-decoration: none !important;
    }

    .btn-link:hover {
        text-decoration: underline !important;
    }

    /* Loading States */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }

    @media (max-width: 768px) {
        .main-product-image {
            height: 250px;
        }
        
        .product-title {
            font-size: 1.5rem;
        }
        
        .current-price {
            font-size: 1.8rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<!-- Hidden data for JavaScript -->
<div id="user-auth-data" style="display: none;" 
     data-authenticated="{{ auth()->check() ? 'true' : 'false' }}" 
     data-login-url="{{ route('login') }}"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get auth data from hidden element
    const authData = document.getElementById('user-auth-data');
    const isAuthenticated = authData.getAttribute('data-authenticated') === 'true';
    const loginUrl = authData.getAttribute('data-login-url');
    
    // Product data for cart - using hidden input fields to avoid template parsing issues
    const productDataElement = document.getElementById('product-data');
    if (!productDataElement) {
        // Create hidden element with product data
        const hiddenDiv = document.createElement('div');
        hiddenDiv.id = 'product-data';
        hiddenDiv.style.display = 'none';
        hiddenDiv.innerHTML = `
            <input type="hidden" data-product-id="{{ $product->id }}">
            <input type="hidden" data-product-name="{{ addslashes($product->name) }}">
            <input type="hidden" data-product-price="{{ $product->price_tsh }}">
            <input type="hidden" data-product-image="{{ $product->getImageUrl() }}">
            <input type="hidden" data-seller-name="{{ addslashes($product->seller->sellerProfile->shop_name ?? $product->seller->full_name) }}">
            <input type="hidden" data-product-description="{{ addslashes($product->short_description) }}">
            <input type="hidden" data-stock-quantity="{{ $product->stock_quantity }}">
        `;
        document.body.appendChild(hiddenDiv);
    }
    
    // Extract product data from hidden inputs
    const productData = {
        product_id: parseInt(document.querySelector('[data-product-id]').getAttribute('data-product-id')),
        name: document.querySelector('[data-product-name]').getAttribute('data-product-name'),
        price: parseFloat(document.querySelector('[data-product-price]').getAttribute('data-product-price')),
        image: document.querySelector('[data-product-image]').getAttribute('data-product-image'),
        seller_name: document.querySelector('[data-seller-name]').getAttribute('data-seller-name'),
        description: document.querySelector('[data-product-description]').getAttribute('data-product-description'),
        stock_quantity: parseInt(document.querySelector('[data-stock-quantity]').getAttribute('data-stock-quantity'))
    };

    // Event listeners for action buttons
    document.addEventListener('click', function(e) {
        const button = e.target.closest('[data-action]');
        if (!button) return;
        
        const action = button.getAttribute('data-action');
        
        if (action === 'wishlist') {
            const productId = button.getAttribute('data-product-id');
            addToWishlist(productId);
        } else if (action === 'share') {
            shareProduct();
        }
    });

    // Quantity adjustment
    window.adjustQuantity = function(change) {
        const input = document.getElementById('quantity');
        const newValue = parseInt(input.value) + change;
        const maxValue = parseInt(input.max);
        
        if (newValue >= 1 && newValue <= maxValue) {
            input.value = newValue;
        }
    };

    // Add to cart function
    window.addToCart = function() {
        const quantity = parseInt(document.getElementById('quantity').value);
        
        if (quantity > productData.stock_quantity) {
            showNotification('Not enough stock available!', 'warning');
            return;
        }

        const cartProduct = {
            product_id: productData.product_id,
            name: productData.name,
            price: productData.price,
            image: productData.image,
            seller_name: productData.seller_name,
            description: productData.description,
            quantity: quantity
        };

        // Get existing cart from localStorage
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const existingIndex = cart.findIndex(item => item.product_id === cartProduct.product_id);
        
        if (existingIndex !== -1) {
            cart[existingIndex].quantity += quantity;
        } else {
            cart.push(cartProduct);
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        showNotification('Product added to cart!', 'success');
        
        // Update cart count if there's a cart counter on the page
        updateCartCount();
    };

    // Change main image
    window.changeMainImage = function(src) {
        const mainImage = document.getElementById('main-product-image');
        if (mainImage) {
            mainImage.src = src;
        }
    };

    // Toggle description
    window.toggleDescription = function() {
        const fullDesc = document.getElementById('full-description');
        const toggleText = document.getElementById('desc-toggle-text');
        const toggleIcon = document.getElementById('desc-toggle-icon');
        
        if (fullDesc && toggleText && toggleIcon) {
            if (fullDesc.style.display === 'none' || fullDesc.style.display === '') {
                fullDesc.style.display = 'block';
                toggleText.textContent = 'Read Less';
                toggleIcon.classList.replace('fa-chevron-down', 'fa-chevron-up');
            } else {
                fullDesc.style.display = 'none';
                toggleText.textContent = 'Read More';
                toggleIcon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            }
        }
    };

    // Event delegation for action buttons
    document.addEventListener('click', function(e) {
        const button = e.target.closest('[data-action]');
        if (!button) return;
        
        const action = button.getAttribute('data-action');
        
        if (action === 'wishlist') {
            const productId = button.getAttribute('data-product-id');
            if (productId) {
                addToWishlist(parseInt(productId));
            }
        } else if (action === 'share') {
            shareProduct();
        }
    });

    // Add to wishlist - fixed to avoid Blade directive parsing in JS
    function addToWishlist(productId) {
        // Check if user is authenticated via hidden data element
        const authData = document.getElementById('user-auth-data');
        const isAuthenticated = authData ? authData.getAttribute('data-authenticated') === 'true' : false;
        const loginUrl = authData ? authData.getAttribute('data-login-url') : '/login';
        
        if (isAuthenticated) {
            fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    
                    // Update wishlist counter
                    const wishlistBadge = document.querySelector('.wishlist-icon .icon-counter');
                    if (wishlistBadge) {
                        wishlistBadge.textContent = data.wishlist_count;
                    }
                    
                    // Update button appearance
                    const wishlistBtn = document.querySelector('[data-action="wishlist"][data-product-id="' + productId + '"]');
                    if (wishlistBtn && data.in_wishlist) {
                        wishlistBtn.innerHTML = '<i class="fas fa-heart text-danger me-2"></i>In Wishlist';
                        wishlistBtn.classList.remove('btn-outline-primary');
                        wishlistBtn.classList.add('btn-outline-danger');
                    } else if (wishlistBtn) {
                        wishlistBtn.innerHTML = '<i class="fas fa-heart me-2"></i>Add to Wishlist';
                        wishlistBtn.classList.remove('btn-outline-danger');
                        wishlistBtn.classList.add('btn-outline-primary');
                    }
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            });
        } else {
            showNotification('Please login to add items to wishlist.', 'info');
            setTimeout(() => {
                window.location.href = loginUrl;
            }, 1500);
        }
    }

    // Share product - updated to use proper function syntax
    function shareProduct() {
        if (navigator.share) {
            navigator.share({
                title: productData.name,
                text: productData.description,
                url: window.location.href
            }).catch(err => console.log('Error sharing:', err));
        } else {
            // Fallback: copy to clipboard
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    showNotification('Product link copied to clipboard!', 'success');
                }).catch(() => {
                    showNotification('Could not copy link to clipboard', 'warning');
                });
            } else {
                showNotification('Sharing not supported on this device', 'info');
            }
        }
    }

    // Update cart count
    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        
        // Update cart badge if it exists
        const cartBadge = document.querySelector('.cart-count');
        if (cartBadge) {
            cartBadge.textContent = totalItems;
        }
    }

    // Show notification
    function showNotification(message, type) {
        type = type || 'info';
        const notification = document.createElement('div');
        notification.className = 'alert alert-' + type + ' alert-dismissible fade show position-fixed';
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        
        document.body.appendChild(notification);
        
        setTimeout(function() {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }

    // Add fade-in animation
    const elementsToAnimate = document.querySelectorAll('.row, .card, .tab-pane');
    elementsToAnimate.forEach(function(element) {
        element.classList.add('fade-in');
    });

    // Initialize cart count on load
    updateCartCount();
    
    // Set progress bar widths from data attributes
    document.querySelectorAll('.progress-bar[data-width]').forEach(function(bar) {
        const width = bar.getAttribute('data-width');
        bar.style.width = width + '%';
    });

    // Star Rating Functionality
    const stars = document.querySelectorAll('.star-clickable');
    const ratingInput = document.getElementById('rating-input');
    const ratingText = document.querySelector('.rating-text');
    
    if (stars.length > 0 && ratingInput) {
        let selectedRating = 0;
        
        stars.forEach(star => {
            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                highlightStars(rating);
                updateRatingText(rating);
            });
            
            star.addEventListener('mouseout', function() {
                highlightStars(selectedRating);
                updateRatingText(selectedRating);
            });
            
            star.addEventListener('click', function() {
                selectedRating = parseInt(this.getAttribute('data-rating'));
                ratingInput.value = selectedRating;
                highlightStars(selectedRating);
                updateRatingText(selectedRating);
            });
        });
        
        function highlightStars(rating) {
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.style.color = '#ffc107';
                } else {
                    star.style.color = '#ddd';
                }
            });
        }
        
        function updateRatingText(rating) {
            const texts = ['Click to rate', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
            if (ratingText) {
                ratingText.textContent = texts[rating] || texts[0];
            }
        }
    }

    // Review Form Submission
    const reviewForm = document.getElementById('review-form');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const rating = ratingInput ? ratingInput.value : 0;
            if (rating === '0' || rating === 0) {
                showNotification('Please select a rating', 'warning');
                return;
            }
            
            const formData = {
                product_id: productData.product_id,
                rating: rating,
                title: document.getElementById('review-title').value,
                review_text: document.getElementById('review-text').value
            };
            
            submitForm('/reviews', formData, this, function(response) {
                if (response.success) {
                    addReviewToList(response.review);
                    reviewForm.reset();
                    selectedRating = 0;
                    highlightStars(0);
                    updateRatingText(0);
                    ratingInput.value = 0;
                    
                    // Hide no reviews message
                    const noReviewsMessage = document.getElementById('no-reviews-message');
                    if (noReviewsMessage) {
                        noReviewsMessage.style.display = 'none';
                    }
                }
            });
        });
    }

    // Comment Form Submission
    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                product_id: productData.product_id,
                comment_text: document.getElementById('comment-text').value
            };
            
            submitForm('/comments', formData, this, function(response) {
                if (response.success) {
                    addCommentToList(response.comment);
                    commentForm.reset();
                    
                    // Hide no comments message
                    const noCommentsMessage = document.getElementById('no-comments-message');
                    if (noCommentsMessage) {
                        noCommentsMessage.style.display = 'none';
                    }
                }
            });
        });
    }

    // Reply Button Click
    document.addEventListener('click', function(e) {
        if (e.target.closest('.reply-btn')) {
            const commentId = e.target.closest('.reply-btn').getAttribute('data-comment-id');
            const replyForm = document.getElementById('reply-form-' + commentId);
            if (replyForm) {
                replyForm.style.display = replyForm.style.display === 'none' ? 'block' : 'none';
            }
        }
        
        if (e.target.closest('.cancel-reply')) {
            const commentId = e.target.closest('.cancel-reply').getAttribute('data-comment-id');
            const replyForm = document.getElementById('reply-form-' + commentId);
            if (replyForm) {
                replyForm.style.display = 'none';
                replyForm.querySelector('textarea').value = '';
            }
        }
    });

    // Reply Form Submission
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('reply-comment-form')) {
            e.preventDefault();
            
            const parentId = e.target.getAttribute('data-parent-id');
            const formData = {
                product_id: productData.product_id,
                comment_text: e.target.querySelector('textarea').value,
                parent_id: parentId
            };
            
            submitForm('/comments', formData, e.target, function(response) {
                if (response.success) {
                    addReplyToComment(parentId, response.comment);
                    e.target.reset();
                    document.getElementById('reply-form-' + parentId).style.display = 'none';
                }
            });
        }
    });

    // Generic Form Submission Function
    function submitForm(url, data, form, onSuccess) {
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        
        // Show loading state
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
        submitButton.disabled = true;
        form.classList.add('loading');
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}"
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(response => {
            if (response.success) {
                showNotification(response.message, 'success');
                onSuccess(response);
            } else {
                showNotification(response.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            // Reset loading state
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
            form.classList.remove('loading');
        });
    }

    // Add Review to List
    function addReviewToList(review) {
        const reviewsList = document.getElementById('reviews-list');
        if (reviewsList) {
            const reviewHtml = `
                <div class="review-item border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1">
                                ${review.buyer_name}
                                ${review.is_verified_purchase ? '<span class="badge bg-success ms-2">Verified Purchase</span>' : ''}
                            </h6>
                            <div class="stars mb-1">
                                ${generateStars(review.rating)}
                            </div>
                            ${review.title ? `<h6 class="text-primary mb-1">${review.title}</h6>` : ''}
                        </div>
                        <small class="text-muted">${review.created_at}</small>
                    </div>
                    ${review.review_text ? `<p class="text-muted mb-0">${review.review_text}</p>` : ''}
                </div>
            `;
            reviewsList.insertAdjacentHTML('afterbegin', reviewHtml);
        }
    }

    // Add Comment to List
    function addCommentToList(comment) {
        const commentsList = document.getElementById('comments-list');
        if (commentsList) {
            const commentHtml = `
                <div class="comment-item border-bottom pb-3 mb-3" data-comment-id="${comment.id}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">${comment.user_name}</h6>
                        <small class="text-muted">${comment.created_at}</small>
                    </div>
                    <p class="text-muted mb-2">${comment.comment_text}</p>
                    @auth
                    <button class="btn btn-link btn-sm p-0 text-primary reply-btn" data-comment-id="${comment.id}">
                        <i class="fas fa-reply me-1"></i>Reply
                    </button>
                    <div class="reply-form mt-3" id="reply-form-${comment.id}" style="display: none;">
                        <form class="reply-comment-form" data-parent-id="${comment.id}">
                            <div class="mb-2">
                                <textarea class="form-control form-control-sm" name="comment_text" rows="2" 
                                          placeholder="Write your reply..." maxlength="500" required></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-reply me-1"></i>Reply
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm cancel-reply" data-comment-id="${comment.id}">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                    @endauth
                </div>
            `;
            commentsList.insertAdjacentHTML('afterbegin', commentHtml);
        }
    }

    // Add Reply to Comment
    function addReplyToComment(parentId, reply) {
        const commentItem = document.querySelector(`[data-comment-id="${parentId}"]`);
        if (commentItem) {
            let repliesContainer = commentItem.querySelector('.replies');
            if (!repliesContainer) {
                repliesContainer = document.createElement('div');
                repliesContainer.className = 'replies ms-4 mt-3';
                const replyForm = commentItem.querySelector('.reply-form');
                commentItem.insertBefore(repliesContainer, replyForm);
            }
            
            const replyHtml = `
                <div class="reply-item border-start border-primary ps-3 mb-2">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <small class="fw-bold">${reply.user_name}</small>
                        <small class="text-muted">${reply.created_at}</small>
                    </div>
                    <p class="small text-muted mb-0">${reply.comment_text}</p>
                </div>
            `;
            repliesContainer.insertAdjacentHTML('beforeend', replyHtml);
        }
    }

    // Generate Stars HTML
    function generateStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= rating) {
                stars += '<i class="fas fa-star text-warning"></i>';
            } else {
                stars += '<i class="fas fa-star-o text-warning"></i>';
            }
        }
        return stars;
    }
});
</script>
@endpush