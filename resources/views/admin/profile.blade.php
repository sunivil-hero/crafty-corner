@extends('layouts.admin')

@section('title', 'My Profile - Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Administrator Profile</h1>
                    <p class="text-muted">Manage your administrative account information</p>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary" id="viewModeBtn">
                        <i class="fas fa-eye me-2"></i>View Mode
                    </button>
                    <button type="button" class="btn btn-primary" id="editModeBtn" style="display: none;">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <!-- Profile Card -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <!-- Profile Photo -->
                            <div class="position-relative d-inline-block mb-3">
                                <img src="{{ $user->profile_photo_url }}" 
                                     alt="{{ $user->full_name }}"
                                     class="rounded-circle profile-photo" 
                                     style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #dc3545;">
                                <button type="button" 
                                        class="btn btn-sm btn-danger rounded-circle position-absolute profile-photo-btn" 
                                        style="bottom: 0; right: 0; display: none;"
                                        onclick="document.getElementById('profilePhotoInput').click()">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                            
                            <h4 class="mb-1">{{ $user->full_name }}</h4>
                            <p class="text-danger mb-2"><i class="fas fa-shield-alt me-1"></i>Administrator</p>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-envelope me-1"></i>
                                {{ $user->email }}
                            </p>
                            
                            <!-- Stats -->
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="border-end">
                                        <h5 class="mb-0 text-primary">{{ \App\Models\User::count() }}</h5>
                                        <small class="text-muted">Users</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-end">
                                        <h5 class="mb-0 text-success">{{ \App\Models\Order::count() }}</h5>
                                        <small class="text-muted">Orders</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <h5 class="mb-0 text-warning">
                                        {{ \App\Models\User::where('role', 'seller')->where('is_approved', true)->count() }}
                                    </h5>
                                    <small class="text-muted">Sellers</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Info -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-cog me-2"></i>System Information
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="small">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Laravel Version:</span>
                                    <span class="text-muted">{{ app()->version() }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>PHP Version:</span>
                                    <span class="text-muted">{{ phpversion() }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Environment:</span>
                                    <span class="badge bg-{{ app()->environment() === 'production' ? 'danger' : 'warning' }}">
                                        {{ ucfirst(app()->environment()) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Last Login:</span>
                                    <span class="text-muted">{{ $user->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="col-lg-8">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Hidden file input for profile photo -->
                        <input type="file" 
                               id="profilePhotoInput" 
                               name="profile_photo" 
                               accept="image/*" 
                               style="display: none;"
                               onchange="previewProfilePhoto(this)">

                        <!-- Personal Information -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-user me-2"></i>Personal Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" 
                                               class="form-control profile-input @error('first_name') is-invalid @enderror" 
                                               id="first_name" 
                                               name="first_name" 
                                               value="{{ old('first_name', $user->first_name) }}"
                                               readonly>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" 
                                               class="form-control profile-input @error('last_name') is-invalid @enderror" 
                                               id="last_name" 
                                               name="last_name" 
                                               value="{{ old('last_name', $user->last_name) }}"
                                               readonly>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" 
                                               class="form-control profile-input @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email', $user->email) }}"
                                               readonly>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="phone_number" class="form-label">Phone Number</label>
                                        <input type="text" 
                                               class="form-control profile-input @error('phone_number') is-invalid @enderror" 
                                               id="phone_number" 
                                               name="phone_number" 
                                               value="{{ old('phone_number', $user->phone_number) }}"
                                               readonly>
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-shield-alt me-2"></i>Account Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Account Type</label>
                                        <div class="form-control-plaintext">
                                            <span class="badge bg-danger fs-6">
                                                <i class="fas fa-crown me-1"></i>{{ ucfirst($user->role) }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Account Created</label>
                                        <div class="form-control-plaintext">
                                            {{ $user->created_at->format('F j, Y') }}
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Account Status</label>
                                        <div class="form-control-plaintext">
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>{{ ucfirst($user->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Updated</label>
                                        <div class="form-control-plaintext">
                                            {{ $user->updated_at->format('F j, Y g:i A') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3" id="actionButtons" style="display: none !important;">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-photo {
        transition: all 0.3s ease;
    }

    .profile-photo:hover {
        transform: scale(1.05);
    }

    .profile-photo-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #dc3545;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    .profile-photo-btn:hover {
        background: #c82333;
        transform: scale(1.1);
    }

    .profile-input[readonly] {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        cursor: default;
    }

    .profile-input:not([readonly]) {
        background-color: white;
        border: 2px solid #dc3545;
    }

    .btn-danger {
        background: #dc3545;
        border: none;
    }

    .btn-danger:hover {
        background: #c82333;
        transform: translateY(-1px);
    }

    .border-end {
        border-right: 1px solid #dee2e6 !important;
    }

    .card {
        border: none;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .alert {
        border: none;
        border-radius: 10px;
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewModeBtn = document.getElementById('viewModeBtn');
    const editModeBtn = document.getElementById('editModeBtn');
    const actionButtons = document.getElementById('actionButtons');
    const cancelBtn = document.getElementById('cancelBtn');
    const profileInputs = document.querySelectorAll('.profile-input');
    const profilePhotoBtn = document.querySelector('.profile-photo-btn');
    const form = document.getElementById('profileForm');

    let originalValues = {};

    // Store original values
    profileInputs.forEach(input => {
        originalValues[input.name] = input.value;
    });

    // Switch to edit mode
    editModeBtn.addEventListener('click', function() {
        profileInputs.forEach(input => input.removeAttribute('readonly'));
        profilePhotoBtn.style.display = 'block';
        actionButtons.style.display = 'flex !important';
        actionButtons.classList.remove('d-none');
        actionButtons.style.removeProperty('display');
        viewModeBtn.style.display = 'none';
        editModeBtn.style.display = 'none';
    });

    // Switch to view mode
    viewModeBtn.addEventListener('click', function() {
        profileInputs.forEach(input => input.setAttribute('readonly', true));
        profilePhotoBtn.style.display = 'none';
        actionButtons.style.display = 'none';
        viewModeBtn.style.display = 'none';
        editModeBtn.style.display = 'inline-block';
    });

    // Cancel editing
    cancelBtn.addEventListener('click', function() {
        // Restore original values
        profileInputs.forEach(input => {
            input.value = originalValues[input.name];
            input.setAttribute('readonly', true);
        });
        
        profilePhotoBtn.style.display = 'none';
        actionButtons.style.display = 'none';
        viewModeBtn.style.display = 'inline-block';
        editModeBtn.style.display = 'none';
    });

    // Initialize in view mode
    viewModeBtn.click();
});

// Preview profile photo before upload
function previewProfilePhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.profile-photo').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection