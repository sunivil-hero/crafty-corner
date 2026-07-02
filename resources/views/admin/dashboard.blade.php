@extends('layouts.app')

@section('title', 'Admin Dashboard - CraftyCorner')
@section('page_title', 'Admin Control Center')

@section('content')
<div class="admin-dashboard-workspace">
    <!-- Dashboard Header -->
    <div class="admin-header">
        <div class="header-content">
            <h1 class="admin-title">Welcome back, {{ auth()->user()->first_name }}!</h1>
            <p class="admin-subtitle">CraftyCorner Platform Administration & Financial Management</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.reports.commission') }}" class="btn-download-report">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7,10 12,15 17,10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Download Report
            </a>
        </div>
    </div>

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

    <!-- Summary Widgets Row (FR13, NFR8) -->
    <div class="summary-widgets-grid">
        <div class="widget-card commissions-widget">
            <div class="widget-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
            </div>
            <div class="widget-content">
                <h3 class="widget-title">Total Commissions</h3>
                <p class="widget-value">{{ number_format($totalCommissions, 0) }} <span class="currency">Tsh</span></p>
                <p class="widget-description">Platform revenue collected</p>
                <div class="widget-trend positive">
                    <svg class="trend-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="23,6 13.5,15.5 8.5,10.5 1,18"></polyline>
                        <polyline points="17,6 23,6 23,12"></polyline>
                    </svg>
                    +{{ number_format(($totalCommissions * 0.15), 0) }} Tsh this month
                </div>
            </div>
        </div>

        <div class="widget-card escrow-widget">
            <div class="widget-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
            </div>
            <div class="widget-content">
                <h3 class="widget-title">Escrow Balance</h3>
                <p class="widget-value">{{ number_format($activeEscrowBalance, 0) }} <span class="currency">Tsh</span></p>
                <p class="widget-description">Funds held for release</p>
                <div class="widget-trend neutral">
                    <svg class="trend-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    {{ count($escrowReleaseOrders) }} orders ready for release
                </div>
            </div>
        </div>

        <div class="widget-card approvals-widget">
            <div class="widget-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
            </div>
            <div class="widget-content">
                <h3 class="widget-title">Pending Approvals</h3>
                <p class="widget-value">{{ $pendingApprovals }}</p>
                <p class="widget-description">Sellers awaiting verification</p>
                @if($pendingApprovals > 0)
                <div class="widget-trend urgent">
                    <svg class="trend-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    Requires immediate attention
                </div>
                @else
                <div class="widget-trend positive">
                    <svg class="trend-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="20,6 9,17 4,12"></polyline>
                    </svg>
                    All approvals up to date
                </div>
                @endif
            </div>
        </div>

        <div class="widget-card orders-widget">
            <div class="widget-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                </svg>
            </div>
            <div class="widget-content">
                <h3 class="widget-title">Active Orders</h3>
                <p class="widget-value">{{ $activeOrders }}</p>
                <p class="widget-description">Orders in progress</p>
                <div class="widget-trend neutral">
                    <svg class="trend-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="22,12 18,12 15,21 9,3 6,12 2,12"></polyline>
                    </svg>
                    {{ $ordersThisMonth }} orders this month
                </div>
            </div>
        </div>
    </div>
    <!-- Artisans Validation Box (FR3) -->
    @if($pendingSellers->count() > 0)
    <div class="admin-section">
        <div class="section-header">
            <h2 class="section-title">
                <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                Artisan Profile Validation
            </h2>
            <p class="section-description">Review and approve new craft makers joining the platform</p>
        </div>

        <div class="validation-table-container">
            <div class="table-responsive">
                <table class="validation-table">
                    <thead>
                        <tr>
                            <th>Artisan Details</th>
                            <th>Shop Information</th>
                            <th>Registration Date</th>
                            <th>Contact Info</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingSellers as $seller)
                        <tr class="seller-row">
                            <td class="artisan-details">
                                <div class="artisan-info">
                                    <div class="artisan-avatar">
                                        {{ substr($seller->first_name, 0, 1) }}{{ substr($seller->last_name, 0, 1) }}
                                    </div>
                                    <div class="artisan-name-info">
                                        <h4 class="artisan-name">{{ $seller->full_name }}</h4>
                                        <p class="artisan-email">{{ $seller->email }}</p>
                                        <span class="status-pending">Pending Approval</span>
                                    </div>
                                </div>
                            </td>
                            <td class="shop-info">
                                @if($seller->sellerProfile)
                                <div class="shop-details">
                                    <h5 class="shop-name">{{ $seller->sellerProfile->shop_name }}</h5>
                                    <p class="shop-description">{{ Str::limit($seller->sellerProfile->business_description, 80) }}</p>
                                </div>
                                @else
                                <span class="no-profile">No profile created</span>
                                @endif
                            </td>
                            <td class="registration-date">
                                <div class="date-info">
                                    <span class="date">{{ $seller->created_at->format('M j, Y') }}</span>
                                    <span class="time">{{ $seller->created_at->format('g:i A') }}</span>
                                    <span class="days-ago">{{ $seller->created_at->diffForHumans() }}</span>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div class="contact-details">
                                    <div class="contact-item">
                                        <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                        <span>{{ $seller->phone_number }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="actions">
                                <div class="action-buttons">
                                    <form action="{{ route('admin.sellers.toggle-approval', $seller->id) }}" method="POST" class="action-form">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="action-btn approve-btn" title="Approve Seller">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <polyline points="20,6 9,17 4,12"></polyline>
                                            </svg>
                                            Approve
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.sellers.toggle-approval', $seller->id) }}" method="POST" class="action-form">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="action-btn reject-btn" title="Reject Seller" onclick="return confirm('Are you sure you want to reject this seller application?')">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
    <!-- Master Orders & Escrow Board (FR15, FR21) -->
    @if($escrowReleaseOrders->count() > 0)
    <div class="admin-section">
        <div class="section-header">
            <h2 class="section-title">
                <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
                Escrow Release Management
            </h2>
            <p class="section-description">Orders delivered and ready for payment release (FR10, NFR5)</p>
        </div>

        <div class="escrow-table-container">
            <div class="table-responsive">
                <table class="escrow-table">
                    <thead>
                        <tr>
                            <th>Order Details</th>
                            <th>Product Info</th>
                            <th>Seller</th>
                            <th>Buyer & Delivery</th>
                            <th>Financial Details</th>
                            <th>Release Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($escrowReleaseOrders as $orderItem)
                        @php
                            $totalAmount = $orderItem->price_tsh * $orderItem->quantity;
                            $commission = $totalAmount * 0.10;
                            $sellerAmount = $totalAmount * 0.90;
                        @endphp
                        <tr class="escrow-row">
                            <td class="order-details">
                                <div class="order-info">
                                    <h4 class="order-number">#{{ $orderItem->order->order_number }}</h4>
                                    <div class="order-dates">
                                        <span class="order-date">Ordered: {{ $orderItem->created_at->format('M j, Y') }}</span>
                                        <span class="delivery-date">Delivered: {{ $orderItem->updated_at->format('M j, Y') }}</span>
                                    </div>
                                    <span class="status-delivered">✓ Delivered</span>
                                </div>
                            </td>
                            <td class="product-info">
                                <div class="product-details">
                                    <h5 class="product-name">{{ $orderItem->product->name }}</h5>
                                    <div class="product-meta">
                                        <span class="quantity">Qty: {{ $orderItem->quantity }}</span>
                                        <span class="unit-price">{{ number_format($orderItem->price_tsh, 0) }} Tsh each</span>
                                    </div>
                                </div>
                            </td>
                            <td class="seller-info">
                                <div class="seller-details">
                                    <div class="seller-avatar">
                                        {{ substr($orderItem->seller->first_name, 0, 1) }}{{ substr($orderItem->seller->last_name, 0, 1) }}
                                    </div>
                                    <div class="seller-name-info">
                                        <h5 class="seller-name">{{ $orderItem->seller->full_name }}</h5>
                                        @if($orderItem->seller->sellerProfile)
                                        <span class="shop-name">{{ $orderItem->seller->sellerProfile->shop_name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="buyer-delivery">
                                <div class="buyer-info">
                                    <h5 class="buyer-name">{{ $orderItem->order->buyer->full_name }}</h5>
                                    @if($orderItem->order->deliveryAddress)
                                    <div class="delivery-address">
                                        <div class="address-line">{{ $orderItem->order->deliveryAddress->full_name }}</div>
                                        <div class="address-line">{{ $orderItem->order->deliveryAddress->phone_number }}</div>
                                        <div class="address-location">
                                            <strong>Mkoa:</strong> {{ $orderItem->order->deliveryAddress->region }}<br>
                                            <strong>Wilaya:</strong> {{ $orderItem->order->deliveryAddress->district }}<br>
                                            <strong>Street:</strong> {{ $orderItem->order->deliveryAddress->street_address }}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </td>
                            <td class="financial-details">
                                <div class="financial-breakdown">
                                    <div class="amount-row total">
                                        <span class="label">Total Amount:</span>
                                        <span class="value">{{ number_format($totalAmount, 0) }} <span class="currency">Tsh</span></span>
                                    </div>
                                    <div class="amount-row commission">
                                        <span class="label">Commission (10%):</span>
                                        <span class="value">{{ number_format($commission, 0) }} <span class="currency">Tsh</span></span>
                                    </div>
                                    <div class="amount-row seller-payout">
                                        <span class="label">Seller Payout (90%):</span>
                                        <span class="value">{{ number_format($sellerAmount, 0) }} <span class="currency">Tsh</span></span>
                                    </div>
                                </div>
                            </td>
                            <td class="release-action">
                                <form action="{{ route('admin.escrow.release', $orderItem->id) }}" method="POST" class="release-form">
                                    @csrf
                                    <div class="release-confirmation">
                                        <label class="checkbox-container">
                                            <input type="checkbox" name="confirm_release" value="1" required>
                                            <span class="checkmark"></span>
                                            <span class="checkbox-text">Confirm delivery verification</span>
                                        </label>
                                    </div>
                                    <button type="submit" class="release-payment-btn" onclick="return confirm('Are you sure you want to release {{ number_format($sellerAmount, 0) }} Tsh to {{ $orderItem->seller->full_name }}? This action cannot be undone.')">
                                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"></path>
                                            <polyline points="9,12 11,14 16,9"></polyline>
                                        </svg>
                                        Release Payment
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- System Analytics Overview -->
    <div class="admin-section">
        <div class="section-header">
            <h2 class="section-title">
                <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="22,12 18,12 15,21 9,3 6,12 2,12"></polyline>
                </svg>
                Platform Analytics
            </h2>
            <p class="section-description">System performance and growth metrics</p>
        </div>

        <div class="analytics-grid">
            <div class="analytics-card">
                <h4 class="analytics-title">Total Platform Revenue</h4>
                <p class="analytics-value">{{ number_format($totalRevenue, 0) }} <span class="currency">Tsh</span></p>
                <div class="analytics-chart" id="revenueChart"></div>
            </div>

            <div class="analytics-card">
                <h4 class="analytics-title">User Growth</h4>
                <p class="analytics-value">{{ $totalUsers }} <span class="unit">Total Users</span></p>
                <div class="growth-indicator">
                    @if($newUsersThisMonth > $newUsersLastMonth)
                        <span class="growth positive">↗ +{{ $newUsersThisMonth - $newUsersLastMonth }} this month</span>
                    @else
                        <span class="growth negative">↘ {{ $newUsersThisMonth - $newUsersLastMonth }} this month</span>
                    @endif
                </div>
            </div>

            <div class="analytics-card">
                <h4 class="analytics-title">Active Sellers</h4>
                <p class="analytics-value">{{ $activeSellers }} <span class="unit">of {{ $totalSellers }}</span></p>
                <div class="approval-rate">
                    <span class="rate">{{ $totalSellers > 0 ? round(($activeSellers / $totalSellers) * 100, 1) : 0 }}% Approval Rate</span>
                </div>
            </div>

            <div class="analytics-card">
                <h4 class="analytics-title">Order Volume</h4>
                <p class="analytics-value">{{ $totalOrders }} <span class="unit">Total Orders</span></p>
                <div class="volume-trend">
                    @if($ordersThisMonth > $ordersLastMonth)
                        <span class="trend positive">↗ {{ $ordersThisMonth }} orders this month</span>
                    @else
                        <span class="trend neutral">→ {{ $ordersThisMonth }} orders this month</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<style>
/* Admin Dashboard Workspace Styles with Custom CSS Variables */
:root {
    /* Brand Colors - Warm Gradients */
    --admin-primary: #8B4513;
    --admin-secondary: #A0522D;
    --admin-tertiary: #D2B48C;
    --admin-accent: #E2725B;
    --admin-success: #2E8B57;
    --admin-warning: #DAA520;
    --admin-danger: #DC143C;
    --admin-info: #4682B4;
    
    /* Gradients */
    --gradient-primary: linear-gradient(135deg, #8B4513, #A0522D);
    --gradient-success: linear-gradient(135deg, #2E8B57, #228B22);
    --gradient-warning: linear-gradient(135deg, #DAA520, #B8860B);
    --gradient-danger: linear-gradient(135deg, #DC143C, #B91C3C);
    --gradient-info: linear-gradient(135deg, #4682B4, #4169E1);
    
    /* Neutral Colors */
    --admin-bg: #FAF0E6;
    --admin-surface: #FFFFFF;
    --admin-border: rgba(139, 69, 19, 0.1);
    --admin-text-primary: #36454F;
    --admin-text-secondary: #654321;
    --admin-text-muted: #A0522D;
    
    /* Spacing & Layout */
    --admin-spacing-xs: 0.25rem;
    --admin-spacing-sm: 0.5rem;
    --admin-spacing-md: 1rem;
    --admin-spacing-lg: 1.5rem;
    --admin-spacing-xl: 2rem;
    --admin-spacing-xxl: 3rem;
    
    /* Shadows */
    --admin-shadow-sm: 0 2px 8px rgba(139, 69, 19, 0.08);
    --admin-shadow-md: 0 4px 16px rgba(139, 69, 19, 0.12);
    --admin-shadow-lg: 0 8px 24px rgba(139, 69, 19, 0.16);
    
    /* Transitions */
    --admin-transition: all 0.25s ease;
}

.admin-dashboard-workspace {
    background: var(--admin-bg);
    min-height: 100vh;
    padding: var(--admin-spacing-xl);
}

/* Dashboard Header */
.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: var(--admin-spacing-xl);
    background: var(--admin-surface);
    padding: var(--admin-spacing-xl);
    border-radius: 16px;
    box-shadow: var(--admin-shadow-sm);
}

.admin-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--admin-primary);
    margin: 0 0 var(--admin-spacing-sm) 0;
    font-family: 'Merriweather', serif;
}

.admin-subtitle {
    color: var(--admin-text-secondary);
    font-size: 1rem;
    margin: 0;
    opacity: 0.8;
}

.btn-download-report {
    background: var(--gradient-info);
    color: white;
    padding: var(--admin-spacing-md) var(--admin-spacing-lg);
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-sm);
    transition: var(--admin-transition);
    box-shadow: var(--admin-shadow-sm);
    border: none;
    cursor: pointer;
}

.btn-download-report:hover {
    transform: translateY(-2px);
    box-shadow: var(--admin-shadow-md);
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
    gap: var(--admin-spacing-md);
    padding: var(--admin-spacing-lg) var(--admin-spacing-xl);
    border-radius: 12px;
    margin-bottom: var(--admin-spacing-xl);
    font-weight: 500;
}

.alert-success {
    background: rgba(46, 139, 87, 0.1);
    color: var(--admin-success);
    border: 1px solid rgba(46, 139, 87, 0.2);
}

.alert-error {
    background: rgba(220, 20, 60, 0.1);
    color: var(--admin-danger);
    border: 1px solid rgba(220, 20, 60, 0.2);
}

.alert-icon {
    width: 20px;
    height: 20px;
    stroke-width: 2;
    flex-shrink: 0;
}

/* Summary Widgets Grid */
.summary-widgets-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--admin-spacing-xl);
    margin-bottom: var(--admin-spacing-xxl);
}

.widget-card {
    background: var(--admin-surface);
    padding: var(--admin-spacing-xl);
    border-radius: 16px;
    box-shadow: var(--admin-shadow-sm);
    display: flex;
    align-items: flex-start;
    gap: var(--admin-spacing-lg);
    transition: var(--admin-transition);
    border: 2px solid transparent;
}

.widget-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--admin-shadow-md);
}

.commissions-widget {
    border-color: rgba(46, 139, 87, 0.2);
}

.commissions-widget:hover {
    border-color: var(--admin-success);
}

.escrow-widget {
    border-color: rgba(70, 130, 180, 0.2);
}

.escrow-widget:hover {
    border-color: var(--admin-info);
}

.approvals-widget {
    border-color: rgba(218, 165, 32, 0.2);
}

.approvals-widget:hover {
    border-color: var(--admin-warning);
}

.orders-widget {
    border-color: rgba(139, 69, 19, 0.2);
}

.orders-widget:hover {
    border-color: var(--admin-primary);
}

.widget-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.commissions-widget .widget-icon {
    background: var(--gradient-success);
    color: white;
}

.escrow-widget .widget-icon {
    background: var(--gradient-info);
    color: white;
}

.approvals-widget .widget-icon {
    background: var(--gradient-warning);
    color: white;
}

.orders-widget .widget-icon {
    background: var(--gradient-primary);
    color: white;
}

.widget-icon svg {
    width: 28px;
    height: 28px;
    stroke-width: 2;
}

.widget-content {
    flex: 1;
}

.widget-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--admin-text-secondary);
    margin: 0 0 var(--admin-spacing-sm) 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.widget-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--admin-primary);
    margin: 0 0 var(--admin-spacing-sm) 0;
    font-family: 'Merriweather', serif;
}

.currency {
    font-size: 1rem;
    opacity: 0.8;
    font-weight: 500;
}

.widget-description {
    font-size: 0.875rem;
    color: var(--admin-text-muted);
    margin: 0 0 var(--admin-spacing-md) 0;
}

.widget-trend {
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-xs);
    font-size: 0.75rem;
    font-weight: 500;
    padding: var(--admin-spacing-xs) var(--admin-spacing-sm);
    border-radius: 6px;
    width: fit-content;
}

.widget-trend.positive {
    background: rgba(46, 139, 87, 0.1);
    color: var(--admin-success);
}

.widget-trend.negative {
    background: rgba(220, 20, 60, 0.1);
    color: var(--admin-danger);
}

.widget-trend.neutral {
    background: rgba(70, 130, 180, 0.1);
    color: var(--admin-info);
}

.widget-trend.urgent {
    background: rgba(218, 165, 32, 0.1);
    color: var(--admin-warning);
}

.trend-icon {
    width: 12px;
    height: 12px;
    stroke-width: 2;
}

/* Admin Sections */
.admin-section {
    background: var(--admin-surface);
    border-radius: 16px;
    padding: var(--admin-spacing-xl);
    margin-bottom: var(--admin-spacing-xl);
    box-shadow: var(--admin-shadow-sm);
}

.section-header {
    margin-bottom: var(--admin-spacing-xl);
    border-bottom: 2px solid rgba(139, 69, 19, 0.05);
    padding-bottom: var(--admin-spacing-lg);
}

.section-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--admin-primary);
    margin: 0 0 var(--admin-spacing-sm) 0;
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-md);
}

.section-icon {
    width: 24px;
    height: 24px;
    stroke-width: 2;
    color: var(--admin-accent);
}

.section-description {
    color: var(--admin-text-secondary);
    margin: 0;
    font-size: 0.95rem;
}

/* Validation Table */
.validation-table-container,
.escrow-table-container {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid var(--admin-border);
}

.validation-table,
.escrow-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
}

.validation-table th,
.escrow-table th {
    background: rgba(139, 69, 19, 0.05);
    color: var(--admin-text-secondary);
    font-weight: 600;
    padding: var(--admin-spacing-lg);
    text-align: left;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--admin-border);
}

.validation-table td,
.escrow-table td {
    padding: var(--admin-spacing-lg);
    border-bottom: 1px solid rgba(139, 69, 19, 0.05);
    vertical-align: top;
}

.seller-row:hover,
.escrow-row:hover {
    background: rgba(139, 69, 19, 0.02);
}

.artisan-info {
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-md);
}

.artisan-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--gradient-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.artisan-name {
    font-size: 1rem;
    font-weight: 600;
    color: var(--admin-text-primary);
    margin: 0 0 2px 0;
}

.artisan-email {
    font-size: 0.75rem;
    color: var(--admin-text-muted);
    margin: 0 0 var(--admin-spacing-xs) 0;
}

.status-pending {
    padding: 2px var(--admin-spacing-sm);
    background: rgba(218, 165, 32, 0.1);
    color: var(--admin-warning);
    border-radius: 12px;
    font-size: 0.625rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.shop-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--admin-text-primary);
    margin: 0 0 var(--admin-spacing-xs) 0;
}

.shop-description {
    font-size: 0.75rem;
    color: var(--admin-text-muted);
    margin: 0;
    line-height: 1.4;
}

.no-profile {
    color: var(--admin-text-muted);
    font-style: italic;
    font-size: 0.75rem;
}

.date-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.date {
    font-weight: 500;
    color: var(--admin-text-primary);
    font-size: 0.875rem;
}

.time,
.days-ago {
    font-size: 0.75rem;
    color: var(--admin-text-muted);
}

.contact-item {
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-xs);
    font-size: 0.75rem;
    color: var(--admin-text-secondary);
}

.contact-icon {
    width: 14px;
    height: 14px;
    stroke-width: 2;
}

.action-buttons {
    display: flex;
    gap: var(--admin-spacing-sm);
}

.action-form {
    margin: 0;
}

.action-btn {
    padding: var(--admin-spacing-sm) var(--admin-spacing-md);
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--admin-transition);
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-xs);
}

.approve-btn {
    background: var(--gradient-success);
    color: white;
}

.approve-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--admin-shadow-sm);
}

.reject-btn {
    background: var(--gradient-danger);
    color: white;
}

.reject-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--admin-shadow-sm);
}

.action-btn svg {
    width: 14px;
    height: 14px;
    stroke-width: 2;
}

/* Escrow Table Specific Styles */
.order-info {
    display: flex;
    flex-direction: column;
    gap: var(--admin-spacing-xs);
}

.order-number {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--admin-primary);
    margin: 0;
}

.order-dates {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.order-date,
.delivery-date {
    font-size: 0.75rem;
    color: var(--admin-text-muted);
}

.status-delivered {
    padding: 2px var(--admin-spacing-sm);
    background: rgba(46, 139, 87, 0.1);
    color: var(--admin-success);
    border-radius: 12px;
    font-size: 0.625rem;
    font-weight: 600;
    width: fit-content;
}

.product-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--admin-text-primary);
    margin: 0 0 var(--admin-spacing-xs) 0;
}

.product-meta {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.quantity,
.unit-price {
    font-size: 0.75rem;
    color: var(--admin-text-muted);
}

.seller-details {
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-sm);
}

.seller-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--gradient-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.75rem;
}

.seller-name {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--admin-text-primary);
    margin: 0;
}

.buyer-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--admin-text-primary);
    margin: 0 0 var(--admin-spacing-sm) 0;
}

.delivery-address {
    font-size: 0.75rem;
    color: var(--admin-text-secondary);
    line-height: 1.4;
}

.address-line {
    margin-bottom: 2px;
}

.address-location {
    margin-top: var(--admin-spacing-xs);
    padding: var(--admin-spacing-xs) var(--admin-spacing-sm);
    background: rgba(139, 69, 19, 0.05);
    border-radius: 6px;
}

.financial-breakdown {
    display: flex;
    flex-direction: column;
    gap: var(--admin-spacing-xs);
}

.amount-row {
    display: flex;
    justify-content: space-between;
    padding: var(--admin-spacing-xs) 0;
    font-size: 0.75rem;
}

.amount-row.total {
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--admin-text-primary);
    border-bottom: 1px solid rgba(139, 69, 19, 0.1);
    padding-bottom: var(--admin-spacing-sm);
}

.amount-row.commission .value {
    color: var(--admin-warning);
}

.amount-row.seller-payout .value {
    color: var(--admin-success);
    font-weight: 600;
}

.release-form {
    display: flex;
    flex-direction: column;
    gap: var(--admin-spacing-md);
}

.release-confirmation {
    font-size: 0.75rem;
}

.checkbox-container {
    display: flex;
    align-items: center;
    gap: var(--admin-spacing-sm);
    cursor: pointer;
}

.checkmark {
    width: 16px;
    height: 16px;
    border: 2px solid var(--admin-border);
    border-radius: 4px;
    position: relative;
}

.checkbox-container input[type="checkbox"]:checked + .checkmark {
    background: var(--admin-success);
    border-color: var(--admin-success);
}

.checkbox-container input[type="checkbox"]:checked + .checkmark::after {
    content: "✓";
    position: absolute;
    top: -2px;
    left: 1px;
    color: white;
    font-size: 12px;
    font-weight: bold;
}

.checkbox-container input[type="checkbox"] {
    display: none;
}

.checkbox-text {
    font-size: 0.75rem;
    color: var(--admin-text-secondary);
}

.release-payment-btn {
    background: var(--gradient-success);
    color: white;
    padding: var(--admin-spacing-sm) var(--admin-spacing-md);
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--admin-transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--admin-spacing-xs);
}

.release-payment-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: var(--admin-shadow-sm);
}

.release-payment-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Analytics Grid */
.analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--admin-spacing-lg);
}

.analytics-card {
    background: rgba(139, 69, 19, 0.03);
    padding: var(--admin-spacing-lg);
    border-radius: 12px;
    border: 1px solid var(--admin-border);
}

.analytics-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--admin-text-secondary);
    margin: 0 0 var(--admin-spacing-sm) 0;
}

.analytics-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--admin-primary);
    margin: 0 0 var(--admin-spacing-sm) 0;
    font-family: 'Merriweather', serif;
}

.unit {
    font-size: 0.875rem;
    opacity: 0.8;
}

.growth-indicator,
.approval-rate,
.volume-trend {
    font-size: 0.75rem;
    font-weight: 500;
}

.growth.positive,
.trend.positive {
    color: var(--admin-success);
}

.growth.negative {
    color: var(--admin-danger);
}

.trend.neutral {
    color: var(--admin-info);
}

.rate {
    color: var(--admin-primary);
    font-weight: 600;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .summary-widgets-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .analytics-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .admin-dashboard-workspace {
        padding: var(--admin-spacing-lg);
    }
    
    .admin-header {
        flex-direction: column;
        gap: var(--admin-spacing-lg);
        align-items: stretch;
    }
    
    .summary-widgets-grid,
    .analytics-grid {
        grid-template-columns: 1fr;
    }
    
    .widget-card {
        flex-direction: column;
        text-align: center;
    }
    
    .validation-table-container,
    .escrow-table-container {
        margin: -var(--admin-spacing-lg);
        border-radius: 0;
    }
    
    .action-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .action-btn {
        justify-content: center;
        width: 100%;
    }
}
</style>
@endsection