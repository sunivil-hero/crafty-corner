@extends('layouts.app')

@section('title', 'Account Pending Approval')
@section('page_title', 'Account Pending Approval')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Account Pending Approval
                    </h4>
                </div>
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-hourglass-half fa-4x text-warning"></i>
                    </div>
                    
                    <h3 class="mb-3">Thank you for registering with CraftyCorner!</h3>
                    
                    <p class="lead text-muted mb-4">
                        Your seller account is currently under review by our team. We'll notify you via email once your account has been approved.
                    </p>
                    
                    <div class="bg-light p-4 rounded mb-4">
                        <h5 class="mb-3">What happens next?</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Our team reviews your application (24-48 hours)
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                You'll receive an email notification about approval status
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-store text-info me-2"></i>
                                Once approved, you can start listing your products
                            </li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ url('/') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>
                            Go to Homepage
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection