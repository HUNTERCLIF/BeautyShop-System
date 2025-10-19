{{-- Add this in the quick actions section --}}
@if($appointment->status === 'pending')
<div class="card mt-4">
    <div class="card-header">
        <h5>Products Required</h5>
    </div>
    <div class="card-body">
        @if(!empty($productsUsed))
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity Required</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productsUsed as $product)
                        <tr>
                            <td>{{ $product['name'] }}</td>
                            <td>{{ $product['quantity'] }}</td>
                            <td>{{ $product['current_stock'] }}</td>
                            <td>
                                <span class="badge {{ $product['has_sufficient_stock'] ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product['has_sufficient_stock'] ? 'Available' : 'Insufficient' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if(collect($productsUsed)->every('has_sufficient_stock'))
            <form action="{{ route('appointments.complete', $appointment) }}" method="POST" class="d-grid">
                @csrf
                <button type="submit" class="btn btn-success" 
                        onclick="return confirm('Complete this appointment? This will deduct product quantities from inventory.')">
                    <i class="fas fa-check-circle"></i> Complete Appointment & Deduct Products
                </button>
            </form>
            @else
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                Cannot complete appointment due to insufficient product stock.
            </div>
            @endif
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No products required for this appointment.
            </div>
        @endif
    </div>
</div>
@endif