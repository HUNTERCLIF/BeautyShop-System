@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-danger">
        <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
    </h2>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Inventory</a>
</div>

@if($lowStockProducts->count() > 0)
<div class="card border-danger">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">
            <i class="fas fa-exclamation-circle"></i> 
            {{ $lowStockProducts->count() }} Product(s) Need Restocking
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($lowStockProducts as $product)
            <div class="col-md-4 mb-3">
                <div class="card h-100 border-danger">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                     class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <h6 class="card-title">{{ $product->name }}</h6>
                                <p class="card-text mb-1">
                                    <strong>Current Stock:</strong> 
                                    <span class="text-danger fw-bold">{{ $product->quantity }}</span>
                                </p>
                                <p class="card-text mb-1">
                                    <strong>Reorder Level:</strong> {{ $product->reorder_level }}
                                </p>
                                <p class="card-text">
                                    <strong>Category:</strong> 
                                    <span class="badge bg-secondary">{{ $product->category }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Update Stock
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@else
<div class="alert alert-success">
    <h4><i class="fas fa-check-circle"></i> All products are sufficiently stocked!</h4>
    <p class="mb-0">No products are below their reorder levels.</p>
</div>
@endif
@endsection