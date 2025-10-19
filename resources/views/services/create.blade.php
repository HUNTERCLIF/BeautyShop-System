@extends('layouts.app')

@section('page-title', 'Add Beauty Service')
@section('page-subtitle', 'Create a new luxury beauty service')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-spa me-2"></i>Add New Beauty Service</h4>
                    <a href="{{ route('services.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Services
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Service Basic Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Service Information</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Service Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-spa text-primary"></i>
                                    </span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required 
                                           placeholder="Enter service name">
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold">Price (KES) *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <span class="fw-bold text-primary">KES</span>
                                    </span>
                                    <input type="number" name="price" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price') }}" required 
                                           placeholder="0.00">
                                </div>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Duration and Image -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="duration_minutes" class="form-label fw-bold">Duration (minutes) *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-clock text-primary"></i>
                                    </span>
                                    <input type="number" name="duration_minutes" class="form-control @error('duration_minutes') is-invalid @enderror" 
                                           value="{{ old('duration_minutes', 60) }}" min="1" required>
                                </div>
                                @error('duration_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label fw-bold">Service Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB
                                </div>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                <div class="mt-3 text-center">
                                    <img id="image-preview" src="#" alt="Image preview" 
                                         class="img-thumbnail d-none rounded" style="max-width: 200px; max-height: 200px; border: 3px solid var(--soft-pink);">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Service Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3" placeholder="Describe the service features and benefits...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Products Used Section -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-boxes me-2"></i>Products Used in this Service
                        </label>
                        <div class="alert alert-info bg-soft-info border-0 mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Select products and quantities used when performing this service. Products will be automatically deducted from inventory.
                        </div>
                        
                        <div id="products-container">
                            <div class="product-row row mb-3">
                                <div class="col-md-5">
                                    <select name="products[]" class="form-control product-select">
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-stock="{{ $product->quantity }}">
                                                {{ $product->name }} (Stock: {{ $product->quantity }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-soft-primary">
                                            <i class="fas fa-hashtag text-primary"></i>
                                        </span>
                                        <input type="number" name="quantities[]" class="form-control quantity-input" 
                                               min="1" value="1" placeholder="Quantity">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-danger remove-product w-100" disabled>
                                        <i class="fas fa-times me-1"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" id="add-product" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-1"></i> Add Another Product
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <a href="{{ route('services.index') }}" class="btn btn-lg btn-outline-secondary me-md-3">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary">
                            <i class="fas fa-save me-2"></i> Save Service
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

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.input-group-text {
    border-right: none;
}

.form-control {
    border-radius: 0 6px 6px 0;
    border-left: none;
}

.form-control:focus {
    border-color: #ced4da;
    box-shadow: none;
}

.form-control:focus {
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

.alert {
    border-radius: 8px;
    border: none;
}

.product-row {
    padding: 15px;
    background: rgba(248, 215, 218, 0.1);
    border-radius: 8px;
    border: 1px solid rgba(0, 0, 0, 0.05);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview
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

    // Add product row
    document.getElementById('add-product').addEventListener('click', function() {
        const container = document.getElementById('products-container');
        const newRow = container.firstElementChild.cloneNode(true);
        
        // Clear values
        newRow.querySelector('.product-select').value = '';
        newRow.querySelector('.quantity-input').value = '1';
        newRow.querySelector('.remove-product').disabled = false;
        
        container.appendChild(newRow);
        updateRemoveButtons();
    });

    // Update remove buttons state
    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.product-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-product');
            removeBtn.disabled = rows.length === 1;
        });
    }

    // Remove product row
    document.getElementById('products-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-product') || 
            e.target.parentElement.classList.contains('remove-product')) {
            const row = e.target.closest('.product-row');
            if (document.querySelectorAll('.product-row').length > 1) {
                row.remove();
                updateRemoveButtons();
            }
        }
    });

    // Check stock when product is selected
    document.getElementById('products-container').addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const stock = selectedOption.dataset.stock || 0;
            const quantityInput = e.target.closest('.product-row').querySelector('.quantity-input');
            
            if (stock > 0) {
                quantityInput.max = stock;
                if (quantityInput.value > stock) {
                    quantityInput.value = stock;
                }
            }
        }
    });

    updateRemoveButtons();
});
</script>
@endsection