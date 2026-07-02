@extends('layouts.admin')

@section('title', 'Add New Featured Artisan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Add New Featured Artisan</h1>
                    <p class="text-muted">Create a new artisan profile for the homepage</p>
                </div>
                <a href="{{ route('admin.artisans.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Artisans
                </a>
            </div>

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
                <!-- Profile Photo Preview -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">Profile Photo</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <img src="https://ui-avatars.com/api/?name=New+Artisan&background=FF6B35&color=ffffff&size=200" 
                                     alt="Profile Preview"
                                     class="rounded-circle profile-photo" 
                                     style="width: 200px; height: 200px; object-fit: cover; border: 4px solid #FF6B35;"
                                     id="profilePhotoPreview">
                            </div>
                            <div>
                                <input type="file" 
                                       id="profilePhotoInput" 
                                       name="profile_photo" 
                                       accept="image/*" 
                                       style="display: none;"
                                       form="artisanForm"
                                       onchange="previewPhoto(this)">
                                <button type="button" 
                                        class="btn btn-primary"
                                        onclick="document.getElementById('profilePhotoInput').click()">
                                    <i class="fas fa-camera me-2"></i>Upload Photo
                                </button>
                            </div>
                            <small class="text-muted d-block mt-2">JPG, PNG, WebP (max 2MB)</small>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="col-lg-8">
                    <form action="{{ route('admin.artisans.store') }}" method="POST" enctype="multipart/form-data" id="artisanForm">
                        @csrf
                        
                        <div class="card shadow">
                            <div class="card-header">
                                <h5 class="mb-0">Artisan Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               name="name" 
                                               value="{{ old('name') }}"
                                               placeholder="e.g., Fadhila Mdachi"
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="specialty" class="form-label">Specialty</label>
                                        <input type="text" 
                                               class="form-control @error('specialty') is-invalid @enderror" 
                                               id="specialty" 
                                               name="specialty" 
                                               value="{{ old('specialty') }}"
                                               placeholder="e.g., Master Textile Weaver"
                                               required>
                                        @error('specialty')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="location" class="form-label">Location</label>
                                        <input type="text" 
                                               class="form-control @error('location') is-invalid @enderror" 
                                               id="location" 
                                               name="location" 
                                               value="{{ old('location') }}"
                                               placeholder="e.g., Mwanza, Tanzania"
                                               required>
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="experience" class="form-label">Experience</label>
                                        <input type="text" 
                                               class="form-control @error('experience') is-invalid @enderror" 
                                               id="experience" 
                                               name="experience" 
                                               value="{{ old('experience') }}"
                                               placeholder="e.g., 20+ years"
                                               required>
                                        @error('experience')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="product_count" class="form-label">Product Count</label>
                                        <input type="number" 
                                               class="form-control @error('product_count') is-invalid @enderror" 
                                               id="product_count" 
                                               name="product_count" 
                                               value="{{ old('product_count', 0) }}"
                                               min="0"
                                               required>
                                        @error('product_count')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="sort_order" class="form-label">Display Order</label>
                                        <input type="number" 
                                               class="form-control @error('sort_order') is-invalid @enderror" 
                                               id="sort_order" 
                                               name="sort_order" 
                                               value="{{ old('sort_order', 0) }}"
                                               min="0"
                                               required>
                                        @error('sort_order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Lower numbers appear first</div>
                                    </div>
                                    
                                    <div class="col-12 mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                  id="description" 
                                                  name="description" 
                                                  rows="4"
                                                  placeholder="Describe the artisan's craft, techniques, and background..."
                                                  required>{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   id="is_active" 
                                                   name="is_active" 
                                                   value="1"
                                                   {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Display on homepage
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex gap-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Create Artisan
                                    </button>
                                    <a href="{{ route('admin.artisans.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePhotoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Auto-generate preview avatar when name is typed
document.getElementById('name').addEventListener('input', function() {
    const name = this.value.trim();
    if (name && !document.getElementById('profilePhotoInput').files.length) {
        const avatarUrl = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(name) + '&background=FF6B35&color=ffffff&size=200';
        document.getElementById('profilePhotoPreview').src = avatarUrl;
    }
});
</script>
@endpush
@endsection