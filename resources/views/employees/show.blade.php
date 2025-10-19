@extends('layouts.app')

@section('page-title', $employee->name)
@section('page-subtitle', 'Beauty Expert Details')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-user-tie me-2"></i>Beauty Expert Details</h4>
                    <div>
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-light me-2">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left me-1"></i> Back to Experts
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Profile Photo and Basic Info -->
                    <div class="col-md-4 text-center">
                        <div class="profile-section">
                            <div class="avatar-container mb-4">
                                <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" 
                                     class="profile-img rounded-circle shadow">
                                @if($employee->is_active)
                                    <span class="online-status bg-success" title="Active"></span>
                                @endif
                            </div>
                            <h3 class="text-primary mb-2">{{ $employee->name }}</h3>
                            <span class="badge bg-soft-info text-info fs-6 mb-3">
                                <i class="fas fa-briefcase me-1"></i>{{ $employee->role }}
                            </span>
                            <div class="status-indicator mt-3">
                                <span class="badge {{ $employee->is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }} fs-6">
                                    <i class="fas {{ $employee->is_active ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                    {{ $employee->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Information -->
                    <div class="col-md-8">
                        <div class="row">
                            <!-- Personal Information -->
                            <div class="col-md-6">
                                <div class="info-card mb-4">
                                    <h5 class="section-title text-primary mb-3">
                                        <i class="fas fa-user me-2"></i>Personal Information
                                    </h5>
                                    <div class="info-list">
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-primary rounded-circle me-3">
                                                <i class="fas fa-envelope text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Email</small>
                                                <strong>{{ $employee->email }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-primary rounded-circle me-3">
                                                <i class="fas fa-phone text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Phone</small>
                                                <strong>{{ $employee->phone }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-primary rounded-circle me-3">
                                                <i class="fas fa-id-card text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">National ID</small>
                                                <strong>{{ $employee->national_id }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-primary rounded-circle me-3">
                                                <i class="fas fa-birthday-cake text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Date of Birth</small>
                                                <strong>{{ $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('M d, Y') : 'N/A' }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-start mb-3">
                                            <div class="info-icon bg-soft-primary rounded-circle me-3 mt-1">
                                                <i class="fas fa-map-marker-alt text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Address</small>
                                                <strong>{{ $employee->address ?? 'N/A' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Employment Details -->
                            <div class="col-md-6">
                                <div class="info-card mb-4">
                                    <h5 class="section-title text-primary mb-3">
                                        <i class="fas fa-briefcase me-2"></i>Employment Details
                                    </h5>
                                    <div class="info-list">
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-success rounded-circle me-3">
                                                <i class="fas fa-calendar-alt text-success"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Employment Date</small>
                                                <strong>{{ $employee->employment_date ? \Carbon\Carbon::parse($employee->employment_date)->format('M d, Y') : 'N/A' }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-success rounded-circle me-3">
                                                <i class="fas fa-clock text-success"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Employment Duration</small>
                                                <strong>{{ $employee->employment_duration ?? 'N/A' }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-success rounded-circle me-3">
                                                <i class="fas fa-calendar-check text-success"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Total Appointments</small>
                                                <strong class="text-primary">{{ $employee->appointments->count() }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-3">
                                            <div class="info-icon bg-soft-success rounded-circle me-3">
                                                <i class="fas fa-star text-success"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Performance</small>
                                                <div class="performance-rating">
                                                    <span class="text-warning">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="fas fa-star{{ $i <= ($employee->appointments->count() > 10 ? 5 : max(3, $employee->appointments->count() / 2)) ? '' : '-half' }}"></i>
                                                        @endfor
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ID Documents Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="documents-section">
                            <h5 class="section-title text-primary mb-4">
                                <i class="fas fa-id-card me-2"></i>National ID Documents
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="document-card text-center">
                                        <h6 class="text-muted mb-3">Front Side</h6>
                                        @if($employee->id_front_image_url)
                                            <img src="{{ $employee->id_front_image_url }}" alt="ID Front" 
                                                 class="document-img rounded shadow-sm" data-bs-toggle="modal" data-bs-target="#idFrontModal">
                                            <div class="mt-2">
                                                <small class="text-muted">Click to enlarge</small>
                                            </div>
                                        @else
                                            <div class="no-document-placeholder">
                                                <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                                <p class="text-muted">No front ID image uploaded</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="document-card text-center">
                                        <h6 class="text-muted mb-3">Back Side</h6>
                                        @if($employee->id_back_image_url)
                                            <img src="{{ $employee->id_back_image_url }}" alt="ID Back" 
                                                 class="document-img rounded shadow-sm" data-bs-toggle="modal" data-bs-target="#idBackModal">
                                            <div class="mt-2">
                                                <small class="text-muted">Click to enlarge</small>
                                            </div>
                                        @else
                                            <div class="no-document-placeholder">
                                                <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                                <p class="text-muted">No back ID image uploaded</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for ID Front Image -->
<div class="modal fade" id="idFrontModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">National ID - Front Side</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ $employee->id_front_image_url }}" alt="ID Front" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal for ID Back Image -->
<div class="modal fade" id="idBackModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">National ID - Back Side</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ $employee->id_back_image_url }}" alt="ID Back" class="img-fluid">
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

.profile-img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border: 5px solid white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.avatar-container {
    position: relative;
    display: inline-block;
}

.online-status {
    position: absolute;
    bottom: 15px;
    right: 15px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid white;
}

.info-card {
    background: linear-gradient(135deg, var(--soft-pink), white);
    border-radius: 12px;
    padding: 20px;
    border: 1px solid rgba(0,0,0,0.05);
}

.section-title {
    font-weight: 600;
    font-size: 1.1rem;
    border-bottom: 2px solid var(--ocean-blue);
    padding-bottom: 8px;
}

.info-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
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

.bg-soft-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.document-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    border: 2px dashed #dee2e6;
    transition: all 0.3s ease;
}

.document-card:hover {
    border-color: var(--ocean-blue);
    background-color: rgba(74, 141, 183, 0.05);
}

.document-img {
    max-height: 250px;
    object-fit: contain;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.document-img:hover {
    transform: scale(1.05);
}

.no-document-placeholder {
    padding: 40px 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.performance-rating {
    font-size: 1.1rem;
}

.text-primary {
    color: var(--ocean-blue) !important;
}

.badge {
    font-size: 0.8rem;
    padding: 8px 12px;
    border-radius: 20px;
    font-weight: 500;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.card-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.modal-content {
    border-radius: 12px;
    border: none;
}

.modal-header {
    background: linear-gradient(135deg, var(--soft-pink), white);
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
</style>
@endsection