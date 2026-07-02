@extends('layouts.app')

@section('title', 'Add New Product - CraftyCorner')
@section('page_title', 'Create New Product')

@section('content')
<div class="product-create-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Add New Product</h1>
            <p class="page-subtitle">Showcase your handcrafted items to customers across Tanzania</p>
        </div>
        <div class="header-breadcrumb">
            <a href="{{ route('seller.dashboard') }}" class="breadcrumb-link">Dashboard</a>
            <span class="breadcrumb-separator">→</span>
            <a href="{{ route('seller.products.index') }}" class="breadcrumb-link">Products</a>
            <span class="breadcrumb-separator">→</span>
            <span class="breadcrumb-current">Add New</span>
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

    @if($errors->any())
    <div class="alert alert-error">
        <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="15" y1="9" x2="9" y2="15"></line>
            <line x1="9" y1="9" x2="15" y2="15"></line>
        </svg>
        <div>
            <strong>Please correct the following errors:</strong>
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Product Creation Form -->
    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="product-form">
        @csrf
        
        <div class="form-grid">
            <!-- Left Column - Basic Information -->
            <div class="form-section">
                <div class="section-header">
                    <h2 class="section-title">Basic Information</h2>
                    <p class="section-description">Essential details about your handcrafted product</p>
                </div>

                <!-- Product Name -->
                <div class="form-group">
                    <label for="name" class="form-label required">Product Name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input @error('name') error @enderror"
                        value="{{ old('name') }}"
                        placeholder="e.g., Handwoven Kitenge Fabric"
                        required
                        maxlength="255"
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label required">Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-textarea @error('description') error @enderror"
                        placeholder="Describe your product's materials, craftsmanship, cultural significance, and unique features..."
                        required
                        rows="6"
                    >{{ old('description') }}</textarea>
                    <div class="form-help">Minimum 10 characters. Include materials, dimensions, and cultural background.</div>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category_id" class="form-label required">Category</label>
                    <select 
                        id="category_id" 
                        name="category_id" 
                        class="form-select @error('category_id') error @enderror"
                        required
                    >
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Pricing & Stock Row -->
                <div class="form-row">
                    <!-- Price (FR13) -->
                    <div class="form-group flex-1">
                        <label for="price_tsh" class="form-label required">Price in Tanzanian Shillings</label>
                        <div class="price-input-group">
                            <input 
                                type="number" 
                                id="price_tsh" 
                                name="price_tsh" 
                                class="form-input price-input @error('price_tsh') error @enderror"
                                value="{{ old('price_tsh') }}"
                                placeholder="50000"
                                required
                                min="1000"
                                max="10000000"
                                step="1"
                            >
                            <span class="price-suffix">Tsh</span>
                        </div>
                        <div class="form-help">Minimum: 1,000 Tsh • Maximum: 10,000,000 Tsh</div>
                        @error('price_tsh')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Stock (FR6) -->
                    <div class="form-group flex-1">
                        <label for="stock_quantity" class="form-label required">Stock Quantity</label>
                        <input 
                            type="number" 
                            id="stock_quantity" 
                            name="stock_quantity" 
                            class="form-input @error('stock_quantity') error @enderror"
                            value="{{ old('stock_quantity') }}"
                            placeholder="10"
                            required
                            min="0"
                            max="10000"
                        >
                        <div class="form-help">Available items in inventory</div>
                        @error('stock_quantity')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Right Column - Images & Additional Details -->
            <div class="form-section">
                <div class="section-header">
                    <h2 class="section-title">Product Images</h2>
                    <p class="section-description">Upload high-quality photos showcasing your craftsmanship</p>
                </div>

                <!-- Product Images Upload -->
                <div class="form-group">
                    <label for="images" class="form-label required">Product Photos</label>
                    <div class="image-upload-area" onclick="document.getElementById('images').click()">
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21,15 16,10 5,21"></polyline>
                            </svg>
                            <h3>Upload Product Images</h3>
                            <p>Click to select or drag and drop images</p>
                            <div class="upload-requirements">
                                <span>• 1-5 images required</span>
                                <span>• JPG, PNG, WEBP formats</span>
                                <span>• Max 2MB per image</span>
                            </div>
                        </div>
                        <div class="image-preview-grid" id="imagePreviewGrid" style="display: none;">
                            <!-- Image previews will be inserted here -->
                        </div>
                    </div>
                    <input 
                        type="file" 
                        id="images" 
                        name="images[]" 
                        class="file-input @error('images') error @enderror @error('images.*') error @enderror"
                        multiple 
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        required
                        style="display: none;"
                        onchange="handleImageSelection(this)"
                    >
                    @error('images')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    @error('images.*')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Additional Product Details -->
                <div class="section-header">
                    <h2 class="section-title">Additional Details</h2>
                    <p class="section-description">Optional information to help customers</p>
                </div>

                <!-- Weight & Dimensions Row -->
                <div class="form-row">
                    <div class="form-group flex-1">
                        <label for="weight_kg" class="form-label">Weight (kg)</label>
                        <input 
                            type="number" 
                            id="weight_kg" 
                            name="weight_kg" 
                            class="form-input @error('weight_kg') error @enderror"
                            value="{{ old('weight_kg') }}"
                            placeholder="0.5"
                            min="0.1"
                            max="1000"
                            step="0.1"
                        >
                        @error('weight_kg')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group flex-1">
                        <label for="dimensions" class="form-label">Dimensions</label>
                        <input 
                            type="text" 
                            id="dimensions" 
                            name="dimensions" 
                            class="form-input @error('dimensions') error @enderror"
                            value="{{ old('dimensions') }}"
                            placeholder="e.g., 30cm x 20cm x 5cm"
                            maxlength="100"
                        >
                        @error('dimensions')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Materials -->
                <div class="form-group">
                    <label for="materials" class="form-label">Materials Used</label>
                    <input 
                        type="text" 
                        id="materials" 
                        name="materials" 
                        class="form-input @error('materials') error @enderror"
                        value="{{ old('materials') }}"
                        placeholder="e.g., Cotton, Natural Dyes, Sisal Fiber"
                        maxlength="500"
                    >
                    @error('materials')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Care Instructions -->
                <div class="form-group">
                    <label for="care_instructions" class="form-label">Care Instructions</label>
                    <textarea 
                        id="care_instructions" 
                        name="care_instructions" 
                        class="form-textarea @error('care_instructions') error @enderror"
                        placeholder="How should customers care for this product? e.g., Hand wash only, air dry, avoid direct sunlight..."
                        rows="3"
                    >{{ old('care_instructions') }}</textarea>
                    @error('care_instructions')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Featured Product -->
                <div class="form-group">
                    <div class="checkbox-group">
                        <input 
                            type="checkbox" 
                            id="is_featured" 
                            name="is_featured" 
                            value="1"
                            class="form-checkbox"
                            {{ old('is_featured') ? 'checked' : '' }}
                        >
                        <label for="is_featured" class="checkbox-label">
                            <span class="checkbox-text">Feature this product</span>
                            <span class="checkbox-help">Featured products appear prominently on the homepage</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('seller.products.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary-gradient">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="20,6 9,17 4,12"></polyline>
                </svg>
                Create Product
            </button>
        </div>
    </form>
</div>

<style>
/* Product Creation Form Styles */
.product-create-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
    background: #FAF0E6;
    min-height: 100vh;
}

.page-header {
    background: white;
    padding: 32px;
    border-radius: 12px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
}

.page-title {
    font-size: 32px;
    font-weight: 700;
    color: #8B4513;
    margin: 0 0 8px 0;
    font-family: 'Merriweather', serif;
}

.page-subtitle {
    color: #654321;
    font-size: 16px;
    margin: 0 0 20px 0;
    opacity: 0.8;
}

.header-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.breadcrumb-link {
    color: #E2725B;
    text-decoration: none;
    font-weight: 500;
}

.breadcrumb-link:hover {
    color: #d86451;
}

.breadcrumb-separator {
    color: #A0522D;
    opacity: 0.6;
}

.breadcrumb-current {
    color: #654321;
    font-weight: 500;
}

/* Alert Messages */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-icon {
    width: 20px;
    height: 20px;
    stroke-width: 2;
    flex-shrink: 0;
    margin-top: 2px;
}

.error-list {
    margin: 8px 0 0 0;
    padding-left: 20px;
}

.error-list li {
    margin-bottom: 4px;
}

/* Form Styles */
.product-form {
    background: white;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 2px 8px rgba(139, 69, 19, 0.08);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 32px;
}

.form-section {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.section-header {
    border-bottom: 2px solid #F5F5DC;
    padding-bottom: 16px;
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #8B4513;
    margin: 0 0 4px 0;
}

.section-description {
    color: #654321;
    font-size: 14px;
    margin: 0;
    opacity: 0.8;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-row {
    display: flex;
    gap: 16px;
}

.flex-1 {
    flex: 1;
}

.form-label {
    font-weight: 600;
    color: #654321;
    font-size: 14px;
}

.form-label.required::after {
    content: ' *';
    color: #DC143C;
}

.form-input,
.form-textarea,
.form-select {
    padding: 12px 16px;
    border: 2px solid #E5E5DC;
    border-radius: 8px;
    font-family: inherit;
    font-size: 14px;
    color: #36454F;
    background: white;
    transition: all 0.2s ease;
}

.form-input:focus,
.form-textarea:focus,
.form-select:focus {
    outline: none;
    border-color: #8B4513;
    box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
}

.form-input.error,
.form-textarea.error,
.form-select.error {
    border-color: #DC143C;
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.form-help {
    font-size: 12px;
    color: #A0522D;
    opacity: 0.8;
}

.form-error {
    font-size: 12px;
    color: #DC143C;
    font-weight: 500;
}

/* Price Input Styling (FR13) */
.price-input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.price-input {
    padding-right: 50px !important;
}

.price-suffix {
    position: absolute;
    right: 16px;
    font-weight: 600;
    color: #8B4513;
    font-size: 14px;
    pointer-events: none;
}

/* Image Upload Area */
.image-upload-area {
    border: 3px dashed #D2B48C;
    border-radius: 12px;
    padding: 32px;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
    background: #F5F5DC;
}

.image-upload-area:hover {
    border-color: #8B4513;
    background: #F0F0E6;
}

.upload-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.upload-icon {
    width: 48px;
    height: 48px;
    color: #A0522D;
    stroke-width: 1.5;
}

.upload-placeholder h3 {
    font-size: 18px;
    font-weight: 600;
    color: #654321;
    margin: 0;
}

.upload-placeholder p {
    font-size: 14px;
    color: #A0522D;
    margin: 0;
    opacity: 0.8;
}

.upload-requirements {
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
    color: #A0522D;
    opacity: 0.7;
}

/* Image Preview Grid */
.image-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 12px;
    padding: 20px;
}

.image-preview-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    background: #f8f8f8;
}

.preview-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-image {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 24px;
    height: 24px;
    background: rgba(220, 20, 60, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

.remove-image:hover {
    background: #DC143C;
}

/* Checkbox Styling */
.checkbox-group {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: #F5F5DC;
    border-radius: 8px;
}

.form-checkbox {
    width: 18px;
    height: 18px;
    margin: 0;
    accent-color: #8B4513;
}

.checkbox-label {
    display: flex;
    flex-direction: column;
    gap: 4px;
    cursor: pointer;
}

.checkbox-text {
    font-weight: 500;
    color: #654321;
}

.checkbox-help {
    font-size: 12px;
    color: #A0522D;
    opacity: 0.8;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 16px;
    padding-top: 24px;
    border-top: 2px solid #F5F5DC;
}

.btn-secondary {
    padding: 12px 24px;
    background: transparent;
    color: #654321;
    border: 2px solid #D2B48C;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}

.btn-secondary:hover {
    background: #D2B48C;
    color: white;
}

.btn-primary-gradient {
    background: linear-gradient(135deg, #E2725B, #d86451);
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    box-shadow: 0 2px 8px rgba(226, 114, 91, 0.25);
    border: none;
    cursor: pointer;
    font-family: inherit;
    font-size: 14px;
}

.btn-primary-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(226, 114, 91, 0.35);
    color: white;
}

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

/* Responsive Design */
@media (max-width: 968px) {
    .form-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}

@media (max-width: 768px) {
    .product-create-container {
        padding: 16px;
    }
    
    .page-header {
        padding: 24px;
    }
    
    .product-form {
        padding: 24px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 12px;
    }
    
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .btn-secondary,
    .btn-primary-gradient {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
function handleImageSelection(input) {
    const files = Array.from(input.files);
    const previewGrid = document.getElementById('imagePreviewGrid');
    const placeholder = document.getElementById('uploadPlaceholder');
    
    if (files.length > 0) {
        placeholder.style.display = 'none';
        previewGrid.style.display = 'grid';
        previewGrid.innerHTML = '';
        
        files.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'image-preview-item';
                    previewItem.innerHTML = `
                        <img src="${e.target.result}" alt="Preview ${index + 1}" class="preview-image">
                        <button type="button" class="remove-image" onclick="removeImage(${index})" title="Remove image">×</button>
                    `;
                    previewGrid.appendChild(previewItem);
                };
                reader.readAsDataURL(file);
            }
        });
    } else {
        placeholder.style.display = 'flex';
        previewGrid.style.display = 'none';
    }
}

function removeImage(indexToRemove) {
    const fileInput = document.getElementById('images');
    const dt = new DataTransfer();
    
    Array.from(fileInput.files).forEach((file, index) => {
        if (index !== indexToRemove) {
            dt.items.add(file);
        }
    });
    
    fileInput.files = dt.files;
    handleImageSelection(fileInput);
}

// Drag and drop functionality
const uploadArea = document.querySelector('.image-upload-area');

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#8B4513';
    uploadArea.style.background = '#F0F0E6';
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#D2B48C';
    uploadArea.style.background = '#F5F5DC';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#D2B48C';
    uploadArea.style.background = '#F5F5DC';
    
    const files = e.dataTransfer.files;
    const fileInput = document.getElementById('images');
    fileInput.files = files;
    handleImageSelection(fileInput);
});

// Price formatting
const priceInput = document.getElementById('price_tsh');
priceInput.addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^\d]/g, '');
    if (value) {
        // Add thousand separators for display feedback
        const formatted = parseInt(value).toLocaleString();
        // We don't actually format the input to avoid cursor issues
    }
});
</script>
@endsection