@extends('layouts.app')

@section('title', 'Pending Seller Approvals')
@section('page_title', 'Seller Approval Management')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1>Pending Seller Approvals</h1>
                    <p class="text-muted">Review and approve seller applications</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($pendingSellers->count() > 0)
                <div class="row">
                    @foreach($pendingSellers as $seller)
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">{{ $seller->user->full_name }}</h5>
                                <span class="badge bg-warning">Pending</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Personal Information</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Email:</strong> {{ $seller->user->email }}</li>
                                            <li><strong>Phone:</strong> {{ $seller->user->phone_number }}</li>
                                            <li><strong>Registered:</strong> {{ $seller->user->created_at->format('M d, Y') }}</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Shop Information</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Shop Name:</strong> {{ $seller->shop_name }}</li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <h6>Business Description</h6>
                                    <p class="text-muted">{{ Str::limit($seller->business_description, 200) }}</p>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <form method="POST" action="{{ route('admin.approve-seller', $seller) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Are you sure you want to approve this seller?')">
                                                <i class="fas fa-check me-2"></i>Approve
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $seller->id }}">
                                            <i class="fas fa-times me-2"></i>Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        <div class="modal fade" id="rejectModal{{ $seller->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.reject-seller', $seller) }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Reject Seller Application</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to reject <strong>{{ $seller->user->full_name }}</strong>'s seller application?</p>
                                            <div class="mb-3">
                                                <label for="rejection_reason{{ $seller->id }}" class="form-label">Reason for rejection <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="rejection_reason{{ $seller->id }}" name="rejection_reason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Reject Application</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $pendingSellers->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h3>No Pending Approvals</h3>
                    <p class="text-muted">All seller applications have been reviewed.</p>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-tachometer-alt me-2"></i>Back to Dashboard
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection