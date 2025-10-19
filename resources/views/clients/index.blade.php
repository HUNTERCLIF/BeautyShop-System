@extends('layouts.app')

@section('page-title', 'Clients')
@section('page-subtitle', 'Manage your beauty salon clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Clients</h2>
        <p class="text-muted mb-0">Manage and view your beauty salon clients</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Client Directory</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" action="{{ route('clients.index') }}" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search clients..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($clients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Contact</th>
                            <th>Appointments</th>
                            <th>Last Visit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-primary rounded-circle me-3 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user text-primary fa-sm"></i>
                                    </div>
                                    <div>
                                        <strong class="text-primary">{{ $client->name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-muted">
                                    <i class="fas fa-phone me-2 text-primary"></i>
                                    <span>{{ $client->phone }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-soft-info text-info">
                                    <i class="fas fa-calendar me-1"></i>{{ $client->appointments_count }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">
                                    {{ $client->appointments->last() ? $client->appointments->last()->created_at->format('M d, Y') : 'Never' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-soft-info" data-bs-toggle="tooltip" title="View Client History">
                                    <i class="fas fa-history me-1"></i> History
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-users fa-4x text-muted mb-4"></i>
                    <h4>No Clients Found</h4>
                    <p class="text-muted mb-4">No clients have been registered yet.</p>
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

.bg-soft-primary {
    background-color: rgba(74, 141, 183, 0.1) !important;
}

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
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

.avatar-sm {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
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