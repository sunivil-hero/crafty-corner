@extends('layouts.app')

@section('title', 'Payment Methods - Crafty Corner')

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
                    <i class="fas fa-credit-card me-2"></i>Choose Payment Method
                </h2>
                <p class="text-muted lead">Select your preferred payment method for a secure checkout</p>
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
                    <div class="step active">
                        <div class="step-circle">3</div>
                        <span class="step-label">Payment Method</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="step">
                        <div class="step-circle">4</div>
                        <span class="step-label">Payment</span>
                    </div>
                </div>
            </div>

            <form id="payment-method-form" action="{{ route('payment.details') }}" method="POST">
                @csrf
                
                <div class="row g-4">
                    <!-- Payment Methods Column -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-primary">
                                    <i class="fas fa-payment me-2"></i>Available Payment Methods
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                
                                @foreach($paymentMethods as $key => $method)
                                <div class="payment-method-card mb-3" data-method="{{ $key }}">
                                    <label class="payment-method-label">
                                        <input type="radio" name="payment_method" value="{{ $key }}" 
                                               class="payment-method-radio" {{ $method['default'] ? 'checked' : '' }} required>
                                        <div class="method-card">
                                            <div class="d-flex align-items-center">
                                                <div class="method-logo me-3">
                                                    <img src="{{ $method['logo'] }}" alt="{{ $method['name'] }}" 
                                                         class="payment-logo" 
                                                         onerror="this.src='/images/payment-logos/default.svg'">
                                                </div>
                                                <div class="method-details flex-grow-1">
                                                    <h6 class="method-name mb-1">{{ $method['name'] }}</h6>
                                                    <small class="method-description text-muted">{{ $method['description'] }}</small>
                                                </div>
                                                <div class="method-check">
                                                    <i class="fas fa-check-circle text-success selected-icon"></i>
                                                    <i class="far fa-circle text-muted unselected-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @endforeach

                                <!-- Phone Number Input (for mobile money) -->
                                <div id="phone-number-section" class="mt-4" style="display: none;">
                                    <div class="form-group">
                                        <label for="phone_number" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Phone Number <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">+255</span>
                                            <input type="tel" class="form-control" id="phone_number" name="phone_number" 
                                                   placeholder="754123456" pattern="[67][0-9]{8}">
                                        </div>
                                        <small class="form-text text-muted">Enter your mobile money phone number</small>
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
                                        <span>Platform Commission (10%):</span>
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

                                <!-- Delivery Address -->
                                <div class="delivery-address mb-4">
                                    <h6 class="text-muted mb-2">Delivery Address</h6>
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-1"><strong>{{ $cartData['delivery_address']['full_name'] }}</strong></p>
                                        <p class="mb-1">
                                            <i class="fas fa-phone me-2"></i>{{ $cartData['delivery_address']['phone_number'] }}
                                        </p>
                                        <p class="mb-1">
                                            <i class="fas fa-map-marker-alt me-2"></i>{{ $cartData['delivery_address']['street'] }}
                                        </p>
                                        <p class="mb-0">{{ $cartData['delivery_address']['district'] }}, {{ $cartData['delivery_address']['region'] }}</p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg fw-bold" id="proceed-btn" disabled>
                                        <i class="fas fa-arrow-right me-2"></i>Proceed
                                    </button>
                                    <a href="{{ route('checkout.summary') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Checkout
                                    </a>
                                </div>

                                <!-- Security Badge -->
                                <div class="security-badge mt-4 text-center">
                                    <small class="text-muted d-block mb-2">Secure Payment Processing</small>
                                    <div class="badges">
                                        <i class="fas fa-shield-alt text-success me-2" title="SSL Encrypted"></i>
                                        <i class="fas fa-lock text-primary me-2" title="Secure Payment"></i>
                                        <i class="fas fa-user-shield text-info" title="Privacy Protected"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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

    .btn-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--warm-gold) 0%, var(--warm-orange) 100%);
        transform: translateY(-1px);
    }

    .btn-primary:disabled {
        background: #6c757d;
        opacity: 0.65;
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

    /* Payment Method Cards */
    .payment-method-card {
        position: relative;
    }

    .payment-method-label {
        display: block;
        width: 100%;
        cursor: pointer;
        margin: 0;
    }

    .payment-method-radio {
        display: none;
    }

    .method-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1.25rem;
        transition: all 0.3s ease;
        background: white;
        position: relative;
    }

    .payment-method-radio:checked + .method-card {
        border-color: var(--warm-orange);
        background: linear-gradient(135deg, #fff8f0 0%, #fff5e6 100%);
        box-shadow: 0 4px 12px rgba(255, 107, 53, 0.15);
    }

    .method-card:hover {
        border-color: var(--warm-gold);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .payment-logo {
        width: 60px;
        height: 40px;
        object-fit: contain;
    }

    .method-name {
        color: #2c3e50;
        font-weight: 600;
    }

    .method-description {
        font-size: 0.875rem;
    }

    .method-check .selected-icon {
        display: none;
    }

    .payment-method-radio:checked + .method-card .selected-icon {
        display: inline-block;
    }

    .payment-method-radio:checked + .method-card .unselected-icon {
        display: none;
    }

    /* Phone number section */
    #phone-number-section {
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .input-group-text {
        background: var(--cream);
        border-color: #ced4da;
    }

    .form-control:focus {
        border-color: var(--warm-orange);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
    }

    @media (max-width: 768px) {
        .method-card {
            padding: 1rem;
        }
        
        .payment-logo {
            width: 50px;
            height: 35px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentRadios = document.querySelectorAll('.payment-method-radio');
    const phoneSection = document.getElementById('phone-number-section');
    const phoneInput = document.getElementById('phone_number');
    const proceedBtn = document.getElementById('proceed-btn');
    
    // Mobile money methods that require phone number
    const mobileMethods = ['mix_by_yas', 'vodacom_mpesa', 'airtel_money', 'halopesa'];
    
    function updatePaymentMethod() {
        const selectedMethod = document.querySelector('.payment-method-radio:checked');
        
        if (selectedMethod) {
            const methodValue = selectedMethod.value;
            
            // Show/hide phone number section
            if (mobileMethods.includes(methodValue)) {
                phoneSection.style.display = 'block';
                phoneInput.required = true;
            } else {
                phoneSection.style.display = 'none';
                phoneInput.required = false;
                phoneInput.value = '';
            }
            
            // Enable proceed button
            proceedBtn.disabled = false;
        } else {
            proceedBtn.disabled = true;
        }
    }
    
    // Handle payment method selection
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', updatePaymentMethod);
    });
    
    // Handle phone number input
    phoneInput.addEventListener('input', function() {
        // Remove any non-numeric characters except for leading +
        let value = this.value.replace(/[^\d]/g, '');
        
        // Validate length (should be 9 digits after +255)
        if (value.length === 9 && (value.startsWith('6') || value.startsWith('7'))) {
            this.setCustomValidity('');
        } else if (value.length > 0) {
            this.setCustomValidity('Please enter a valid Tanzanian phone number (e.g., 754123456)');
        } else {
            this.setCustomValidity('');
        }
        
        this.value = value;
    });
    
    // Initialize on page load
    updatePaymentMethod();
    
    // Form validation
    document.getElementById('payment-method-form').addEventListener('submit', function(e) {
        const selectedMethod = document.querySelector('.payment-method-radio:checked');
        
        if (!selectedMethod) {
            e.preventDefault();
            alert('Please select a payment method');
            return;
        }
        
        if (mobileMethods.includes(selectedMethod.value) && !phoneInput.value) {
            e.preventDefault();
            alert('Please enter your phone number for mobile money payment');
            phoneInput.focus();
            return;
        }
    });
});
</script>
@endpush