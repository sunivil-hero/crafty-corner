@extends('layouts.app')

@section('title', 'Payment Details - Crafty Corner')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <!-- Page Header -->
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary mb-3">
                    <i class="fas fa-mobile-alt me-2"></i>Payment Details
                </h2>
                <p class="text-muted lead">Complete your payment with {{ $selectedMethod['name'] }}</p>
            </div>

            <!-- Progress Indicator -->
            <div class="checkout-progress mb-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="step completed">
                        <div class="step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Cart Review</span>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="step completed">
                        <div class="step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Order Summary</span>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="step completed">
                        <div class="step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Payment Method</span>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="step active">
                        <div class="step-circle">4</div>
                        <span class="step-label">Payment</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Payment Details Column -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light d-flex align-items-center">
                            <img src="{{ $selectedMethod['logo'] }}" alt="{{ $selectedMethod['name'] }}" 
                                 class="payment-logo me-3"
                                 onerror="this.src='/images/payment-logos/default.svg'">
                            <div>
                                <h5 class="mb-0 text-primary">{{ $selectedMethod['name'] }}</h5>
                                <small class="text-muted">Secure Payment Processing</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            
                            <!-- Payment Information -->
                            <div class="payment-info mb-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <label class="form-label text-muted">Payment Method</label>
                                            <div class="info-value">{{ $selectedMethod['name'] }}</div>
                                        </div>
                                    </div>
                                    @if($phoneNumber)
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <label class="form-label text-muted">Phone Number</label>
                                            <div class="info-value">+255{{ $phoneNumber }}</div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <label class="form-label text-muted">Amount</label>
                                            <div class="info-value fw-bold text-success">{{ number_format($cartData['total_amount']) }} Tsh</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <label class="form-label text-muted">Order Number</label>
                                            <div class="info-value">{{ $orderNumber }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <label class="form-label text-muted">Reference Number</label>
                                            <div class="info-value">{{ $referenceNumber }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <label class="form-label text-muted">Transaction ID</label>
                                            <div class="info-value">{{ $transactionId }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Status -->
                            <div id="payment-status" class="payment-status" style="display: none;">
                                <div class="text-center py-4">
                                    <div id="status-loading" class="status-step">
                                        <div class="spinner-border text-primary mb-3" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <h5>Sending payment request...</h5>
                                        <p class="text-muted">Please wait while we process your payment</p>
                                    </div>
                                    
                                    <div id="status-processing" class="status-step" style="display: none;">
                                        <div class="spinner-border text-warning mb-3" role="status">
                                            <span class="visually-hidden">Processing...</span>
                                        </div>
                                        <h5>Waiting for customer confirmation...</h5>
                                        <p class="text-muted">Please confirm the payment on your mobile device</p>
                                    </div>
                                    
                                    <div id="status-success" class="status-step" style="display: none;">
                                        <div class="success-icon mb-3">
                                            <i class="fas fa-check-circle fa-4x text-success"></i>
                                        </div>
                                        <h4 class="text-success mb-2">✓ Payment Successful</h4>
                                        <div class="success-details">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <img src="{{ $selectedMethod['logo'] }}" alt="{{ $selectedMethod['name'] }}" 
                                                     class="payment-logo-small me-2"
                                                     onerror="this.src='/images/payment-logos/default.svg'">
                                                <span class="fw-bold">{{ $selectedMethod['name'] }}</span>
                                            </div>
                                            <div class="row g-2 text-start">
                                                <div class="col-6"><small class="text-muted">Transaction ID:</small></div>
                                                <div class="col-6"><small class="fw-bold" id="success-transaction-id">{{ $transactionId }}</small></div>
                                                <div class="col-6"><small class="text-muted">Reference:</small></div>
                                                <div class="col-6"><small class="fw-bold">{{ $referenceNumber }}</small></div>
                                                <div class="col-6"><small class="text-muted">Amount Paid:</small></div>
                                                <div class="col-6"><small class="fw-bold text-success">{{ number_format($cartData['total_amount']) }} Tsh</small></div>
                                                <div class="col-6"><small class="text-muted">Payment Date:</small></div>
                                                <div class="col-6"><small class="fw-bold" id="payment-date"></small></div>
                                                <div class="col-6"><small class="text-muted">Status:</small></div>
                                                <div class="col-6"><small class="badge bg-success">Paid</small></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2" id="action-buttons">
                                <button type="button" class="btn btn-success btn-lg fw-bold" id="pay-now-btn">
                                    <i class="fas fa-lock me-2"></i>Pay Now
                                </button>
                                <a href="{{ route('payment.methods') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Payment Methods
                                </a>
                            </div>

                            <!-- Post-Payment Actions -->
                            <div class="d-grid gap-2" id="post-payment-actions" style="display: none;">
                                <a href="#" class="btn btn-primary btn-lg fw-bold" id="continue-btn">
                                    <i class="fas fa-check me-2"></i>Continue Shopping
                                </a>
                                <a href="#" class="btn btn-outline-primary" id="view-order-btn">
                                    <i class="fas fa-receipt me-2"></i>View Order Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Order Details -->
                            <div class="order-summary mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Items:</span>
                                    <span class="fw-bold">{{ $cartData['item_count'] }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>{{ number_format($cartData['subtotal']) }} Tsh</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Platform Commission:</span>
                                    <span class="text-info">{{ number_format($cartData['commission']) }} Tsh</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Delivery Fee:</span>
                                    <span class="{{ $cartData['delivery_fee'] == 0 ? 'text-success' : '' }}">
                                        {{ $cartData['delivery_fee'] == 0 ? 'FREE' : number_format($cartData['delivery_fee']) . ' Tsh' }}
                                    </span>
                                </div>
                                
                                <hr class="border-primary">
                                
                                <div class="d-flex justify-content-between align-items-center p-3 bg-gradient-primary text-white rounded">
                                    <span class="fs-5 fw-bold">Total Amount:</span>
                                    <span class="fs-4 fw-bold">{{ number_format($cartData['total_amount']) }} Tsh</span>
                                </div>
                            </div>

                            <!-- Security Badge -->
                            <div class="security-badge text-center">
                                <small class="text-muted d-block mb-2">Secure Payment Processing</small>
                                <div class="badges">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    <i class="fas fa-lock text-primary me-2"></i>
                                    <i class="fas fa-user-shield text-info"></i>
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

    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
    }

    .btn-primary:hover, .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Checkout Progress */
    .checkout-progress {
        max-width: 600px;
        margin: 0 auto;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        font-weight: bold;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
    }

    .step.completed .step-circle {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }

    .step.active .step-circle {
        background: var(--warm-orange);
        border-color: var(--warm-orange);
        color: white;
    }

    .progress-line {
        flex: 1;
        height: 2px;
        background: #dee2e6;
        margin: 18px -2px 0;
        position: relative;
        z-index: 1;
    }

    .progress-line.completed {
        background: #28a745;
    }

    .step-label {
        font-size: 0.875rem;
        color: #6c757d;
        text-align: center;
    }

    .step.completed .step-label,
    .step.active .step-label {
        color: #495057;
        font-weight: 600;
    }

    /* Payment Info */
    .payment-logo {
        width: 50px;
        height: 35px;
        object-fit: contain;
    }

    .payment-logo-small {
        width: 30px;
        height: 20px;
        object-fit: contain;
    }

    .info-item {
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .info-value {
        font-weight: 600;
        color: #2c3e50;
        margin-top: 0.25rem;
    }

    /* Payment Status Animations */
    .payment-status {
        animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .status-step {
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .success-icon {
        animation: bounceIn 0.6s ease-out;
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

    .success-details {
        background: #f8fff9;
        border: 1px solid #d4edda;
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
    }

    /* Spinner colors */
    .spinner-border {
        width: 3rem;
        height: 3rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const payNowBtn = document.getElementById('pay-now-btn');
    const actionButtons = document.getElementById('action-buttons');
    const postPaymentActions = document.getElementById('post-payment-actions');
    const paymentStatus = document.getElementById('payment-status');
    const statusLoading = document.getElementById('status-loading');
    const statusProcessing = document.getElementById('status-processing');
    const statusSuccess = document.getElementById('status-success');
    const paymentDate = document.getElementById('payment-date');
    const continueBtn = document.getElementById('continue-btn');
    const viewOrderBtn = document.getElementById('view-order-btn');

    payNowBtn.addEventListener('click', function() {
        // Hide action buttons and show payment status
        actionButtons.style.display = 'none';
        paymentStatus.style.display = 'block';

        // Step 1: Sending payment request
        statusLoading.style.display = 'block';
        
        setTimeout(() => {
            // Step 2: Waiting for confirmation
            statusLoading.style.display = 'none';
            statusProcessing.style.display = 'block';
        }, 1500);

        setTimeout(() => {
            // Step 3: Processing payment
            statusProcessing.querySelector('h5').textContent = 'Processing payment...';
            statusProcessing.querySelector('p').textContent = 'Please wait while we complete your transaction';
        }, 3000);

        setTimeout(() => {
            // Step 4: Payment successful - call backend
            processPayment();
        }, 4500);
    });

    function processPayment() {
        // Set payment date
        const now = new Date();
        paymentDate.textContent = now.toLocaleDateString('en-GB') + ' ' + now.toLocaleTimeString('en-GB', {
            hour: '2-digit',
            minute: '2-digit'
        });

        // Call backend to process payment
        fetch('{{ route("payment.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success status
                statusProcessing.style.display = 'none';
                statusSuccess.style.display = 'block';
                
                // Show post-payment actions
                setTimeout(() => {
                    postPaymentActions.style.display = 'block';
                    
                    // Set up redirect URLs
                    continueBtn.href = '{{ route("home") }}';
                    viewOrderBtn.href = data.redirect_url || '#';
                    
                }, 2000);

                // Auto-redirect after 10 seconds
                setTimeout(() => {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                }, 10000);
            } else {
                alert('Payment failed: ' + data.message);
                // Reset to initial state
                paymentStatus.style.display = 'none';
                actionButtons.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Payment error:', error);
            alert('Payment processing error. Please try again.');
            // Reset to initial state
            paymentStatus.style.display = 'none';
            actionButtons.style.display = 'block';
        });
    }
});
</script>
@endpush