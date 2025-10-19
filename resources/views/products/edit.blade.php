@extends('layouts.app')

@section('page-title', 'Edit Product')
@section('page-subtitle', 'Update product information and inventory')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Product</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Products
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <!-- Product Basic Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Product Information</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Product Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-tag text-primary"></i>
                                    </span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label fw-bold">Category *</label>
                                <select class="form-control form-select @error('category') is-invalid @enderror" 
                                        id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" 
                                            {{ old('category', $product->category) == $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Inventory & Pricing -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="quantity" class="form-label fw-bold">Quantity *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-boxes text-primary"></i>
                                    </span>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                           id="quantity" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="0" required>
                                </div>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="reorder_level" class="form-label fw-bold">Reorder Level *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-bell text-primary"></i>
                                    </span>
                                    <input type="number" class="form-control @error('reorder_level') is-invalid @enderror" 
                                           id="reorder_level" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level) }}" min="1" required>
                                </div>
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Alert when stock reaches this level
                                </div>
                                @error('reorder_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold">Price (KES) *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <span class="fw-bold text-primary">KES</span>
                                    </span>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required>
                                </div>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Product Image -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Product Image</label>
                        
                        @if($product->image)
                        <div class="mb-3 text-center">
                            <p class="fw-bold text-primary mb-2">Current Image:</p>
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                 class="img-thumbnail rounded" style="max-width: 200px; max-height: 200px; border: 3px solid var(--soft-pink);">
                        </div>
                        @endif
                        
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB
                        </div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <div class="mt-3 text-center">
                            <p class="fw-bold text-primary mb-2">New Image Preview:</p>
                            <img id="image-preview" src="#" alt="Image preview" 
                                 class="img-thumbnail d-none rounded" style="max-width: 200px; max-height: 200px; border: 3px solid var(--ocean-blue);">
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <a href="{{ route('products.index') }}" class="btn btn-lg btn-outline-secondary me-md-3">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary">
                            <i class="fas fa-save me-2"></i> Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, var(--ocean-blue), var(--deep-blue)) !important;
}

.bg-soft-primary {
    background-color: rgba(74, 141, 183, 0.1) !important;
}

.input-group-text {
    border-right: none;
}

.form-control, .form-select {
    border-radius: 0 6px 6px 0;
    border-left: none;
}

.form-control:focus, .form-select:focus {
    border-color: #ced4da;
    box-shadow: none;
}

.form-control:focus, .form-select:focus {
    border-color: var(--ocean-blue);
    box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
}

.btn-lg {
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: 600;
}

.card-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.text-primary {
    color: var(--ocean-blue) !important;
}

.img-thumbnail {
    transition: all 0.3s ease;
}

.img-thumbnail:hover {
    transform: scale(1.05);
}

.form-label {
    color: var(--deep-blue);
}

.invalid-feedback {
    font-weight: 500;
}

.border-top {
    border-color: var(--soft-pink) !important;
}
</style>
@endsection

@section('scripts')
<script>
document.getElementById('image').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    const file = e.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('d-none');
    }
});
</script>
@endsection