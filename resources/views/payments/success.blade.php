@extends('layouts.app')

@section('title', 'Payment Successful - Crafty Corner')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            
            <!-- Success Header -->
            <div class="text-center mb-5">
                <div class="success-icon mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <h1 class="fw-bold text-success mb-3">Payment Successful!</h1>
                <p class="lead text-muted">Thank you for your purchase. Your order has been confirmed.</p>
            </div>

            <div class="row g-4">
                <!-- Order Details Column -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>Order Confirmation
                            </h5>
                        </div>
                        <div class="card-body">
                            
                            <!-- Order Information -->
                            <div class="order-info mb-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <h6 class="text-muted mb-1">Order Number</h6>
                                            <p class="fw-bold fs-5 text-primary mb-0">{{ $order->order_number }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <h6 class="text-muted mb-1">Order Date</h6>
                                            <p class="fw-bold mb-0">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <h6 class="text-muted mb-1">Payment Status</h6>
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-check me-1"></i>Paid
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <h6 class="text-muted mb-1">Order Status</h6>
                                            <span class="badge bg-info px-3 py-2">
                                                <i class="fas fa-clock me-1"></i>{{ ucfirst($order->order_status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Details -->
                            @if($order->payment)
                            <div class="payment-details mb-4">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-credit-card me-2"></i>Payment Details
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <small class="text-muted">Payment Method:</small>
                                        <div class="fw-bold">{{ ucwords(str_replace('_', ' ', $order->payment->payment_method)) }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">Reference Number:</small>
                                        <div class="fw-bold">{{ $order->payment->reference_number }}</div>
                                    </div>
                                    @if($order->payment->phone_number)
                                    <div class="col-md-6">
                                        <small class="text-muted">Phone Number:</small>
                                        <div class="fw-bold">+255{{ $order->payment->phone_number }}</div>
                                    </div>
                                    @endif
                                    <div class="col-md-6">
                                        <small class="text-muted">Amount Paid:</small>
                                        <div class="fw-bold text-success">{{ number_format($order->payment->amount_tsh) }} Tsh</div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Order Items -->
                            <div class="order-items mb-4">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-box me-2"></i>Order Items
                                </h6>
                                
                                @foreach($order->orderItems as $item)
                                <div class="item-row p-3 border rounded mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            @if($item->product && $item->product->getImageUrl())
                                            <img src="{{ $item->product->getImageUrl() }}" 
                                                 alt="{{ $item->product_name }}"
                                                 class="img-fluid rounded"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="col-md-5">
                                            <h6 class="mb-1">{{ $item->product_name }}</h6>
                                            <small class="text-muted">{{ $item->product_description }}</small>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <small class="text-muted">Quantity</small>
                                            <div class="fw-bold">{{ $item->quantity }}</div>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <small class="text-muted">Unit Price</small>
                                            <div class="fw-bold">{{ number_format($item->unit_price_tsh) }} Tsh</div>
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <small class="text-muted">Subtotal</small>
                                            <div class="fw-bold text-success">{{ number_format($item->subtotal_tsh) }} Tsh</div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Next Steps -->
                            <div class="next-steps">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle me-2"></i>What's Next?
                                </h6>
                                <div class="alert alert-info border-0">
                                    <ul class="mb-0">
                                        <li><strong>Order Confirmation:</strong> You'll receive an email confirmation shortly</li>
                                        <li><strong>Processing:</strong> Your order is being prepared by our artisan sellers</li>
                                        <li><strong>Shipping:</strong> We'll notify you when your items are shipped</li>
                                        <li><strong>Delivery:</strong> Estimated delivery in 3-7 business days</li>
                                        <li><strong>Support:</strong> Contact us if you have any questions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Cost Breakdown -->
                            <div class="cost-breakdown mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>{{ number_format($order->subtotal_tsh) }} Tsh</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Platform Commission:</span>
                                    <span class="text-info">{{ number_format($order->commission_tsh) }} Tsh</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Delivery Fee:</span>
                                    <span class="{{ $order->delivery_fee_tsh == 0 ? 'text-success' : '' }}">
                                        {{ $order->delivery_fee_tsh == 0 ? 'FREE' : number_format($order->delivery_fee_tsh) . ' Tsh' }}
                                    </span>
                                </div>
                                
                                <hr class="border-primary">
                                
                                <div class="d-flex justify-content-between align-items-center p-3 bg-gradient-primary text-white rounded">
                                    <span class="fs-5 fw-bold">Total Paid:</span>
                                    <span class="fs-4 fw-bold">{{ number_format($order->total_tsh) }} Tsh</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 mb-4">
                                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                                </a>
                                <a href="{{ route('buyer.orders') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-list me-2"></i>View All Orders
                                </a>
                            </div>

                            <!-- Contact Support -->
                            <div class="support-info">
                                <h6 class="text-muted mb-2">Need Help?</h6>
                                <div class="p-3 bg-light rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-phone text-primary me-2"></i>
                                        <span class="fw-bold">+255 123 456 789</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-envelope text-primary me-2"></i>
                                        <span class="fw-bold">support@craftycorner.co.tz</span>
                                    </div>
                                    <small class="text-muted">Available 24/7 for your support</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

    .bg-gradient-primary {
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

    .success-icon {
        animation: bounceIn 1s ease-out;
    }

    @keyframes bounceIn {
        0% {
            transform: scale(0.3);
            opacity: 0;
        }
        50% {
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .info-card {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        height: 100%;
    }

    .item-row {
        background: #fafafa;
        transition: all 0.2s ease;
    }

    .item-row:hover {
        background: #f0f0f0;
        transform: translateY(-1px);
    }

    .cost-breakdown {
        font-size: 0.95rem;
    }

    .support-info .bg-light {
        background: linear-gradient(135deg, #f8f9fa 0%, var(--cream) 100%) !important;
    }

    /* Print styles */
    @media print {
        .btn, .sticky-top {
            display: none !important;
        }
        
        .container {
            max-width: 100% !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add print functionality
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
    });
    
    // Auto-hide success message after animation
    setTimeout(() => {
        const successIcon = document.querySelector('.success-icon');
        if (successIcon) {
            successIcon.style.transform = 'scale(1)';
        }
    }, 1000);
});
</script>
@endpush