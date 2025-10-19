@extends('layouts.app')

@section('page-title', $client->name)
@section('page-subtitle', 'Client Details & Appointment History')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Client Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-lg bg-soft-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                        <i class="fas fa-user text-primary fa-2x"></i>
                    </div>
                    <h4 class="text-primary mb-1">{{ $client->name }}</h4>
                </div>
                
                <div class="info-list">
                    <div class="info-item d-flex align-items-center mb-3">
                        <div class="info-icon bg-soft-primary rounded-circle me-3">
                            <i class="fas fa-phone text-primary"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Phone</small>
                            <strong>{{ $client->phone }}</strong>
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center mb-3">
                        <div class="info-icon bg-soft-success rounded-circle me-3">
                            <i class="fas fa-calendar-check text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Total Visits</small>
                            <strong class="text-success">{{ $client->appointments->count() }}</strong>
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center">
                        <div class="info-icon bg-soft-info rounded-circle me-3">
                            <i class="fas fa-star text-info"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Client Since</small>
                            <strong>
                                @if($client->appointments->first())
                                    {{ $client->appointments->first()->created_at->format('M d, Y') }}
                                @else
                                    Recently
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Appointment History</h5>
                    <span class="badge bg-soft-primary text-primary">
                        {{ $appointments->count() }} Appointments
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if($appointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Receipt</th>
                                    <th>Services</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                <tr>
                                    <td>
                                        <strong>{{ $appointment->created_at->format('M d, Y') }}</strong>
                                        <div class="small text-muted">
                                            {{ $appointment->created_at->format('h:i A') }}
                                        </div>
                                    </td>
                                    <td>
                                        <code class="text-primary">{{ $appointment->receipt_number }}</code>
                                    </td>
                                    <td>
                                        <div class="service-tags">
                                            @foreach(json_decode($appointment->services) as $service)
                                            <span class="badge bg-soft-info text-info mb-1">
                                                {{ $service->name }}
                                            </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-success">KES {{ number_format($appointment->total_amount, 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge {{ $appointment->status == 'completed' ? 'bg-soft-success text-success' : 'bg-soft-warning text-warning' }}">
                                            <i class="fas {{ $appointment->status == 'completed' ? 'fa-check-circle' : 'fa-clock' }} me-1"></i>
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Appointment History</h5>
                        <p class="text-muted">This client hasn't made any appointments yet.</p>
                    </div>
                @endif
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

.bg-soft-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.avatar-lg {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.info-list {
    padding: 0;
}

.info-item {
    padding: 8px 0;
}

.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.text-primary {
    color: var(--ocean-blue) !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(248, 215, 218, 0.2);
}

.badge {
    font-size: 0.75rem;
    padding: 6px 10px;
    border-radius: 12px;
    font-weight: 500;
}

.service-tags .badge {
    display: inline-block;
    margin: 1px;
    font-size: 0.7rem;
}

.table th {
    font-weight: 600;
    color: var(--deep-blue);
    border-bottom: 2px solid var(--soft-pink);
}

code {
    font-size: 0.8rem;
    background: rgba(74, 141, 183, 0.1);
    padding: 2px 6px;
    border-radius: 4px;
    color: var(--ocean-blue);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
@endsection