@extends('layouts.app')

@section('page-title', 'Edit Beauty Expert')
@section('page-subtitle', 'Update beauty expert information')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit Beauty Expert</h4>
                    <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Experts
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <!-- Personal Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Personal Information</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-user text-primary"></i>
                                    </span>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-phone text-primary"></i>
                                    </span>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">National ID *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-id-card text-primary"></i>
                                    </span>
                                    <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $employee->national_id) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Date Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Date of Birth *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-calendar text-primary"></i>
                                    </span>
                                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $employee->date_of_birth) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Employment Date *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-briefcase text-primary"></i>
                                    </span>
                                    <input type="date" name="employment_date" class="form-control" value="{{ old('employment_date', $employee->employment_date) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-soft-primary align-items-start">
                                <i class="fas fa-map-marker-alt text-primary mt-1"></i>
                            </span>
                            <textarea name="address" class="form-control" rows="3">{{ old('address', $employee->address) }}</textarea>
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Role *</label>
                        <select name="role" class="form-control form-select" required>
                            <option value="">Select Role</option>
                            <option value="Beautician" {{ old('role', $employee->role) == 'Beautician' ? 'selected' : '' }}>💄 Beautician</option>
                            <option value="Hair Stylist" {{ old('role', $employee->role) == 'Hair Stylist' ? 'selected' : '' }}>💇 Hair Stylist</option>
                            <option value="Nail Technician" {{ old('role', $employee->role) == 'Nail Technician' ? 'selected' : '' }}>💅 Nail Technician</option>
                            <option value="Receptionist" {{ old('role', $employee->role) == 'Receptionist' ? 'selected' : '' }}>📞 Receptionist</option>
                            <option value="Manager" {{ old('role', $employee->role) == 'Manager' ? 'selected' : '' }}>👔 Manager</option>
                        </select>
                    </div>

                    <!-- Current Employee Photo -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Current Employee Photo</label>
                        <div class="text-center">
                            <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" 
                                 class="img-thumbnail rounded-circle" style="max-width: 200px; max-height: 200px; border: 4px solid var(--soft-pink);">
                        </div>
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Update Employee Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>Upload a new photo (JPEG, PNG, JPG, max 2MB). Leave empty to keep current photo.
                        </div>
                        <div class="mt-2 text-center">
                            <img id="photo-preview" src="#" alt="Photo preview" class="img-thumbnail d-none rounded-circle" style="max-width: 200px; max-height: 200px; border: 4px solid var(--ocean-blue);">
                        </div>
                    </div>

                    <!-- Current ID Images -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="text-center">
                                <label class="form-label fw-bold">Current ID Front</label>
                                <div>
                                    @if($employee->id_front_image_url)
                                        <img src="{{ $employee->id_front_image_url }}" alt="ID Front" 
                                             class="img-thumbnail" style="max-width: 200px; max-height: 200px; border: 2px solid var(--soft-pink);">
                                    @else
                                        <div class="text-muted p-4 border rounded">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="mb-0">No front ID image uploaded</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <label class="form-label fw-bold">Current ID Back</label>
                                <div>
                                    @if($employee->id_back_image_url)
                                        <img src="{{ $employee->id_back_image_url }}" alt="ID Back" 
                                             class="img-thumbnail" style="max-width: 200px; max-height: 200px; border: 2px solid var(--soft-pink);">
                                    @else
                                        <div class="text-muted p-4 border rounded">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="mb-0">No back ID image uploaded</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ID Front Image Upload -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Update National ID Front</label>
                        <input type="file" name="id_front_image" class="form-control" accept="image/*">
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>Upload new front side of National ID (JPEG, PNG, JPG, max 2MB). Leave empty to keep current.
                        </div>
                        <div class="mt-2 text-center">
                            <img id="id-front-preview" src="#" alt="ID Front preview" class="img-thumbnail d-none" style="max-width: 200px; max-height: 200px; border: 2px solid var(--ocean-blue);">
                        </div>
                    </div>

                    <!-- ID Back Image Upload -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Update National ID Back</label>
                        <input type="file" name="id_back_image" class="form-control" accept="image/*">
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>Upload new back side of National ID (JPEG, PNG, JPG, max 2MB). Leave empty to keep current.
                        </div>
                        <div class="mt-2 text-center">
                            <img id="id-back-preview" src="#" alt="ID Back preview" class="img-thumbnail d-none" style="max-width: 200px; max-height: 200px; border: 2px solid var(--ocean-blue);">
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <a href="{{ route('employees.index') }}" class="btn btn-lg btn-outline-secondary me-md-3">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary">
                            <i class="fas fa-save me-2"></i> Update Beauty Expert
                        </button>
                    </div>
                </form>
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

.input-group-text {
    border-right: none;
}

.form-control, .form-select {
    border-radius: 0 6px 6px 0;
    border-left: none;
}

.input-group .form-control:focus {
    border-color: #ced4da;
    box-shadow: none;
}

.form-control:focus, .form-select:focus {
    border-color: var(--ocean-blue);
    box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
}

.btn-lg {
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: 600;
}

.card-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.text-primary {
    color: var(--ocean-blue) !important;
}

.img-thumbnail {
    transition: all 0.3s ease;
}

.img-thumbnail:hover {
    transform: scale(1.05);
}

.form-label {
    color: var(--deep-blue);
}
</style>
@endsection

@section('scripts')
<script>
// Photo preview functionality
document.addEventListener('DOMContentLoaded', function() {
    // Photo preview
    document.querySelector('input[name="photo"]').addEventListener('change', function(e) {
        const preview = document.getElementById('photo-preview');
        previewImage(e.target, preview);
    });

    // ID Front preview
    document.querySelector('input[name="id_front_image"]').addEventListener('change', function(e) {
        const preview = document.getElementById('id-front-preview');
        previewImage(e.target, preview);
    });

    // ID Back preview
    document.querySelector('input[name="id_back_image"]').addEventListener('change', function(e) {
        const preview = document.getElementById('id-back-preview');
        previewImage(e.target, preview);
    });

    function previewImage(input, previewElement) {
        const file = input.files[0];
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewElement.src = e.target.result;
                previewElement.classList.remove('d-none');
            }
            
            reader.readAsDataURL(file);
        } else {
            previewElement.classList.add('d-none');
        }
    }
});
</script>
@endsection