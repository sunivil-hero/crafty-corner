@extends('layouts.app')

@section('title', 'Seller Dashboard - CraftyCorner')
@section('page_title', 'Seller Dashboard')

@section('content')
<div class="seller-dashboard-container">
    <!-- Page Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="dashboard-title">Welcome back, {{ auth()->user()->first_name }}!</h1>
            <p class="dashboard-subtitle">Manage your artisan business from your personalized workspace</p>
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

    <!-- Notification Panel (FR9) -->
    @if($unreadNotifications->isNotEmpty())
        @foreach($unreadNotifications as $notification)
            @if($notification->type === 'account' && str_contains($notification->message, 'imethibitishwa'))
            <div class="approval-notification-panel">
                <div class="approval-content">
                    <div class="approval-icon">🎉</div>
                    <div class="approval-text">
                        <h3>{{ $notification->title }}</h3>
                        <p>{{ $notification->message }}</p>
                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="approval-actions">
                        <a href="{{ $notification->action_url }}" class="approval-action-btn">Anza Kupandisha Bidhaa</a>
                        <button onclick="markNotificationAsRead({{ $notification->id }})" class="dismiss-btn">✕</button>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    @endif

    @if($newOrdersCount > 0)
    <div class="notification-panel">
        <div class="notification-content">
            <div class="notification-icon">🔔</div>
            <div class="notification-text">
                <strong>You have {{ $newOrdersCount }} new order{{ $newOrdersCount > 1 ? 's' : '' }}!</strong>
                <p>Check your orders to process new customer requests.</p>
            </div>
            <a href="{{ route('seller.orders') }}" class="notification-action">View Orders</a>
        </div>
    </div>
    @endif

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="alert alert-success">
        <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <polyline points="20,6 9,17 4,12"></polyline>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="15" y1="9" x2="9" y2="15"></line>
            <line x1="9" y1="9" x2="15" y2="15"></line>
        </svg>
        {{ session('error') }}
    </div>
    @endif

    <!-- Metrics Row - 4 Visual Cards -->
    <div class="metrics-grid">
        <div class="metric-card earnings-card">
            <div class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </div>
            <div class="metric-content">
                <h3 class="metric-title">Total Earnings</h3>
                <p class="metric-value">{{ number_format($totalEarnings, 0) }} <span class="currency">Tsh</span></p>
                <p class="metric-description">After 10% commission</p>
            </div>
        </div>

        <div class="metric-card escrow-card">
            <div class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16,8 20,8 23,11 23,16 16,16 16,8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
            </div>
            <div class="metric-content">
                <h3 class="metric-title">Escrow Balance</h3>
                <p class="metric-value">{{ number_format($escrowBalance, 0) }} <span class="currency">Tsh</span></p>
                <p class="metric-description">Pending admin release</p>
            </div>
        </div>

        <div class="metric-card orders-card">
            <div class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                </svg>
            </div>
            <div class="metric-content">
                <h3 class="metric-title">Active Orders</h3>
                <p class="metric-value">{{ $activeOrdersCount }}</p>
                <p class="metric-description">Pending completion</p>
            </div>
        </div>

        <div class="metric-card products-card">
            <div class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27,6.96 12,12.01 20.73,6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
            </div>
            <div class="metric-content">
                <h3 class="metric-title">Total Products</h3>
                <p class="metric-value">{{ $totalProductsListed }}</p>
                <p class="metric-description">Items listed</p>
            </div>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2 class="section-title">Recent Orders</h2>
            <a href="{{ route('seller.orders') }}" class="section-action">View All Orders</a>
        </div>

        @if($recentOrderItems->count() > 0)
        <!-- Isolated Orders Table (FR31, FR20) -->
        <div class="orders-table-container">
            <div class="table-responsive">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Order Date</th>
                            <th>Buyer Details</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrderItems as $orderItem)
                        <tr class="order-row">
                            <td class="order-id">#{{ $orderItem->order->order_number }}</td>
                            <td class="product-info">
                                <div class="product-name">{{ $orderItem->product->name }}</div>
                                <div class="product-category">{{ $orderItem->product->category->name }}</div>
                            </td>
                            <td class="price">{{ number_format($orderItem->unit_price_tsh, 0) }} <span class="currency">Tsh</span></td>
                            <td class="quantity">{{ $orderItem->quantity }}</td>
                            <td class="order-date">{{ $orderItem->created_at->format('M j, Y') }}</td>
                            <td class="buyer-details">
                                @if($orderItem->order->deliveryAddress)
                                <div class="buyer-name">{{ $orderItem->order->deliveryAddress->full_name }}</div>
                                <div class="buyer-contact">{{ $orderItem->order->deliveryAddress->phone_number }}</div>
                                <div class="buyer-location">{{ $orderItem->order->deliveryAddress->region }}, {{ $orderItem->order->deliveryAddress->district }}</div>
                                @else
                                <span class="no-address">Address pending</span>
                                @endif
                            </td>
                            <td class="status">
                                <span class="status-badge status-{{ str_replace(' ', '_', strtolower($orderItem->order->order_status)) }}">
                                    {{ ucfirst(str_replace('_', ' ', $orderItem->order->order_status)) }}
                                </span>
                            </td>
                            <td class="actions">
                                @if($orderItem->order->order_status !== 'delivered')
                                <form action="{{ route('seller.orders.update-status', $orderItem->id) }}" method="POST" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                        <option value="">Change Status</option>
                                        @if($orderItem->order->order_status === 'processing')
                                            <option value="shipped">Mark as Shipped</option>
                                        @elseif($orderItem->order->order_status === 'shipped')
                                            <option value="delivered">Mark as Delivered</option>
                                        @endif
                                    </select>
                                </form>
                                @else
                                <span class="completed-badge">✓ Completed</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No recent orders</h3>
            <p>When customers place orders for your products, they'll appear here.</p>
            <a href="{{ route('seller.products.create') }}" class="btn-outline">Create Your First Product</a>
        </div>
        @endif
    </div>

    <!-- Quick Actions Section -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2 class="section-title">Quick Actions</h2>
        </div>
        
        <div class="quick-actions-grid">
            <a href="{{ route('seller.products.create') }}" class="quick-action-card">
                <div class="action-icon">➕</div>
                <h3>Add Product</h3>
                <p>List a new handcrafted item</p>
            </a>
            
            <a href="{{ route('seller.products.index') }}" class="quick-action-card">
                <div class="action-icon">📦</div>
                <h3>Manage Products</h3>
                <p>View and edit your listings</p>
            </a>
            
            <a href="{{ route('seller.orders') }}" class="quick-action-card">
                <div class="action-icon">📋</div>
                <h3>View Orders</h3>
                <p>Process customer orders</p>
            </a>
            
            <a href="{{ route('seller.profile') }}" class="quick-action-card">
                <div class="action-icon">⚙️</div>
                <h3>Shop Settings</h3>
                <p>Update business information</p>
            </a>
        </div>
    </div>
</div>

<style>
/* Seller Dashboard Styles */
.seller-dashboard-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px;
    background: #FAF0E6;
    min-height: 100vh;
}

/* Approval Notification Panel - Beautiful Success Banner (FR9) */
.approval-notification-panel {
    background: linear-gradient(135deg, #2E8B57, #228B22);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    color: white;
    box-shadow: 0 8px 32px rgba(46, 139, 87, 0.25);
    border: 3px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.approval-notification-panel::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #DAA520, #FFD700, #DAA520);
}

.approval-content {
    display: flex;
    align-items: center;
    gap: 20px;
}

.approval-icon {
    font-size: 36px;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

.approval-text {
    flex: 1;
}

.approval-text h3 {
    margin: 0 0 8px 0;
    font-size: 22px;
    font-weight: 700;
    color: white;
}

.approval-text p {
    margin: 0 0 8px 0;
    font-size: 16px;
    line-height: 1.5;
    opacity: 0.95;
}

.approval-text small {
    font-size: 14px;
    opacity: 0.8;
}

.approval-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.approval-action-btn {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    border: 2px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.approval-action-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-1px);
    color: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.dismiss-btn {
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    border: none;
    font-size: 18px;
    cursor: pointer;
    padding: 8px;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.dismiss-btn:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 32px;
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
}

.dashboard-title {
    font-size: 32px;
    font-weight: 700;
    color: #8B4513;
    margin: 0;
    font-family: 'Merriweather', serif;
}

.dashboard-subtitle {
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

/* Notification Panel (FR9) */
.notification-panel {
    background: linear-gradient(135deg, #DAA520, #B8860B);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
    color: white;
    box-shadow: 0 4px 12px rgba(218, 165, 32, 0.2);
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 16px;
}

.notification-icon {
    font-size: 24px;
}

.notification-text h3 {
    margin: 0 0 4px 0;
    font-size: 18px;
}

.notification-text p {
    margin: 0;
    opacity: 0.9;
}

.notification-action {
    color: white;
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    margin-left: auto;
    transition: background-color 0.2s ease;
}

.notification-action:hover {
    background: rgba(255, 255, 255, 0.3);
    color: white;
}

/* Alert Messages */
.alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-icon {
    width: 20px;
    height: 20px;
    stroke-width: 2;
}

/* Metrics Grid - 4 Visual Cards */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.metric-card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.25s ease;
}

.metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(139, 69, 19, 0.12);
}

.metric-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.earnings-card .metric-icon {
    background: linear-gradient(135deg, #2E8B57, #228B22);
    color: white;
}

.escrow-card .metric-icon {
    background: linear-gradient(135deg, #4682B4, #4169E1);
    color: white;
}

.orders-card .metric-icon {
    background: linear-gradient(135deg, #FF8C00, #FF6347);
    color: white;
}

.products-card .metric-icon {
    background: linear-gradient(135deg, #8B4513, #A0522D);
    color: white;
}

.metric-icon svg {
    width: 24px;
    height: 24px;
    stroke-width: 2;
}

.metric-content {
    flex: 1;
}

.metric-title {
    font-size: 14px;
    font-weight: 500;
    color: #654321;
    margin: 0 0 4px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.metric-value {
    font-size: 24px;
    font-weight: 700;
    color: #8B4513;
    margin: 0 0 4px 0;
    font-family: 'Merriweather', serif;
}

.currency {
    font-size: 16px;
    font-weight: 500;
    opacity: 0.8;
}

.metric-description {
    font-size: 12px;
    color: #A0522D;
    margin: 0;
    opacity: 0.8;
}

/* Dashboard Sections */
.dashboard-section {
    background: white;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #8B4513;
    margin: 0;
}

.section-action {
    color: #E2725B;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    padding: 8px 16px;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.section-action:hover {
    background: rgba(226, 114, 91, 0.1);
    color: #d86451;
}

/* Orders Table */
.orders-table-container {
    overflow-x: auto;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.orders-table th {
    background: #F5F5DC;
    color: #654321;
    font-weight: 600;
    padding: 12px;
    text-align: left;
    border-bottom: 2px solid #E5E5DC;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.orders-table td {
    padding: 16px 12px;
    border-bottom: 1px solid #F0F0F0;
    vertical-align: top;
}

.order-row:hover {
    background: rgba(139, 69, 19, 0.02);
}

.order-id {
    font-weight: 600;
    color: #8B4513;
}

.product-name {
    font-weight: 500;
    color: #36454F;
}

.product-category {
    font-size: 12px;
    color: #A0522D;
    opacity: 0.8;
}

.price {
    font-weight: 600;
    color: #2E8B57;
}

.buyer-name {
    font-weight: 500;
    color: #36454F;
}

.buyer-contact, .buyer-location {
    font-size: 12px;
    color: #654321;
    opacity: 0.8;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-processing {
    background: #fff3cd;
    color: #856404;
}

.status-shipped {
    background: #cce5ff;
    color: #004085;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
}

.status-select {
    padding: 6px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 12px;
    background: white;
}

.completed-badge {
    color: #155724;
    font-weight: 500;
    font-size: 12px;
}

.no-address {
    color: #A0522D;
    font-style: italic;
    font-size: 12px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 48px 24px;
    color: #654321;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
}

.empty-state h3 {
    font-size: 20px;
    margin: 0 0 8px 0;
    color: #8B4513;
}

.empty-state p {
    margin: 0 0 24px 0;
    opacity: 0.8;
}

.btn-outline {
    display: inline-block;
    padding: 10px 20px;
    border: 2px solid #E2725B;
    color: #E2725B;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-outline:hover {
    background: #E2725B;
    color: white;
}

/* Quick Actions Grid */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.quick-action-card {
    background: #F5F5DC;
    padding: 20px;
    border-radius: 10px;
    text-decoration: none;
    color: #654321;
    transition: all 0.25s ease;
    text-align: center;
}

.quick-action-card:hover {
    background: #E2725B;
    color: white;
    transform: translateY(-2px);
}

.action-icon {
    font-size: 32px;
    margin-bottom: 12px;
}

.quick-action-card h3 {
    font-size: 16px;
    margin: 0 0 8px 0;
    font-weight: 600;
}

.quick-action-card p {
    font-size: 14px;
    margin: 0;
    opacity: 0.8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .seller-dashboard-container {
        padding: 16px;
    }
    
    .dashboard-header {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .metrics-grid {
        grid-template-columns: 1fr;
    }
    
    .orders-table-container {
        margin: -12px;
        padding: 12px;
    }
    
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
// Mark notification as read via AJAX
function markNotificationAsRead(notificationId) {
    fetch(`/seller/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the notification panel
            document.querySelector('.approval-notification-panel').style.display = 'none';
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>
@endsection