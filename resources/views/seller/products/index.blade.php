@extends('layouts.app')

@section('title', 'My Products - CraftyCorner')
@section('page_title', 'Product Management')

@section('content')
<div class="products-index-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">My Products</h1>
            <p class="page-subtitle">Manage your handcrafted item listings</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('seller.products.create') }}" class="btn-primary-gradient">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                Add New Product
            </a>
        </div>
    </div>

    <!-- Success Messages -->
    @if(session('success'))
    <div class="alert alert-success">
        <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <polyline points="20,6 9,17 4,12"></polyline>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if($products->count() > 0)
    <!-- Products Grid -->
    <div class="products-grid">
        @foreach($products as $product)
        <div class="product-card">
            <div class="product-image">
                <img src="{{ $product->getImageUrl() }}" alt="{{ $product->name }}">
                @if($product->is_featured)
                    <span class="featured-badge">Featured</span>
                @endif
                <div class="stock-indicator stock-{{ $product->stock_quantity > 10 ? 'good' : ($product->stock_quantity > 0 ? 'low' : 'out') }}">
                    {{ $product->stock_quantity > 0 ? $product->stock_quantity . ' in stock' : 'Out of stock' }}
                </div>
            </div>
            
            <div class="product-content">
                <div class="product-header">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <div class="product-category">{{ $product->category->name }}</div>
                </div>
                
                <div class="product-price">
                    {{ number_format($product->price_tsh, 0) }} <span class="currency">Tsh</span>
                </div>
                
                <div class="product-stats">
                    <div class="stat">
                        <span class="stat-label">Created:</span>
                        <span class="stat-value">{{ $product->created_at->format('M j, Y') }}</span>
                    </div>
                    <div class="stat">
                        <span class="stat-label">Status:</span>
                        <span class="stat-value status-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                    </div>
                </div>
                
                <div class="product-actions">
                    <a href="{{ route('seller.products.show', $product) }}" class="btn-action view-btn" title="View Details">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </a>
                    <a href="{{ route('seller.products.edit', $product) }}" class="btn-action edit-btn" title="Edit Product">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                    </a>
                    <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action delete-btn" title="Delete Product" onclick="return confirm('Are you sure you want to delete this product?')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <polyline points="3,6 5,6 21,6"></polyline>
                                <path d="M19,6v14a2,2,0,0,1-2,2H7a2,2,0,0,1-2-2V6m3,0V4a2,2,0,0,1,2-2h4a2,2,0,0,1,2,2V6"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $products->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">🎨</div>
        <h3>No products yet</h3>
        <p>Start showcasing your handcrafted items to customers across Tanzania.</p>
        <a href="{{ route('seller.products.create') }}" class="btn-primary-gradient">Create Your First Product</a>
    </div>
    @endif
</div>

<style>
/* Products Index Styles */
.products-index-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px;
    background: #FAF0E6;
    min-height: 100vh;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 32px;
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
}

.page-title {
    font-size: 32px;
    font-weight: 700;
    color: #8B4513;
    margin: 0;
    font-family: 'Merriweather', serif;
}

.page-subtitle {
    color: #654321;
    font-size: 16px;
    margin: 8px 0 0 0;
    opacity: 0.8;
}

.btn-primary-gradient {
    background: linear-gradient(135deg, #E2725B, #d86451);
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    box-shadow: 0 2px 8px rgba(226, 114, 91, 0.25);
    border: none;
    cursor: pointer;
    font-family: inherit;
}

.btn-primary-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(226, 114, 91, 0.35);
    color: white;
}

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

/* Alert Messages */
.alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 24px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-icon {
    width: 20px;
    height: 20px;
    stroke-width: 2;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
    transition: all 0.25s ease;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(139, 69, 19, 0.15);
}

.product-image {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: #f8f8f8;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.25s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.no-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F5F5DC;
    color: #A0522D;
}

.no-image svg {
    width: 48px;
    height: 48px;
    stroke-width: 1.5;
}

.featured-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: linear-gradient(135deg, #DAA520, #B8860B);
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stock-indicator {
    position: absolute;
    bottom: 12px;
    right: 12px;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.stock-good {
    background: #d4edda;
    color: #155724;
}

.stock-low {
    background: #fff3cd;
    color: #856404;
}

.stock-out {
    background: #f8d7da;
    color: #721c24;
}

.product-content {
    padding: 20px;
}

.product-header {
    margin-bottom: 12px;
}

.product-name {
    font-size: 18px;
    font-weight: 600;
    color: #36454F;
    margin: 0 0 4px 0;
    line-height: 1.3;
}

.product-category {
    font-size: 12px;
    color: #A0522D;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.product-price {
    font-size: 20px;
    font-weight: 700;
    color: #2E8B57;
    margin-bottom: 16px;
    font-family: 'Merriweather', serif;
}

.currency {
    font-size: 14px;
    opacity: 0.8;
}

.product-stats {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #F0F0F0;
}

.stat {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
}

.stat-label {
    color: #654321;
    opacity: 0.8;
}

.stat-value {
    font-weight: 500;
    color: #36454F;
}

.status-active {
    color: #155724;
}

.status-inactive {
    color: #721c24;
}

.product-actions {
    display: flex;
    gap: 8px;
}

.btn-action {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    background: none;
}

.btn-action svg {
    width: 16px;
    height: 16px;
    stroke-width: 2;
}

.view-btn {
    background: rgba(75, 130, 180, 0.1);
    color: #4682B4;
}

.view-btn:hover {
    background: #4682B4;
    color: white;
}

.edit-btn {
    background: rgba(218, 165, 32, 0.1);
    color: #DAA520;
}

.edit-btn:hover {
    background: #DAA520;
    color: white;
}

.delete-btn {
    background: rgba(220, 20, 60, 0.1);
    color: #DC143C;
}

.delete-btn:hover {
    background: #DC143C;
    color: white;
}

.delete-form {
    margin: 0;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 24px;
    color: #654321;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 24px;
}

.empty-state h3 {
    font-size: 24px;
    margin: 0 0 12px 0;
    color: #8B4513;
}

.empty-state p {
    margin: 0 0 32px 0;
    font-size: 16px;
    opacity: 0.8;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 32px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .products-index-container {
        padding: 16px;
    }
    
    .page-header {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .product-actions {
        justify-content: center;
    }
}
</style>
@endsection