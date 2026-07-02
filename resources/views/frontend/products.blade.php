@extends('layouts.app')

@section('title', 'Products')
@section('page_title', 'Authentic Tanzanian Crafts')
@section('meta_description', 'Browse our collection of authentic Tanzanian handmade crafts including basketry, pottery, wood carvings, jewelry, textiles and leather goods from talented local artisans.')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center fade-in-up">
            <h1 class="display-4 fw-bold mb-3">Our Products</h1>
            <p class="lead text-muted">Discover authentic handcrafted treasures from Tanzanian artisans</p>
            
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mt-4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Filters and Products -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 col-md-4 mb-4 fade-in-up">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filters
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Categories -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Categories</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-all" checked>
                                <label class="form-check-label" for="category-all">
                                    All Categories <span class="text-muted">(156)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-basketry">
                                <label class="form-check-label" for="category-basketry">
                                    Basketry & Weaving <span class="text-muted">(28)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-pottery">
                                <label class="form-check-label" for="category-pottery">
                                    Pottery & Ceramics <span class="text-muted">(19)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-woodcraft">
                                <label class="form-check-label" for="category-woodcraft">
                                    Wood Crafts <span class="text-muted">(34)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-jewelry">
                                <label class="form-check-label" for="category-jewelry">
                                    Jewelry & Beadwork <span class="text-muted">(45)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-textiles">
                                <label class="form-check-label" for="category-textiles">
                                    Textiles & Fabrics <span class="text-muted">(22)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="category-leather">
                                <label class="form-check-label" for="category-leather">
                                    Leather Goods <span class="text-muted">(8)</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Price Range (TZS)</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control form-control-sm" placeholder="Min" value="0">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control form-control-sm" placeholder="Max" value="200000">
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Popular ranges:</small><br>
                                <button class="btn btn-outline btn-sm me-1 mb-1">Under 25K</button>
                                <button class="btn btn-outline btn-sm me-1 mb-1">25K - 50K</button>
                                <button class="btn btn-outline btn-sm me-1 mb-1">50K - 100K</button>
                                <button class="btn btn-outline btn-sm me-1 mb-1">100K+</button>
                            </div>
                        </div>

                        <!-- Artisan Region -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Artisan Region</h6>
                            <select class="form-select form-select-sm">
                                <option value="">All Regions</option>
                                <option value="arusha">Arusha</option>
                                <option value="dar-es-salaam">Dar es Salaam</option>
                                <option value="dodoma">Dodoma</option>
                                <option value="mwanza">Mwanza</option>
                                <option value="mtwara">Mtwara</option>
                                <option value="kilimanjaro">Kilimanjaro</option>
                                <option value="zanzibar">Zanzibar</option>
                            </select>
                        </div>

                        <!-- Material -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Materials</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="material-wood">
                                <label class="form-check-label" for="material-wood">Wood</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="material-clay">
                                <label class="form-check-label" for="material-clay">Clay</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="material-sisal">
                                <label class="form-check-label" for="material-sisal">Sisal</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="material-beads">
                                <label class="form-check-label" for="material-beads">Beads</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="material-leather">
                                <label class="form-check-label" for="material-leather">Leather</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="material-cotton">
                                <label class="form-check-label" for="material-cotton">Cotton</label>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Customer Rating</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="rating" id="rating-5">
                                <label class="form-check-label" for="rating-5">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    & up
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="rating" id="rating-4">
                                <label class="form-check-label" for="rating-4">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                    & up
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="rating" id="rating-3">
                                <label class="form-check-label" for="rating-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                    <i class="far fa-star text-muted"></i>
                                    & up
                                </label>
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 mb-2">Apply Filters</button>
                        <button class="btn btn-outline w-100">Clear All</button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Toolbar -->
                <div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
                    <div>
                        <p class="text-muted mb-0">
                            Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() ?? $products->count() }} products
                        </p>
                    </div>
                    <div class="d-flex align-items-center">
                        <select class="form-select form-select-sm me-3" style="width: auto;">
                            <option>Sort by: Featured</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest</option>
                            <option>Most Popular</option>
                            <option>Highest Rated</option>
                        </select>
                        
                        <!-- View Toggle -->
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary btn-sm active" id="grid-view">
                                <i class="fas fa-th"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="list-view">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row g-4" id="products-container">
                    @forelse($products as $product)
                    <div class="col-lg-4 col-md-6 fade-in-up product-item">
                        <div class="card product-card">
                            <div class="position-relative">
                                <img src="{{ $product->getImageUrl() }}" 
                                     class="card-img-top" 
                                     alt="{{ $product->name }} - {{ $product->category->name ?? 'Handcrafted item' }} by {{ $product->seller->full_name }} from {{ $product->seller->sellerProfile->location ?? 'Tanzania' }}"
                                     onerror="this.src='{{ asset('images/default-product.svg') }}'">
                                
                                <!-- Badges -->
                                <div class="position-absolute top-0 start-0 m-2">
                                    @if($product->is_featured)
                                        <span class="badge bg-primary me-1">Featured</span>
                                    @endif
                                    @if($product->sales_count > 20)
                                        <span class="badge bg-success me-1">Bestseller</span>
                                    @endif
                                    @if($product->hasDiscount())
                                        <span class="badge bg-danger">-{{ $product->getDiscountPercentage() }}%</span>
                                    @endif
                                </div>
                                
                                <!-- Wishlist button -->
                                <button class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 wishlist-btn rounded-circle" 
                                        style="width: 35px; height: 35px;" 
                                        title="Add to wishlist">
                                    🤍
                                </button>
                                
                                <!-- Quick view button -->
                                <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 opacity-0 quick-actions">
                                    <a href="{{ route('product.details', $product->id) }}" class="btn btn-secondary btn-sm quick-view-btn" 
                                            title="Quick View">
                                        <i class="fas fa-eye me-1"></i>Quick View
                                    </a>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-light text-dark">{{ $product->category->name ?? 'Crafts' }}</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $product->seller->sellerProfile->location ?? 'Tanzania' }}
                                    </small>
                                </div>
                                
                                <h5 class="card-title">
                                    <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none">
                                        {{ $product->name }}
                                    </a>
                                </h5>
                                
                                <p class="text-muted small mb-2">by {{ $product->seller->full_name }}</p>
                                
                                <div class="product-rating mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $product->average_rating ? '' : '-o' }}"></i>
                                    @endfor
                                    <span class="text-muted small ms-1">({{ $product->reviews_count }})</span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price fw-bold">{{ number_format($product->price_tsh) }} Tsh</span>
                                        @if($product->hasDiscount())
                                            <small class="text-muted text-decoration-line-through ms-1">{{ number_format($product->original_price_tsh) }} Tsh</small>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="{{ route('product.details', $product->id) }}" class="btn btn-primary btn-sm flex-fill">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                    <button class="btn btn-outline-primary btn-sm" title="Add to Cart">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No products found</h4>
                        <p class="text-muted">Try adjusting your search or filter criteria.</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <nav aria-label="Products pagination" class="mt-5 fade-in-up">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">4</a></li>
                        <li class="page-item"><a class="page-link" href="#">5</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.product-card {
    transition: all 0.3s ease;
}

.product-card:hover .quick-actions {
    opacity: 1 !important;
}

.product-card .card-img-top {
    transition: transform 0.3s ease;
}

.product-card:hover .card-img-top {
    transform: scale(1.05);
}

.wishlist-btn.active {
    background-color: var(--terracotta) !important;
    border-color: var(--terracotta) !important;
    color: white !important;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: var(--primary-brown);
}

.form-check-input:checked {
    background-color: var(--primary-brown);
    border-color: var(--primary-brown);
}

.page-link {
    color: var(--primary-brown);
}

.page-item.active .page-link {
    background-color: var(--primary-brown);
    border-color: var(--primary-brown);
}
</style>
@endpush

@push('scripts')
<script>
// View toggle functionality
document.getElementById('grid-view').addEventListener('click', function() {
    this.classList.add('active');
    document.getElementById('list-view').classList.remove('active');
    
    const container = document.getElementById('products-container');
    container.className = 'row g-4';
    
    const items = container.querySelectorAll('.product-item');
    items.forEach(item => {
        item.className = 'col-lg-4 col-md-6 fade-in-up product-item';
    });
});

document.getElementById('list-view').addEventListener('click', function() {
    this.classList.add('active');
    document.getElementById('grid-view').classList.remove('active');
    
    const container = document.getElementById('products-container');
    container.className = 'row g-3';
    
    const items = container.querySelectorAll('.product-item');
    items.forEach(item => {
        item.className = 'col-12 fade-in-up product-item';
    });
});
</script>
@endpush