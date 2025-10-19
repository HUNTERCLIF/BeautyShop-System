@extends('layouts.app')

@section('page-title', 'Appointments')
@section('page-subtitle', 'Manage your beauty appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">All Appointments</h2>
        <p class="text-muted mb-0">Manage and track all beauty appointments</p>
    </div>
    <div>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> New Appointment
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Appointment List</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" action="{{ route('appointments.index') }}" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by receipt or client..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($appointments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Receipt No.</th>
                            <th>Client</th>
                            <th>Phone</th>
                            <th>Services</th>
                            <th>Amount</th>
                            <th>Beauty Expert</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $appointment)
                        <tr>
                            <td>
                                <strong class="text-primary">{{ $appointment->receipt_number }}</strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-primary rounded me-3">
                                        <i class="fas fa-user fa-sm text-primary p-2"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $appointment->client->name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $appointment->client->phone }}</span>
                            </td>
                            <td>
                                <div class="service-tags">
                                    @foreach($appointment->formatted_services as $service)
                                        <span class="badge bg-soft-primary text-primary mb-1">{{ $service->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <strong class="text-success">KES {{ number_format($appointment->total_amount, 2) }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-soft-info text-info">
                                    <i class="fas fa-user-tie me-1"></i>{{ $appointment->employee->name }}
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($appointment->status == 'completed') bg-soft-success text-success
                                    @elseif($appointment->status == 'pending') bg-soft-warning text-warning
                                    @else bg-soft-secondary text-secondary @endif">
                                    <i class="fas 
                                        @if($appointment->status == 'completed') fa-check-circle
                                        @elseif($appointment->status == 'pending') fa-clock
                                        @else fa-times-circle @endif me-1">
                                    </i>
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $appointment->created_at->format('M d, Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-soft-info" title="View Details" data-bs-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($appointment->status === 'pending')
                                    <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger" title="Delete" data-bs-toggle="tooltip" onclick="return confirm('Are you sure you want to delete this appointment?')">
                                            <i class="fas fa-trash"></i>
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
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Showing {{ $appointments->firstItem() }} to {{ $appointments->lastItem() }} of {{ $appointments->total() }} entries
                </div>
                <div>
                    {{ $appointments->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
                    <h4>No Appointments Found</h4>
                    <p class="text-muted mb-4">No appointments have been created yet. Start by creating your first beauty appointment.</p>
                    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Appointment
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
    .avatar-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .bg-soft-primary {
        background-color: rgba(74, 141, 183, 0.1) !important;
    }
    
    .bg-soft-success {
        background-color: rgba(40, 167, 69, 0.1) !important;
    }
    
    .bg-soft-warning {
        background-color: rgba(255, 193, 7, 0.1) !important;
    }
    
    .bg-soft-info {
        background-color: rgba(23, 162, 184, 0.1) !important;
    }
    
    .bg-soft-secondary {
        background-color: rgba(108, 117, 125, 0.1) !important;
    }
    
    .bg-soft-danger {
        background-color: rgba(220, 53, 69, 0.1) !important;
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
    
    .btn-soft-danger {
        background-color: rgba(220, 53, 69, 0.1);
        border: 1px solid rgba(220, 53, 69, 0.2);
        color: #dc3545;
    }
    
    .btn-soft-danger:hover {
        background-color: #dc3545;
        color: white;
    }
    
    .service-tags {
        max-width: 200px;
    }
    
    .service-tags .badge {
        font-size: 0.7rem;
        padding: 4px 8px;
        margin: 1px;
    }
    
    .empty-state {
        max-width: 400px;
        margin: 0 auto;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(248, 215, 218, 0.2);
        cursor: pointer;
    }
    
    .card-header {
        background: linear-gradient(135deg, var(--soft-pink), white);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
</style>
@endsection