@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Product Details</h4>
                <div>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                             class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <h3>{{ $product->name }}</h3>
                        <p class="text-muted">{{ $product->category }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h5>Product Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Price:</th>
                                        <td>KES {{ number_format($product->price, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Quantity:</th>
                                        <td>
                                            <span class="{{ $product->quantity <= $product->reorder_level ? 'text-danger fw-bold' : 'text-success' }}">
                                                {{ $product->quantity }}
                                                @if($product->quantity <= $product->reorder_level)
                                                <i class="fas fa-exclamation-triangle text-danger"></i>
                                                @endif
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Reorder Level:</th>
                                        <td>{{ $product->reorder_level }}</td>
                                    </tr>
                                    <tr>
                                        <th>Stock Status:</th>
                                        <td>
                                            @if($product->stock_status == 'out-of-stock')
                                                <span class="badge bg-danger">Out of Stock</span>
                                            @elseif($product->stock_status == 'low-stock')
                                                <span class="badge bg-warning">Low Stock</span>
                                            @else
                                                <span class="badge bg-success">In Stock</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">
                                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($product->quantity <= $product->reorder_level)
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Low Stock Alert!</strong> This product needs to be restocked soon.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning mb-2">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>
                    
                    @if($product->is_active)
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-grid">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to deactivate this product?')">
                            <i class="fas fa-times"></i> Deactivate Product
                        </button>
                    </form>
                    @else
                    <form action="{{ route('products.activate', $product) }}" method="POST" class="d-grid">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Activate Product
                        </button>
                    </form>
                    @endif
                    
                    <a href="{{ route('products.low-stock') }}" class="btn btn-info mt-2">
                        <i class="fas fa-list"></i> View Low Stock
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Inventory Summary</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h1 class="{{ $product->quantity <= $product->reorder_level ? 'text-danger' : 'text-success' }}">
                        {{ $product->quantity }}
                    </h1>
                    <p class="text-muted">Units in Stock</p>
                    
                    <div class="progress mb-3" style="height: 20px;">
                        @php
                            $percentage = min(100, ($product->quantity / max($product->reorder_level * 3, 1)) * 100);
                            $color = $product->quantity <= $product->reorder_level ? 'bg-danger' : 
                                    ($percentage < 50 ? 'bg-warning' : 'bg-success');
                        @endphp
                        <div class="progress-bar {{ $color }}" role="progressbar" 
                             style="width: {{ $percentage }}%" 
                             aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                            {{ round($percentage) }}%
                        </div>
                    </div>
                    
                    <small class="text-muted">
                        @if($product->quantity == 0)
                            Out of stock
                        @elseif($product->quantity <= $product->reorder_level)
                            Critical level - reorder immediately
                        @elseif($product->quantity <= $product->reorder_level * 2)
                            Low stock - consider reordering
                        @else
                            Well stocked
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.table-borderless td, .table-borderless th {
    border: none;
    padding: 8px 0;
}
</style>
@endsection