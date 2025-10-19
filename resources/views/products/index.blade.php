@extends('layouts.app')

@section('page-title', 'Products Inventory')
@section('page-subtitle', 'Manage your beauty products and inventory')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Products Inventory</h2>
        <p class="text-muted mb-0">Manage your beauty products stock and pricing</p>
    </div>
    <div>
        <a href="{{ route('products.low-stock') }}" class="btn btn-warning me-2">
            <i class="fas fa-exclamation-triangle me-2"></i> Low Stock Alert
        </a>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Add Product
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Product Catalog</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" action="{{ route('products.index') }}" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Stock Level</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover; border: 3px solid var(--soft-pink);">
                                    </div>
                                    <div>
                                        <strong class="text-primary">{{ $product->name }}</strong>
                                        @if($product->description)
                                        <div class="small text-muted mt-1">
                                            {{ Str::limit($product->description, 40) }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-soft-info text-info">
                                    {{ $product->category }}
                                </span>
                            </td>
                            <td>
                                <div class="stock-level">
                                    <span class="{{ $product->quantity <= $product->reorder_level ? 'text-danger fw-bold' : 'text-success' }}">
                                        {{ $product->quantity }} units
                                    </span>
                                    @if($product->quantity <= $product->reorder_level)
                                    <div class="low-stock-warning">
                                        <i class="fas fa-exclamation-triangle text-danger me-1"></i>
                                        <small class="text-danger">Low stock</small>
                                    </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <strong class="text-success">KES {{ number_format($product->price, 2) }}</strong>
                            </td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                    <i class="fas {{ $product->is_active ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-soft-warning" data-bs-toggle="tooltip" title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($product->is_active)
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger" data-bs-toggle="tooltip" title="Deactivate Product" 
                                                onclick="return confirm('Are you sure you want to deactivate this product?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
                    <h4>No Products Found</h4>
                    <p class="text-muted mb-4">No products have been added to inventory yet.</p>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add First Product
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    // Add hover effects to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
            this.style.transition = 'transform 0.2s ease';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
});
</script>

<style>
.card-header {
    background: linear-gradient(135deg, var(--soft-pink), white);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
    background-color: rgba(248, 215, 218, 0.2);
}

.text-primary {
    color: var(--ocean-blue) !important;
}

.bg-soft-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-soft-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.btn-soft-warning {
    background-color: rgba(255, 193, 7, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.2);
    color: #ffc107;
}

.btn-soft-warning:hover {
    background-color: #ffc107;
    color: #000;
}

.btn-soft-danger {
    background-color: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.2);
    color: #dc3545;
}

.btn-soft-danger:hover {
    background-color: #dc3545;
    color: white;
}

.empty-state {
    max-width: 400px;
    margin: 0 auto;
}

.badge {
    font-size: 0.75rem;
    padding: 6px 10px;
    border-radius: 12px;
    font-weight: 500;
}

.btn-group .btn {
    margin-right: 4px;
    border-radius: 6px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.input-group .form-control {
    border-radius: 8px 0 0 8px;
}

.input-group .btn {
    border-radius: 0 8px 8px 0;
}

.table th {
    font-weight: 600;
    color: var(--deep-blue);
    border-bottom: 2px solid var(--soft-pink);
}

.stock-level {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.low-stock-warning {
    display: flex;
    align-items: center;
    margin-top: 2px;
}

.low-stock-warning small {
    font-size: 0.7rem;
}
</style>
@endsection