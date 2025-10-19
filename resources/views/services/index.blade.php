@extends('layouts.app')

@section('page-title', 'Beauty Services')
@section('page-subtitle', 'Manage your luxury beauty services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Beauty Services</h2>
        <p class="text-muted mb-0">Manage your premium beauty treatments and services</p>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add Service
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="fas fa-spa me-2"></i>Service Catalog</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" action="{{ route('services.index') }}" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search services..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($services->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Products Used</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" 
                                             class="rounded" style="width: 60px; height: 60px; object-fit: cover; border: 3px solid var(--soft-pink);">
                                    </div>
                                    <div>
                                        <strong class="text-primary">{{ $service->name }}</strong>
                                        @if($service->description)
                                        <div class="small text-muted mt-1">
                                            {{ Str::limit($service->description, 50) }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong class="text-success">KES {{ number_format($service->price, 2) }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="fas fa-clock me-1 text-primary"></i>{{ $service->duration_minutes }} mins
                                </span>
                            </td>
                            <td>
                                @if($service->products->count() > 0)
                                    <div class="product-tags">
                                        @foreach($service->products as $product)
                                            <span class="badge bg-soft-info text-info mb-1">
                                                {{ $product->name }} ({{ $product->pivot->quantity_used }})
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">No products</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $service->is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                    <i class="fas {{ $service->is_active ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-soft-info" data-bs-toggle="tooltip" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-soft-warning" data-bs-toggle="tooltip" title="Edit Service">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($service->is_active)
                                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger" data-bs-toggle="tooltip" title="Deactivate Service" 
                                                onclick="return confirm('Are you sure you want to deactivate this service?')">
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
                    <i class="fas fa-spa fa-4x text-muted mb-4"></i>
                    <h4>No Services Found</h4>
                    <p class="text-muted mb-4">You haven't created any beauty services yet.</p>
                    <a href="{{ route('services.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Service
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

.btn-soft-info {
    background-color: rgba(23, 162, 184, 0.1);
    border: 1px solid rgba(23, 162, 184, 0.2);
    color: #17a2b8;
}

.btn-soft-info:hover {
    background-color: #17a2b8;
    color: white;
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

.product-tags .badge {
    display: inline-block;
    margin: 2px;
    font-size: 0.7rem;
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
</style>
@endsection