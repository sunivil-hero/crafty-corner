@extends('layouts.app')

@section('title', 'Payment - Order #' . $masterOrder->order_number)

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <!-- Page Header -->
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary mb-3">
                    <i class="fas fa-credit-card me-2"></i>Complete Your Payment
                </h2>
                <p class="text-muted lead">Order #{{ $masterOrder->order_number }}</p>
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
                        <span class="step-label">Payment</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('payments.process') }}" method="POST" id="payment-form" class="needs-validation" novalidate>
                @csrf
                <input type="hidden" name="master_order_id" value="{{ $masterOrder->id }}">
                
                <div class="row g-4">
                    <!-- Payment Methods Column -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-primary">
                                    <i class="fas fa-payment me-2"></i>Choose Payment Method
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                
                                <!-- Mobile Money Section -->
                                <div class="payment-method-section mb-4">
                                    <div class="method-header mb-3">
                                        <label class="payment-method-radio">
                                            <input type="radio" name="payment_method" value="mobile_money" class="payment-radio" required>
                                            <div class="method-card">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-mobile-alt fa-2x text-success me-3"></i>
                                                        <div>
                                                            <h6 class="mb-1">Mobile Money</h6>
                                                            <small class="text-muted">M-Pesa, Tigo Pesa, HaloPesa, Airtel Money</small>
                                                        </div>
                                                    </div>
                                                    <div class="method-fee">
                                                        <span class="badge bg-success">1% fee</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <!-- Mobile Money Providers -->
                                    <div class="method-details" id="mobile-money-details" style="display: none;">
                                        <div class="providers-grid mb-3">
                                            @foreach($paymentMethods['mobile_money']['providers'] as $key => $provider)
                                                <label class="provider-option">
                                                    <input type="radio" name="payment_provider" value="{{ $key }}" class="provider-radio">
                                                    <div class="provider-card">
                                                        <div class="provider-logo mb-2">
                                                            <i class="fas fa-mobile text-primary fa-2x"></i>
                                                        </div>
                                                        <h6 class="provider-name">{{ $provider['name'] }}</h6>
                                                        <small class="text-muted">{{ $provider['description'] }}</small>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        
                                        <div class="mobile-money-form">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="mobile_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                                    <input type="tel" class="form-control" id="mobile_phone" name="phone_number" 
                                                           placeholder="e.g., 0754123456 or +255754123456" 
                                                           pattern="^(\+255|0)[67][0-9]{8}$">
                                                    <div class="form-text">Enter your mobile money phone number</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="mobile_reference" class="form-label">Reference (Optional)</label>
                                                    <input type="text" class="form-control" id="mobile_reference" name="reference_number"
                                                           placeholder="Transaction reference">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bank Transfer Section -->
                                <div class="payment-method-section mb-4">
                                    <div class="method-header mb-3">
                                        <label class="payment-method-radio">
                                            <input type="radio" name="payment_method" value="bank_transfer" class="payment-radio">
                                            <div class="method-card">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-university fa-2x text-primary me-3"></i>
                                                        <div>
                                                            <h6 class="mb-1">Bank Transfer</h6>
                                                            <small class="text-muted">Direct bank transfer (1-3 business days)</small>
                                                        </div>
                                                    </div>
                                                    <div class="method-fee">
                                                        <span class="badge bg-primary">0.5% fee</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="method-details" id="bank-transfer-details" style="display: none;">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="bank_name" class="form-label">Bank Name <span class="text-danger">*</span></label>
                                                <select class="form-select" id="bank_name" name="bank_name">
                                                    <option value="">Select your bank</option>
                                                    @foreach($paymentMethods['bank_transfer']['banks'] as $bank)
                                                        <option value="{{ $bank }}">{{ $bank }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="bank_reference" class="form-label">Transaction Reference <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="bank_reference" name="reference_number"
                                                       placeholder="Bank transaction reference">
                                            </div>
                                        </div>
                                        
                                        <div class="bank-details mt-3 p-3 bg-light rounded">
                                            <h6 class="text-primary mb-2">
                                                <i class="fas fa-info-circle me-2"></i>Transfer Details
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1"><strong>Account Name:</strong> Crafty Corner Ltd</p>
                                                    <p class="mb-1"><strong>Account Number:</strong> 0150-294-582-00</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1"><strong>Bank:</strong> CRDB Bank</p>
                                                    <p class="mb-1"><strong>Amount:</strong> {{ number_format($totalAmount) }} Tsh</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cash on Delivery Section -->
                                <div class="payment-method-section mb-4">
                                    <div class="method-header mb-3">
                                        <label class="payment-method-radio">
                                            <input type="radio" name="payment_method" value="cash_on_delivery" class="payment-radio">
                                            <div class="method-card">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-hand-holding-usd fa-2x text-warning me-3"></i>
                                                        <div>
                                                            <h6 class="mb-1">Cash on Delivery</h6>
                                                            <small class="text-muted">Pay when you receive your order</small>
                                                        </div>
                                                    </div>
                                                    <div class="method-fee">
                                                        <span class="badge bg-warning text-dark">2% fee</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="method-details" id="cash-on-delivery-details" style="display: none;">
                                        <div class="cod-info p-3 bg-light rounded">
                                            <h6 class="text-warning mb-2">
                                                <i class="fas fa-exclamation-triangle me-2"></i>Important Information
                                            </h6>
                                            <ul class="mb-0">
                                                <li>Available in: Dar es Salaam, Arusha, Mwanza, Dodoma</li>
                                                <li>2% handling fee will be added to your total</li>
                                                <li>Please have exact amount ready when delivery arrives</li>
                                                <li>Delivery typically takes 3-7 business days</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Notes -->
                                <div class="mb-4">
                                    <label for="payment_notes" class="form-label">Additional Notes (Optional)</label>
                                    <textarea class="form-control" id="payment_notes" name="payment_notes" rows="3"
                                              placeholder="Any additional information about your payment..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary Column -->
                    <div class="col-lg-4">
                        <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-receipt me-2"></i>Payment Summary
                                </h5>
                            </div>
                            <div class="card-body">
                                <!-- Order Details -->
                                <div class="order-summary mb-4">
                                    <h6 class="text-muted mb-3">Order Details</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Order Number:</span>
                                        <span class="fw-bold">#{{ $masterOrder->order_number }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Items:</span>
                                        <span>{{ $masterOrder->orderItems->sum('quantity') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span>Sellers:</span>
                                        <span>{{ $subOrders->count() }}</span>
                                    </div>
                                </div>

                                <!-- Cost Breakdown -->
                                <div class="cost-breakdown mb-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>{{ number_format($subtotal) }} Tsh</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Platform Commission (10%):</span>
                                        <span class="text-info">{{ number_format($commission) }} Tsh</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery Fee:</span>
                                        <span class="{{ $deliveryFee == 0 ? 'text-success' : '' }}">
                                            {{ $deliveryFee == 0 ? 'FREE' : number_format($deliveryFee) . ' Tsh' }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2" id="payment-fee-row" style="display: none;">
                                        <span>Payment Fee:</span>
                                        <span id="payment-fee-amount">0 Tsh</span>
                                    </div>
                                    
                                    <hr class="border-primary">
                                    
                                    <div class="d-flex justify-content-between align-items-center p-3 bg-gradient-primary text-white rounded">
                                        <span class="fs-5 fw-bold">Total Amount:</span>
                                        <span class="fs-4 fw-bold" id="total-amount">{{ number_format($totalAmount) }} Tsh</span>
                                    </div>
                                </div>

                                <!-- Delivery Address -->
                                <div class="delivery-address mb-4">
                                    <h6 class="text-muted mb-2">Delivery Address</h6>
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-1"><strong>{{ $masterOrder->delivery_full_name }}</strong></p>
                                        <p class="mb-1">
                                            <i class="fas fa-phone me-2"></i>{{ $masterOrder->delivery_phone }}
                                        </p>
                                        <p class="mb-1">
                                            <i class="fas fa-map-marker-alt me-2"></i>{{ $masterOrder->delivery_street }}
                                            @if($masterOrder->delivery_house_number), House: {{ $masterOrder->delivery_house_number }}@endif
                                        </p>
                                        <p class="mb-0">{{ $masterOrder->delivery_district }}, {{ $masterOrder->delivery_region }}</p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg fw-bold" id="submit-payment">
                                        <i class="fas fa-lock me-2"></i>Complete Payment
                                    </button>
                                    <a href="{{ route('checkout.summary') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Order
                                    </a>
                                </div>

                                <!-- Security Badges -->
                                <div class="security-badges mt-4 text-center">
                                    <small class="text-muted d-block mb-2">Secure Payment Processing</small>
                                    <div class="badges">
                                        <i class="fas fa-shield-alt text-success me-2" title="SSL Encrypted"></i>
                                        <i class="fas fa-lock text-primary me-2" title="Secure Transaction"></i>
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

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--warm-gold) 0%, var(--warm-orange) 100%);
        transform: translateY(-1px);
    }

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

    .payment-method-radio {
        display: block;
        width: 100%;
        cursor: pointer;
    }

    .payment-method-radio input[type="radio"] {
        display: none;
    }

    .method-card {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .payment-method-radio input[type="radio"]:checked + .method-card {
        border-color: var(--warm-orange);
        background: linear-gradient(135deg, #fff8f0 0%, #fff5e6 100%);
    }

    .method-card:hover {
        border-color: var(--warm-gold);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .providers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .provider-option {
        display: block;
        cursor: pointer;
    }

    .provider-option input[type="radio"] {
        display: none;
    }

    .provider-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
        transition: all 0.3s ease;
        background: white;
    }

    .provider-option input[type="radio"]:checked + .provider-card {
        border-color: var(--warm-orange);
        background: linear-gradient(135deg, #fff8f0 0%, #fff5e6 100%);
    }

    .provider-card:hover {
        border-color: var(--warm-gold);
        transform: translateY(-2px);
    }

    .method-details {
        margin-left: 2rem;
        padding: 1rem;
        border-left: 3px solid var(--warm-orange);
        background: #fafafa;
        border-radius: 0 8px 8px 0;
    }

    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .security-badges i {
        font-size: 1.2rem;
    }

    .bank-details {
        background: linear-gradient(135deg, #f8f9fa 0%, var(--cream) 100%) !important;
    }

    .cod-info {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%) !important;
    }

    @media (max-width: 768px) {
        .providers-grid {
            grid-template-columns: 1fr;
        }
        
        .method-details {
            margin-left: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentRadios = document.querySelectorAll('.payment-radio');
    const providerRadios = document.querySelectorAll('.provider-radio');
    const totalAmountElement = document.getElementById('total-amount');
    const paymentFeeRow = document.getElementById('payment-fee-row');
    const paymentFeeAmount = document.getElementById('payment-fee-amount');
    const baseAmount = {{ $totalAmount }};

    // Payment method fees
    const paymentFees = {
        'mobile_money': 0.01, // 1%
        'bank_transfer': 0.005, // 0.5%
        'cash_on_delivery': 0.02 // 2%
    };

    // Handle payment method selection
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Hide all method details
            document.querySelectorAll('.method-details').forEach(detail => {
                detail.style.display = 'none';
            });

            // Show selected method details
            if (this.checked) {
                const methodValue = this.value;
                const detailsId = methodValue.replace('_', '-') + '-details';
                const detailsElement = document.getElementById(detailsId);
                
                if (detailsElement) {
                    detailsElement.style.display = 'block';
                    detailsElement.classList.add('fade-in');
                }

                // Update payment fee
                updatePaymentFee(methodValue);
                
                // Update required fields
                updateRequiredFields(methodValue);
            }
        });
    });

    // Handle provider selection for mobile money
    providerRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                console.log('Selected provider:', this.value);
            }
        });
    });

    // Update payment fee
    function updatePaymentFee(method) {
        const feeRate = paymentFees[method] || 0;
        const fee = Math.round(baseAmount * feeRate);
        const newTotal = baseAmount + fee;

        if (fee > 0) {
            paymentFeeRow.style.display = 'flex';
            paymentFeeAmount.textContent = formatAmount(fee) + ' Tsh';
        } else {
            paymentFeeRow.style.display = 'none';
        }

        totalAmountElement.textContent = formatAmount(newTotal) + ' Tsh';
    }

    // Update required fields based on payment method
    function updateRequiredFields(method) {
        // Reset all fields
        document.querySelectorAll('.method-details input, .method-details select').forEach(field => {
            field.required = false;
        });

        // Set required fields based on method
        if (method === 'mobile_money') {
            document.getElementById('mobile_phone').required = true;
            // Require provider selection
            const providerRadios = document.querySelectorAll('input[name="payment_provider"]');
            providerRadios.forEach(radio => {
                radio.required = true;
            });
        } else if (method === 'bank_transfer') {
            document.getElementById('bank_name').required = true;
            document.getElementById('bank_reference').required = true;
        }
    }

    // Format amount with commas
    function formatAmount(amount) {
        return new Intl.NumberFormat('en-TZ').format(amount);
    }

    // Form validation
    const form = document.getElementById('payment-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return false;
        }

        // Show loading state
        const submitBtn = document.getElementById('submit-payment');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Payment...';

        // Submit form
        setTimeout(() => {
            form.submit();
        }, 500);
    });

    // Custom form validation
    function validateForm() {
        let isValid = true;
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
        
        if (!selectedMethod) {
            showNotification('Please select a payment method.', 'warning');
            return false;
        }

        const method = selectedMethod.value;

        // Validate mobile money
        if (method === 'mobile_money') {
            const selectedProvider = document.querySelector('input[name="payment_provider"]:checked');
            if (!selectedProvider) {
                showNotification('Please select a mobile money provider.', 'warning');
                return false;
            }

            const phone = document.getElementById('mobile_phone').value;
            const phonePattern = /^(\+255|0)[67][0-9]{8}$/;
            if (!phone || !phonePattern.test(phone)) {
                showNotification('Please enter a valid Tanzanian phone number.', 'warning');
                return false;
            }
        }

        // Validate bank transfer
        if (method === 'bank_transfer') {
            const bank = document.getElementById('bank_name').value;
            const reference = document.getElementById('bank_reference').value;
            
            if (!bank) {
                showNotification('Please select your bank.', 'warning');
                return false;
            }
            
            if (!reference || reference.length < 3) {
                showNotification('Please enter a valid transaction reference.', 'warning');
                return false;
            }
        }

        return isValid;
    }

    // Show notification
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }
});
</script>
@endpush