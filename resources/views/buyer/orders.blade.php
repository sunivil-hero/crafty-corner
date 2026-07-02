@extends('layouts.app')

@section('title', 'My Orders - Crafty Corner')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <!-- Page Header with warm marketplace branding ($NFR7) -->
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary mb-3">
                    <i class="fas fa-shopping-bag me-2"></i>Agizo Langu
                </h2>
                <p class="text-muted lead">Fuatilia maagizo yako na thibitisha upokeaji wa bidhaa</p>
            </div>

            <!-- Orders Summary Cards -->
            <div class="row g-3 mb-5">
                <div class="col-md-3 col-6">
                    <div class="card summary-card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="summary-icon mb-2">
                                <i class="fas fa-box text-primary"></i>
                            </div>
                            <h4 class="fw-bold text-primary mb-1">{{ $totalOrders }}</h4>
                            <small class="text-muted">Jumla ya Maagizo</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card summary-card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="summary-icon mb-2">
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <h4 class="fw-bold text-warning mb-1">{{ $pendingItems }}</h4>
                            <small class="text-muted">Inasubiri</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card summary-card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="summary-icon mb-2">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <h4 class="fw-bold text-success mb-1">{{ $deliveredItems }}</h4>
                            <small class="text-muted">Imepokelewa</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card summary-card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="summary-icon mb-2">
                                <i class="fas fa-coins text-info"></i>
                            </div>
                            <h4 class="fw-bold text-info mb-1">{{ number_format($totalSpent, 0) }} Tsh</h4>
                            <small class="text-muted">Jumla Iliyotumika</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders List -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-warm">
                    <h5 class="mb-0 text-white">
                        <i class="fas fa-list me-2"></i>Orodha ya Maagizo Yangu
                    </h5>
                </div>
                <div class="card-body p-0">
                    @forelse($orderItems as $item)
                        <div class="order-item border-bottom" data-order-item-id="{{ $item->id }}">
                            <div class="row g-0 align-items-center p-4">
                                <!-- Product Image -->
                                <div class="col-md-2">
                                    <div class="product-image-container">
                                        <img src="{{ $item->product->getImageUrl() }}" 
                                             alt="{{ $item->product_name }}"
                                             class="product-image img-fluid rounded shadow-sm"
                                             onerror="this.src='{{ asset('images/default-product.svg') }}'">
                                    </div>
                                </div>
                                
                                <!-- Product Details -->
                                <div class="col-md-4">
                                    <div class="product-details">
                                        <h6 class="product-name fw-bold mb-2 text-primary">{{ $item->product_name }}</h6>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-store me-1"></i>{{ $item->seller->sellerProfile->shop_name ?? $item->seller->full_name }}
                                        </p>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-calendar me-1"></i>{{ $item->created_at->format('d M, Y') }}
                                        </p>
                                        <p class="text-muted small">
                                            <strong>Namba ya Agizo:</strong> {{ $item->order->order_number }}
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Quantity & Price -->
                                <div class="col-md-2 text-center">
                                    <div class="quantity-price">
                                        <p class="mb-1"><strong>Idadi:</strong> {{ $item->quantity }}</p>
                                        <p class="mb-1"><strong>Bei kwa kila:</strong><br>{{ number_format($item->unit_price_tsh, 0) }} Tsh</p>
                                        <p class="fw-bold text-success mb-0">
                                            <strong>Jumla:</strong><br>{{ number_format($item->subtotal_tsh, 0) }} Tsh
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Status -->
                                <div class="col-md-2 text-center">
                                    <div class="status-display mb-3">
                                        @if($item->tracking_status === 'processing')
                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                <i class="fas fa-cog me-1"></i>Inachakatwa
                                            </span>
                                        @elseif($item->tracking_status === 'confirmed')
                                            <span class="badge bg-info px-3 py-2">
                                                <i class="fas fa-check me-1"></i>Imethibitishwa
                                            </span>
                                        @elseif($item->tracking_status === 'shipped')
                                            <span class="badge bg-primary px-3 py-2">
                                                <i class="fas fa-truck me-1"></i>Imetumwa
                                            </span>
                                        @elseif($item->tracking_status === 'delivered')
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>Imepokelewa
                                            </span>
                                        @elseif($item->tracking_status === 'cancelled')
                                            <span class="badge bg-danger px-3 py-2">
                                                <i class="fas fa-times me-1"></i>Imeghairiwa
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Action Button -->
                                <div class="col-md-2 text-center">
                                    <div class="action-section">
                                        @if(in_array($item->tracking_status, ['processing', 'confirmed', 'shipped']) && $item->escrow_state === 'held')
                                            <button type="button" 
                                                    class="btn btn-success confirm-delivery-btn fw-bold"
                                                    data-order-item-id="{{ $item->id }}"
                                                    data-product-name="{{ $item->product_name }}">
                                                <i class="fas fa-check-double me-2"></i>Nimepokea Bidhaa<br>
                                                <small>(Confirm Delivery)</small>
                                            </button>
                                        @elseif($item->tracking_status === 'delivered')
                                            <div class="delivered-indicator text-success">
                                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                                <p class="small fw-bold mb-0">Imepokelewa</p>
                                                <small class="text-muted">{{ $item->updated_at->format('d M, Y') }}</small>
                                            </div>
                                        @else
                                            <div class="pending-indicator text-muted">
                                                <i class="fas fa-hourglass-half fa-2x mb-2"></i>
                                                <p class="small mb-0">Subiri...</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state text-center p-5">
                            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Hakuna Maagizo Bado</h4>
                            <p class="text-muted">Unapoagiza bidhaa, utaziona hapa.</p>
                            <a href="{{ route('products') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-shopping-bag me-2"></i>Anza Kununua
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination -->
            @if($orderItems->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $orderItems->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delivery Confirmation Modal -->
<div class="modal fade" id="deliveryConfirmationModal" tabindex="-1" aria-labelledby="deliveryConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-warm text-white">
                <h5 class="modal-title" id="deliveryConfirmationModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Thibitisha Upokeaji wa Bidhaa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="confirmation-content">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Kwa kuthibitisha, utatuma malipo kwa mchuuzi na hutaweza kubadilisha uamuzi huu.
                    </div>
                    
                    <div class="product-summary mb-3">
                        <h6>Bidhaa:</h6>
                        <p class="fw-bold" id="modal-product-name"></p>
                    </div>

                    <form id="deliveryConfirmationForm">
                        <div class="mb-3">
                            <label for="confirmation_notes" class="form-label">Maelezo ya Ziada (Hiari)</label>
                            <textarea class="form-control" id="confirmation_notes" name="confirmation_notes" rows="3" 
                                      placeholder="Je, bidhaa imefika vizuri? Maoni yoyote..."></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="rating" class="form-label">Kadiria Bidhaa (Hiari)</label>
                            <select class="form-select" id="rating" name="rating">
                                <option value="">Chagua ukadiriaji...</option>
                                <option value="5">★★★★★ Bora sana</option>
                                <option value="4">★★★★☆ Nzuri</option>
                                <option value="3">★★★☆☆ Wastani</option>
                                <option value="2">★★☆☆☆ Mbaya kidogo</option>
                                <option value="1">★☆☆☆☆ Mbaya</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="review_comment" class="form-label">Maoni ya Ukadiriaji (Hiari)</label>
                            <textarea class="form-control" id="review_comment" name="review_comment" rows="2" 
                                      placeholder="Andika maoni yako kuhusu bidhaa hii..."></textarea>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Ghairi
                </button>
                <button type="button" class="btn btn-success" id="confirmDeliveryBtn">
                    <i class="fas fa-check me-2"></i>Thibitisha Nimepokea
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Inapakia...</span>
                </div>
                <p class="mb-0">Inathibitisha upokeaji...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Warm marketplace brand identity ($NFR7) */
    :root {
        --warm-orange: #FF6B35;
        --warm-gold: #F7931E;
        --warm-brown: #8B4513;
        --cream: #FFF8E7;
        --terracotta: #E07A5F;
    }

    .bg-gradient-warm {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
    }

    .text-primary {
        color: var(--warm-brown) !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--warm-gold) 0%, var(--warm-orange) 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(255, 107, 53, 0.3);
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
    }

    .summary-card {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #ffffff 0%, var(--cream) 100%);
    }

    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .summary-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .order-item {
        transition: all 0.3s ease;
        background: #ffffff;
    }

    .order-item:hover {
        background: var(--cream);
        transform: translateX(5px);
    }

    .order-item:last-child {
        border-bottom: none !important;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-image:hover {
        transform: scale(1.1);
    }

    .product-name {
        color: var(--warm-brown);
    }

    .confirm-delivery-btn {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        border-radius: 0.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .confirm-delivery-btn:hover {
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    .delivered-indicator {
        text-align: center;
    }

    .pending-indicator {
        text-align: center;
        opacity: 0.7;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 600;
    }

    .empty-state {
        background: var(--cream);
        border-radius: 1rem;
        margin: 2rem;
    }

    .modal-content {
        border: none;
        border-radius: 1rem;
        overflow: hidden;
    }

    .alert-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: none;
        border-left: 4px solid #2196f3;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--warm-orange);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
    }

    .page-link {
        color: var(--warm-brown);
        border: none;
        margin: 0 2px;
        border-radius: 0.5rem;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
        border: none;
    }

    .page-link:hover {
        background: var(--cream);
        color: var(--warm-brown);
    }

    /* Animation classes */
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .delivery-confirmed {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%) !important;
        transform: scale(1.02);
    }

    .status-updating {
        opacity: 0.7;
        pointer-events: none;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Store current order item ID for confirmation
        let currentOrderItemId = null;
        
        // Delivery confirmation modal
        const deliveryModal = new bootstrap.Modal(document.getElementById('deliveryConfirmationModal'));
        const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
        
        // Bind click events to confirmation buttons
        document.querySelectorAll('.confirm-delivery-btn').forEach(button => {
            button.addEventListener('click', function() {
                currentOrderItemId = this.getAttribute('data-order-item-id');
                const productName = this.getAttribute('data-product-name');
                
                // Update modal content
                document.getElementById('modal-product-name').textContent = productName;
                
                // Clear previous form data
                document.getElementById('deliveryConfirmationForm').reset();
                
                // Show confirmation modal
                deliveryModal.show();
            });
        });
        
        // Handle delivery confirmation
        document.getElementById('confirmDeliveryBtn').addEventListener('click', function() {
            if (!currentOrderItemId) {
                alert('Kosa: Hakuna bidhaa iliyochaguliwa');
                return;
            }
            
            // Get form data
            const formData = new FormData(document.getElementById('deliveryConfirmationForm'));
            const confirmationData = {
                confirmation_notes: formData.get('confirmation_notes'),
                rating: formData.get('rating') ? parseInt(formData.get('rating')) : null,
                review_comment: formData.get('review_comment')
            };
            
            // Hide confirmation modal and show loading
            deliveryModal.hide();
            loadingModal.show();
            
            // Make AJAX request to confirm delivery
            fetch(`{{ route('buyer.orders.confirm-delivery', '') }}/${currentOrderItemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(confirmationData)
            })
            .then(response => response.json())
            .then(data => {
                loadingModal.hide();
                
                if (data.success) {
                    // Update UI to reflect delivery confirmation
                    updateOrderItemUI(currentOrderItemId, data);
                    
                    // Show success message
                    showNotification('Mafanikio! Upokeaji umethibitishwa. Malipo yametumwa kwa mchuuzi.', 'success');
                    
                } else {
                    // Show error message
                    showNotification(data.message || 'Kosa limetokea. Jaribu tena.', 'danger');
                }
            })
            .catch(error => {
                loadingModal.hide();
                console.error('Delivery confirmation error:', error);
                showNotification('Kosa la mtandao. Jaribu tena baadaye.', 'danger');
            })
            .finally(() => {
                currentOrderItemId = null;
            });
        });
        
        /**
         * Update order item UI after successful delivery confirmation
         */
        function updateOrderItemUI(orderItemId, responseData) {
            const orderItem = document.querySelector(`[data-order-item-id="${orderItemId}"]`);
            if (!orderItem) return;
            
            // Add delivery confirmed animation class
            orderItem.classList.add('delivery-confirmed');
            
            // Update status badge
            const statusDisplay = orderItem.querySelector('.status-display');
            if (statusDisplay) {
                statusDisplay.innerHTML = `
                    <span class="badge bg-success px-3 py-2">
                        <i class="fas fa-check-circle me-1"></i>Imepokelewa
                    </span>
                `;
            }
            
            // Update action section
            const actionSection = orderItem.querySelector('.action-section');
            if (actionSection) {
                actionSection.innerHTML = `
                    <div class="delivered-indicator text-success">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p class="small fw-bold mb-0">Imepokelewa</p>
                        <small class="text-muted">Leo</small>
                    </div>
                `;
            }
            
            // Update summary cards (increment delivered count, decrement pending)
            updateSummaryCounts();
        }
        
        /**
         * Update summary card counts
         */
        function updateSummaryCounts() {
            // Get current counts
            const pendingCard = document.querySelector('.text-warning').closest('.card-body');
            const deliveredCard = document.querySelector('.text-success').closest('.card-body');
            
            if (pendingCard && deliveredCard) {
                const pendingCount = parseInt(pendingCard.querySelector('h4').textContent);
                const deliveredCount = parseInt(deliveredCard.querySelector('h4').textContent);
                
                // Update counts
                pendingCard.querySelector('h4').textContent = Math.max(0, pendingCount - 1);
                deliveredCard.querySelector('h4').textContent = deliveredCount + 1;
            }
        }
        
        /**
         * Show notification message
         */
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Add to page
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 5000);
        }
        
        // Add fade-in animation to order items
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        });
        
        document.querySelectorAll('.order-item').forEach(item => {
            observer.observe(item);
        });
    });
</script>
@endpush