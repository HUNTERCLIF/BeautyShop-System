@extends('layouts.app')

@section('page-title', 'Beauty Experts')
@section('page-subtitle', 'Manage your team of beauty professionals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Beauty Experts</h2>
        <p class="text-muted mb-0">Manage your team of professional beauty specialists</p>
    </div>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i> Add Beauty Expert
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Expert Team</h5>
    </div>
    <div class="card-body">
        @if($employees->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Expert</th>
                            <th>Contact</th>
                            <th>National ID</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" 
                                             class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    </div>
                                    <div>
                                        <strong class="text-primary">{{ $employee->name }}</strong>
                                        <div class="small text-muted">
                                            {{ $employee->role }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-muted">
                                    <div class="mb-1">
                                        <i class="fas fa-envelope me-2 text-primary"></i>
                                        <small>{{ $employee->email }}</small>
                                    </div>
                                    <div>
                                        <i class="fas fa-phone me-2 text-primary"></i>
                                        <small>{{ $employee->phone }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $employee->national_id }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $employee->role }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $employee->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $employee->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($employee->is_active)
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to deactivate {{ $employee->name }}?')">
                                            <i class="fas fa-user-slash"></i>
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
                    <i class="fas fa-users fa-4x text-muted mb-4"></i>
                    <h4>No Beauty Experts Found</h4>
                    <p class="text-muted mb-4">You haven't added any beauty experts to your team yet.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Add First Beauty Expert
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
.card-header {
    background: linear-gradient(135deg, var(--soft-pink), white);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    font-weight: 600;
}

.table-hover tbody tr:hover {
    background-color: rgba(248, 215, 218, 0.2);
}

.text-primary {
    color: var(--ocean-blue) !important;
}

.btn-group .btn {
    margin-right: 4px;
    border-radius: 6px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.empty-state {
    max-width: 400px;
    margin: 0 auto;
}

.badge {
    font-size: 0.75rem;
    padding: 6px 12px;
    border-radius: 15px;
    font-weight: 500;
}

.btn {
    border-radius: 6px;
    font-weight: 500;
}

.table th {
    font-weight: 600;
    color: var(--deep-blue);
    border-bottom: 2px solid var(--soft-pink);
}
</style>
@endsection