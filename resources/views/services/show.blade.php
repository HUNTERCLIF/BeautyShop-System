@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Service Details</h4>
                <a href="{{ route('services.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" 
                             class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                    <div class="col-md-8">
                        <h3>{{ $service->name }}</h3>
                        <p class="text-muted">{{ $service->description }}</p>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong>Price:</strong> KES {{ number_format($service->price, 2) }}</p>
                                <p><strong>Duration:</strong> {{ $service->duration_minutes }} minutes</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Products Cost:</strong> KES {{ number_format($service->total_products_cost, 2) }}</p>
                                <p><strong>Profit Margin:</strong> <span class="badge bg-success">{{ number_format($service->profit_margin, 1) }}%</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <h5>Products Used</h5>
                @if($service->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity Used</th>
                                    <th>Unit Cost</th>
                                    <th>Total Cost</th>
                                    <th>Current Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service->products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                                 class="img-thumbnail me-2" style="width: 40px; height: 40px;">
                                            {{ $product->name }}
                                        </div>
                                    </td>
                                    <td>{{ $product->pivot->quantity_used }}</td>
                                    <td>KES {{ number_format($product->price, 2) }}</td>
                                    <td>KES {{ number_format($product->pivot->quantity_used * $product->price, 2) }}</td>
                                    <td>
                                        <span class="badge {{ $product->stock_status == 'low-stock' ? 'bg-warning' : ($product->stock_status == 'out-of-stock' ? 'bg-danger' : 'bg-success') }}">
                                            {{ $product->quantity }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No products are associated with this service.
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('services.edit', $service) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit"></i> Edit Service
                </a>
                
                @if($service->is_active)
                <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-grid">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to deactivate this service?')">
                        <i class="fas fa-times"></i> Deactivate Service
                    </button>
                </form>
                @endif
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Service Analytics</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Appointments:</strong> {{ $service->appointments->count() }}</p>
                <p><strong>Service Revenue:</strong> KES {{ number_format($service->appointments->sum('total_amount'), 2) }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-danger' }}">
                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection