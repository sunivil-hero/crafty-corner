@extends('layouts.app')

@section('title', 'Buyer Dashboard')
@section('page_title', 'My CraftyCorner Account')

@section('content')
<div class="container">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="h3 mb-2">Welcome back, {{ $user->first_name }}!</h1>
                            <p class="mb-0">Discover and purchase authentic Tanzanian handmade crafts</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <p class="mb-1">Member Since</p>
                            <h4 class="mb-0">{{ $user->created_at->format('M Y') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-shopping-cart text-white"></i>
                    </div>
                    <h3 class="text-success">{{ $totalOrders }}</h3>
                    <p class="text-muted mb-0">Total Orders</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-heart text-white"></i>
                    </div>
                    <h3 class="text-warning">{{ $wishlistItems }}</h3>
                    <p class="text-muted mb-0">Wishlist Items</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-shopping-bag text-white"></i>
                    </div>
                    <h3 class="text-info">{{ $cartItems }}</h3>
                    <p class="text-muted mb-0">Cart Items</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-lg-8">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-primary w-100 p-3">
                                <i class="fas fa-search fa-2x mb-2 d-block"></i>
                                <strong>Browse Products</strong><br>
                                <small>Discover new crafts</small>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="#" class="btn btn-outline-success w-100 p-3">
                                <i class="fas fa-shopping-cart fa-2x mb-2 d-block"></i>
                                <strong>View Cart</strong><br>
                                <small>Review selected items</small>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="#" class="btn btn-outline-warning w-100 p-3">
                                <i class="fas fa-heart fa-2x mb-2 d-block"></i>
                                <strong>My Wishlist</strong><br>
                                <small>Saved for later</small>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('buyer.profile') }}" class="btn btn-outline-info w-100 p-3">
                                <i class="fas fa-user fa-2x mb-2 d-block"></i>
                                <strong>My Profile</strong><br>
                                <small>Update account info</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Orders
                    </h5>
                    <a href="#" class="btn btn-sm btn-outline-primary">View All Orders</a>
                </div>
                <div class="card-body">
                    @if($totalOrders > 0)
                        <p class="text-muted">Your recent orders will appear here.</p>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                            <h5>No orders yet</h5>
                            <p class="text-muted mb-3">Start shopping to see your orders here.</p>
                            <a href="{{ url('/products') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Account Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Account Summary
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Full Name:</strong><br>
                            {{ $user->full_name }}
                        </li>
                        <li class="mb-2">
                            <strong>Email:</strong><br>
                            {{ $user->email }}
                        </li>
                        <li class="mb-2">
                            <strong>Phone:</strong><br>
                            {{ $user->phone_number }}
                        </li>
                        <li>
                            <strong>Member Since:</strong><br>
                            {{ $user->created_at->format('M d, Y') }}
                        </li>
                    </ul>
                    <a href="{{ route('buyer.profile') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </a>
                </div>
            </div>

            <!-- Featured Categories -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-tags me-2"></i>Featured Categories
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-palette me-1"></i>Pottery
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-shopping-basket me-1"></i>Baskets
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-gem me-1"></i>Jewelry
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-tshirt me-1"></i>Textiles
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-chair me-1"></i>Furniture
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('/products') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-cubes me-1"></i>Carvings
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Shopping Tips
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Add items to your wishlist to save for later</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Read reviews before making a purchase</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Contact sellers directly for custom orders</small>
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Follow your favorite artisans for updates</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection