<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderProcessingController;
use App\Http\Controllers\OrderConfirmationController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\Buyer\BuyerController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Homepage
Route::get('/', [MarketplaceController::class, 'index'])->name('home');

// Public Pages
Route::get('/about', function () {
    return view('frontend.about');
});

Route::get('/products', [MarketplaceController::class, 'products'])->name('products');

Route::get('/product-details/{id}', [MarketplaceController::class, 'productDetails'])->name('product.details');

Route::get('/contact', function () {
    return view('frontend.contact');
});

// Artisan Routes
Route::get('/artisan/{slug}', [\App\Http\Controllers\ArtisanController::class, 'show'])->name('artisan.profile');
Route::get('/artisans', [\App\Http\Controllers\ArtisanController::class, 'index'])->name('artisans');

// Enhanced Registration Routes
Route::middleware('guest')->group(function () {
    Route::get('register/buyer', [RegisteredUserController::class, 'createBuyer'])->name('register.buyer');
    Route::get('register/seller', [RegisteredUserController::class, 'createSeller'])->name('register.seller');
});

// Protected Dashboard Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard Controller Routes
        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/sellers/{id}/toggle-approval', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'toggleSellerApproval'])->name('sellers.toggle-approval');
        Route::post('/escrow/{orderItemId}/release', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'releaseSellerEscrow'])->name('escrow.release');
        Route::post('/users/{userId}/toggle-status', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'toggleUserStatus'])->name('users.toggle-status');
        Route::get('/reports/commission', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'downloadCommissionReport'])->name('reports.commission');
        Route::get('/analytics', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getAnalytics'])->name('analytics');
        
        // Featured Artisan Management
        Route::resource('artisans', \App\Http\Controllers\Admin\FeaturedArtisanController::class);
        
        // Legacy Admin Controller Routes (keeping for compatibility)
        Route::get('/pending-sellers', [AdminController::class, 'pendingSellers'])->name('pending-sellers');
        Route::post('/sellers/{user}/approve', [AdminController::class, 'approveSeller'])->name('approve-seller');
        Route::post('/sellers/{user}/reject', [AdminController::class, 'rejectSeller'])->name('reject-seller');
        Route::post('/sellers/{user}/suspend', [AdminController::class, 'suspendSeller'])->name('suspend-seller');
        Route::post('/sellers/{user}/reactivate', [AdminController::class, 'reactivateSeller'])->name('reactivate-seller');
        
        // Payment Confirmation Routes (Admin only)
        Route::get('/payments/{paymentId}/confirmation', [App\Http\Controllers\PaymentController::class, 'paymentConfirmation'])->name('payments.confirmation');
        Route::post('/payments/{paymentId}/confirm', [App\Http\Controllers\PaymentController::class, 'confirmPayment'])->name('payments.confirm');
    });

    // Seller Routes
    Route::middleware('seller')->prefix('seller')->name('seller.')->group(function () {
        Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
        Route::put('/profile', [SellerController::class, 'updateProfile'])->name('profile.update');
        
        // Seller Dashboard Controller
        Route::get('/dashboard', [\App\Http\Controllers\Seller\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [\App\Http\Controllers\Seller\DashboardController::class, 'orders'])->name('orders');
        Route::patch('/orders/{orderItem}/update-status', [\App\Http\Controllers\Seller\DashboardController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\Seller\DashboardController::class, 'markNotificationAsRead'])->name('notifications.mark-read');
        
        // Product Management
        Route::resource('products', \App\Http\Controllers\Seller\ProductController::class);
    });

    // Buyer Routes
    Route::middleware('buyer')->prefix('buyer')->name('buyer.')->group(function () {
        Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [BuyerController::class, 'profile'])->name('profile');
        Route::put('/profile', [BuyerController::class, 'updateProfile'])->name('profile.update');
        Route::get('/orders', [BuyerController::class, 'orders'])->name('orders');
        
        // Delivery Confirmation Routes (Phase 9)
        Route::post('/orders/items/{orderItemId}/confirm-delivery', [OrderConfirmationController::class, 'confirmDelivery'])->name('orders.confirm-delivery');
        Route::get('/orders/items/{orderItemId}/confirmation-data', [OrderConfirmationController::class, 'getDeliveryConfirmationData'])->name('orders.confirmation-data');
        Route::get('/delivery-history', [OrderConfirmationController::class, 'getDeliveryHistory'])->name('delivery-history');
    });
});

// Seller Pending Route (accessible by pending sellers)
Route::middleware('auth')->group(function () {
    Route::get('/seller/pending', [SellerController::class, 'pending'])->name('seller.pending');
});

// Legacy placeholder routes for become-seller
Route::get('/become-seller', function () {
    return redirect()->route('register.seller');
});

// Cart Routes
Route::get('/cart', function () {
    return view('frontend.cart');
})->name('cart');

// Wishlist Routes
Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');

// Wishlist API Routes (for authenticated users)
Route::middleware('auth')->prefix('wishlist')->group(function () {
    Route::post('/add', [App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/remove', [App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/toggle', [App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/count', [App\Http\Controllers\WishlistController::class, 'getCount'])->name('wishlist.count');
});

// Comments and Reviews Routes (for authenticated users)
Route::middleware('auth')->group(function () {
    // Comments
    Route::post('/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/{product}', [App\Http\Controllers\CommentController::class, 'getComments'])->name('comments.get');
    
    // Reviews
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{product}', [App\Http\Controllers\ReviewController::class, 'getReviews'])->name('reviews.get');
    Route::get('/reviews/{product}/can-review', [App\Http\Controllers\ReviewController::class, 'canReview'])->name('reviews.can-review');
});

// Checkout Routes (Authenticated users only)
Route::middleware('auth')->group(function () {
    Route::get('/checkout/summary', [OrderProcessingController::class, 'showCheckoutSummary'])->name('checkout.summary');
    
    // New streamlined checkout process
    Route::post('/checkout/process-summary', [OrderProcessingController::class, 'processCheckoutSummary'])->name('checkout.process-summary');
    
    // Payment method selection
    Route::get('/payment/methods', [\App\Http\Controllers\PaymentMethodController::class, 'showPaymentMethods'])->name('payment.methods');
    Route::post('/payment/details', [\App\Http\Controllers\PaymentMethodController::class, 'showPaymentDetails'])->name('payment.details');
    Route::post('/payment/process', [\App\Http\Controllers\PaymentMethodController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/success/{orderId}', [\App\Http\Controllers\PaymentMethodController::class, 'paymentSuccess'])->name('payment.success');
    
    // Legacy routes (keeping for compatibility)
    Route::post('/checkout/process', [OrderProcessingController::class, 'processCheckout'])->name('checkout.process');
    Route::post('/checkout/demo', [\App\Http\Controllers\DemoCheckoutController::class, 'processCheckoutDemo'])->name('checkout.demo');
    
    // Legacy Payment Routes
    Route::get('/payment/{masterOrderId}', [App\Http\Controllers\PaymentController::class, 'showPaymentPage'])->name('payments.legacy.show');
    Route::get('/payment/success/{paymentId}', [App\Http\Controllers\PaymentController::class, 'paymentSuccess'])->name('payments.legacy.success');
    
    Route::get('/checkout/summary-data', [OrderProcessingController::class, 'getCheckoutSummary'])->name('checkout.summary-data');
    
    // Seller Financial Routes
    Route::middleware('seller')->group(function () {
        Route::get('/seller/financial-summary', [OrderProcessingController::class, 'getSellerFinancialSummary'])->name('seller.financial-summary');
        Route::get('/seller/escrow-entries', [OrderProcessingController::class, 'getSellerEscrowEntries'])->name('seller.escrow-entries');
    });
    
    // Admin Financial Routes
    Route::middleware('admin')->group(function () {
        Route::post('/admin/escrow/{orderItemId}/release', [OrderProcessingController::class, 'releaseEscrowFunds'])->name('admin.escrow.release');
    });
});

// API Routes for product data (used by frontend JavaScript)
Route::get('/api/products/{id}', [MarketplaceController::class, 'getProductData'])->name('api.product');

// CSRF token refresh route 
Route::get('/csrf-token', function() {
    return response()->json(['token' => csrf_token()]);
});

require __DIR__.'/auth.php';
