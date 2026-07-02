@extends('layouts.app')

@section('title', 'CraftyCorner')
@section('page_title', 'Authentic Tanzanian Crafts & Artisan Marketplace')
@section('meta_description', 'Discover authentic Tanzanian handmade crafts, traditional artwork, and unique African DIY products. Support local artisans and bring African heritage to your home.')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row">
            <div class="col-6 hero-content fade-in-up">
                <h1 class="display-4 fw-bold mb-4">
                    Discover Authentic <br>
                    <span style="color: var(--gold-accent);">Tanzanian Crafts</span>
                </h1>
                <p class="lead mb-4">
                    Connect with talented artisans and bring home unique, handmade treasures that tell the story of Tanzania's rich cultural heritage. From Maasai beadwork to Makonde carvings.
                </p>
                <div class="hero-buttons">
                    <a href="{{ url('/products') }}" class="btn btn-secondary btn-lg me-3 mb-2">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    <a href="{{ url('/about') }}" class="btn btn-outline btn-lg mb-2">
                        <i class="fas fa-info-circle me-2"></i>Learn More
                    </a>
                </div>
                <div class="hero-stats mt-5">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="counter" data-target="500">0</div>
                            <small>Artisans</small>
                        </div>
                        <div class="col-4">
                            <div class="counter" data-target="2500">0</div>
                            <small>Products</small>
                        </div>
                        <div class="col-4">
                            <div class="counter" data-target="15000">0</div>
                            <small>Happy Customers</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 fade-in">
                <div class="hero-image text-center">
                    <img src="https://images.unsplash.com/photo-1582582621959-48d27397dc69?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Beautiful Tanzanian kitenge fabrics and traditional crafts displayed by local artisans"
                         class="rounded-lg shadow-lg"
                         style="max-width: 500px; width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Explore Our Categories</h2>
            <p class="lead text-muted">Discover the diverse world of Tanzanian craftsmanship</p>
        </div>
        
        <div class="row">
            @forelse($categories as $category)
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="{{ $category->icon ?? 'fas fa-box' }}"></i>
                    </div>
                    <h5>{{ $category->name }}</h5>
                    <p class="text-muted">{{ $category->description }}</p>
                    <a href="{{ route('products', ['category' => $category->slug]) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            @empty
            <!-- Fallback static categories if none in database -->
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-basket-shopping"></i>
                    </div>
                    <h5>Basketry & Weaving</h5>
                    <p class="text-muted">Traditional sisal and palm leaf baskets</p>
                    <a href="{{ route('products', ['category' => 'basketry']) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-vase"></i>
                    </div>
                    <h5>Pottery & Ceramics</h5>
                    <p class="text-muted">Handcrafted clay pots, bowls, and decorative items</p>
                    <a href="{{ route('products', ['category' => 'pottery']) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h5>Wood Crafts</h5>
                    <p class="text-muted">Makonde carvings, furniture, and sculptures</p>
                    <a href="{{ route('products', ['category' => 'woodcraft']) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h5>Jewelry & Beadwork</h5>
                    <p class="text-muted">Maasai beadwork and traditional jewelry</p>
                    <a href="{{ route('products', ['category' => 'jewelry']) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h5>Textiles & Fabrics</h5>
                    <p class="text-muted">Vitenge, kitenge, batik, and traditional fabrics</p>
                    <a href="{{ route('products', ['category' => 'textiles']) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            
            <div class="col-2 fade-in-up">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <h5>Leather Goods</h5>
                    <p class="text-muted">Sandals, shoes, bags, chairs, and accessories</p>
                    <a href="{{ route('products', ['category' => 'leather']) }}" class="btn btn-outline btn-sm">View Products</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Featured Products</h2>
            <p class="lead text-muted">Handpicked treasures from our talented artisans</p>
        </div>
        
        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-3 fade-in-up" style="padding: 0 0.75rem; margin-bottom: 1.5rem;">
                <div class="card product-card">
                    <img src="{{ $product->getImageUrl() }}" 
                         class="card-img-top product-image" 
                         alt="{{ $product->name }} - {{ $product->category->name ?? 'Handcrafted item' }} by {{ $product->seller->full_name }}"
                         data-fallback="{{ asset('images/default-product.svg') }}"
                         onload="this.style.opacity=1"
                         onerror="handleImageError(this)">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge">{{ $product->category->name ?? 'Crafts' }}</span>
                            <div class="d-flex flex-column align-items-end gap-1">
                                @if($product->stock_quantity <= 0)
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                                <button class="wishlist-btn" title="Add to wishlist">
                                    🤍
                                </button>
                            </div>
                        </div>
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="text-muted mb-2">by {{ $product->seller->full_name }}</p>
                        <div class="product-rating mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= $product->average_rating ? '' : '-o' }}"></i>
                            @endfor
                            <span class="text-muted ms-1">({{ number_format($product->average_rating, 1) }})</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="product-price">{{ number_format($product->price_tsh) }} Tsh</span>
                            @if($product->stock_quantity > 0)
                                <a href="{{ route('product.details', $product->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            @else
                                <span class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-times me-1"></i>Out of Stock
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No products available yet</h4>
                    <p class="text-muted">Our artisans are working hard to bring you amazing crafts. Check back soon!</p>
                    @if(auth()->check() && auth()->user()->isSeller() && auth()->user()->isApproved())
                        <a href="{{ route('seller.products.create') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-plus me-2"></i>Add Your First Product
                        </a>
                    @endif
                </div>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-5 fade-in-up">
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag me-2"></i>View All Products
            </a>
        </div>
    </div>
</section>

<!-- Popular Artisans -->
<section class="py-5 bg-light-brown">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Meet Our Featured Artisans</h2>
            <p class="lead text-muted">The talented creators behind our authentic crafts</p>
        </div>
        
        <div class="row g-4">
            @forelse($featuredArtisans as $artisan)
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="card text-center">
                    <div class="card-body p-4">
                        <img src="{{ $artisan->profile_photo_url }}" 
                             alt="Portrait of {{ $artisan->name }}, {{ $artisan->specialty }} from {{ $artisan->location }}"
                             class="rounded-circle mb-3 shadow" 
                             style="width: 100px; height: 100px; object-fit: cover;">
                        <h5 class="card-title">{{ $artisan->name }}</h5>
                        <p class="text-primary mb-1">{{ $artisan->specialty }}</p>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $artisan->location }}
                        </p>
                        <p class="text-muted small mb-3">{{ $artisan->description }}</p>
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <strong class="text-primary">{{ $artisan->experience }}</strong>
                                <br><small class="text-muted">Experience</small>
                            </div>
                            <div class="col-6">
                                <strong class="text-primary">{{ $artisan->product_count }}</strong>
                                <br><small class="text-muted">Products</small>
                            </div>
                        </div>
                        <a href="{{ route('artisan.profile', $artisan->slug) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye me-1"></i>View Profile
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No featured artisans available</h4>
                    <p class="text-muted">We're working on featuring talented artisans. Check back soon!</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Why Choose CraftyCorner -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Why Choose CraftyCorner?</h2>
            <p class="lead text-muted">Your trusted partner in authentic African craftsmanship</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 fade-in-up">
                <div class="text-center p-4">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-certificate text-white fa-2x"></i>
                    </div>
                    <h4>100% Authentic</h4>
                    <p class="text-muted">Every product is handcrafted by verified Tanzanian artisans using traditional techniques passed down through generations.</p>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in-up">
                <div class="text-center p-4">
                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-heart text-white fa-2x"></i>
                    </div>
                    <h4>Supporting Artisans</h4>
                    <p class="text-muted">Your purchase directly supports local artisans and their families, helping preserve traditional crafts for future generations.</p>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in-up">
                <div class="text-center p-4">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-shipping-fast text-white fa-2x"></i>
                    </div>
                    <h4>Global Shipping</h4>
                    <p class="text-muted">We ship worldwide with secure packaging to ensure your handcrafted treasures arrive safely at your doorstep.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">How It Works</h2>
            <p class="lead text-muted">Simple steps to bring authentic African crafts to your home</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="text-center">
                    <div class="position-relative mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <span class="text-white fw-bold fs-4">1</span>
                        </div>
                    </div>
                    <h5>Browse & Discover</h5>
                    <p class="text-muted">Explore our curated collection of authentic Tanzanian crafts and discover unique pieces that speak to you.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="text-center">
                    <div class="position-relative mb-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <span class="text-white fw-bold fs-4">2</span>
                        </div>
                    </div>
                    <h5>Meet the Artisan</h5>
                    <p class="text-muted">Learn about the talented artisan behind each piece and the traditional techniques used in crafting your item.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="text-center">
                    <div class="position-relative mb-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <span class="text-white fw-bold fs-4">3</span>
                        </div>
                    </div>
                    <h5>Secure Purchase</h5>
                    <p class="text-muted">Complete your purchase with our secure payment system and track your order from creation to delivery.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="text-center">
                    <div class="position-relative mb-4">
                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <span class="text-white fw-bold fs-4">4</span>
                        </div>
                    </div>
                    <h5>Enjoy & Share</h5>
                    <p class="text-muted">Receive your authentic craft and share the story of Tanzanian artisanship with friends and family.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">What Our Customers Say</h2>
            <p class="lead text-muted">Real stories from craft lovers around the world</p>
        </div>
        
        <div class="row g-4">
            @php
            $testimonials = [
                [
                    'name' => 'Sarah Johnson',
                    'location' => 'London, UK',
                    'rating' => 5,
                    'text' => 'The Makonde sculpture I purchased from Maximillian is absolutely stunning. You can feel the craftsmanship and tradition in every detail. Highly recommend!',
                    'product' => 'Makonde Ebony Sculpture',
                    'image' => 'https://images.unsplash.com/photo-1494790108755-2616b612b218?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80'
                ],
                [
                    'name' => 'Michael Chen',
                    'location' => 'Toronto, Canada',
                    'rating' => 5,
                    'text' => 'Amazing quality kitenge fabric from Fadhila! The colors are vibrant and the quality is incredible. Great customer service too.',
                    'product' => 'Handwoven Kitenge Fabric',
                    'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80'
                ],
                [
                    'name' => 'Emma Martinez',
                    'location' => 'Barcelona, Spain',
                    'rating' => 5,
                    'text' => 'The leather sandals from Ambrose are exactly as described - authentic and beautiful. Love knowing my purchase supports local artisans directly.',
                    'product' => 'Handcrafted Leather Sandals',
                    'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80'
                ]
            ];
            @endphp

            @foreach($testimonials as $testimonial)
            <div class="col-lg-4 fade-in-up">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ $testimonial['image'] }}" 
                                 alt="Profile photo of {{ $testimonial['name'] }}"
                                 class="rounded-circle me-3" 
                                 style="width: 50px; height: 50px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0">{{ $testimonial['name'] }}</h6>
                                <small class="text-muted">{{ $testimonial['location'] }}</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-warning{{ $i <= $testimonial['rating'] ? '' : '-o' }}"></i>
                            @endfor
                        </div>
                        <p class="mb-3">"{{ $testimonial['text'] }}"</p>
                        <small class="text-muted">Purchased: {{ $testimonial['product'] }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in-up">
                <h3 class="fw-bold mb-3">Stay Updated with CraftyCorner</h3>
                <p class="mb-4">Get exclusive access to new arrivals, artisan stories, and special offers. Join our community of craft lovers!</p>
            </div>
            <div class="col-lg-6 fade-in-up">
                <form class="newsletter-form" onsubmit="event.preventDefault(); CraftyCorner.subscribeNewsletter();">
                    <div class="input-group">
                        <input type="email" 
                               class="form-control newsletter-email" 
                               placeholder="Enter your email address"
                               required>
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-paper-plane me-2"></i>Subscribe
                        </button>
                    </div>
                    <small class="text-light mt-2 d-block">We respect your privacy. Unsubscribe at any time.</small>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection