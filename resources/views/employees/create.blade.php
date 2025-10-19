@extends('layouts.app')

@section('page-title', 'Add Beauty Expert')
@section('page-subtitle', 'Add a new beauty professional to your team')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Add New Beauty Expert</h4>
                    <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Experts
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data" id="employee-form">
                    @csrf
                    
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
                                    <input type="text" name="name" class="form-control form-control-lg" 
                                           value="{{ old('name') }}" required placeholder="Enter full name">
                                </div>
                                @error('name')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control form-control-lg" 
                                           value="{{ old('email') }}" required placeholder="Enter email address">
                                </div>
                                @error('email')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone Number *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-phone text-primary"></i>
                                    </span>
                                    <input type="text" name="phone" class="form-control form-control-lg" 
                                           value="{{ old('phone') }}" required placeholder="Enter phone number">
                                </div>
                                @error('phone')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">National ID *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-id-card text-primary"></i>
                                    </span>
                                    <input type="text" name="national_id" class="form-control form-control-lg" 
                                           value="{{ old('national_id') }}" required placeholder="Enter national ID number">
                                </div>
                                @error('national_id')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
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
                                    <input type="date" name="date_of_birth" class="form-control form-control-lg" 
                                           value="{{ old('date_of_birth') }}" required>
                                </div>
                                @error('date_of_birth')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Employment Date *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-primary">
                                        <i class="fas fa-briefcase text-primary"></i>
                                    </span>
                                    <input type="date" name="employment_date" class="form-control form-control-lg" 
                                           value="{{ old('employment_date', now()->format('Y-m-d')) }}" required>
                                </div>
                                @error('employment_date')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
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
                            <textarea name="address" class="form-control form-control-lg" rows="3" 
                                      placeholder="Enter full address">{{ old('address') }}</textarea>
                        </div>
                        @error('address')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role and Specialization -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Role *</label>
                                <select name="role" class="form-control form-select-lg" required>
                                    <option value="">Select Role</option>
                                    <option value="Beautician" {{ old('role') == 'Beautician' ? 'selected' : '' }}>💄 Beautician</option>
                                    <option value="Hair Stylist" {{ old('role') == 'Hair Stylist' ? 'selected' : '' }}>💇 Hair Stylist</option>
                                    <option value="Nail Technician" {{ old('role') == 'Nail Technician' ? 'selected' : '' }}>💅 Nail Technician</option>
                                    <option value="Skincare Specialist" {{ old('role') == 'Skincare Specialist' ? 'selected' : '' }}>✨ Skincare Specialist</option>
                                    <option value="Makeup Artist" {{ old('role') == 'Makeup Artist' ? 'selected' : '' }}>🎨 Makeup Artist</option>
                                    <option value="Receptionist" {{ old('role') == 'Receptionist' ? 'selected' : '' }}>📞 Receptionist</option>
                                    <option value="Manager" {{ old('role') == 'Manager' ? 'selected' : '' }}>👔 Manager</option>
                                </select>
                                @error('role')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Specialization</label>
                                <input type="text" name="specialization" class="form-control form-control-lg" 
                                       value="{{ old('specialization') }}" placeholder="e.g., Bridal Makeup, Hair Coloring">
                                <div class="form-text text-muted">Optional: Specify areas of expertise</div>
                            </div>
                        </div>
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Expert Photo *</label>
                        <div class="file-upload-card">
                            <input type="file" name="photo" class="form-control form-control-lg" 
                                   accept="image/*" required id="photo">
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>Upload a professional photo (JPEG, PNG, JPG, max 2MB)
                            </div>
                            <div class="mt-3 text-center">
                                <img id="photo-preview" src="#" alt="Photo preview" class="img-thumbnail d-none" 
                                     style="max-width: 200px; max-height: 200px; border-radius: 12px;">
                            </div>
                        </div>
                        @error('photo')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ID Document Uploads -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">National ID Front *</label>
                                <input type="file" name="id_front_image" class="form-control form-control-lg" 
                                       accept="image/*" required id="id_front_image">
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Front side of National ID (max 2MB)
                                </div>
                                <div class="mt-2 text-center">
                                    <img id="id-front-preview" src="#" alt="ID Front preview" class="img-thumbnail d-none" 
                                         style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">National ID Back *</label>
                                <input type="file" name="id_back_image" class="form-control form-control-lg" 
                                       accept="image/*" required id="id_back_image">
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Back side of National ID (max 2MB)
                                </div>
                                <div class="mt-2 text-center">
                                    <img id="id-back-preview" src="#" alt="ID Back preview" class="img-thumbnail d-none" 
                                         style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <a href="{{ route('employees.index') }}" class="btn btn-lg btn-outline-secondary me-md-3">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary" id="submit-btn">
                            <i class="fas fa-save me-2"></i> Save Beauty Expert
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

.form-control-lg, .form-select-lg {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control-lg:focus, .form-select-lg:focus {
    border-color: var(--ocean-blue);
    box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
}

.input-group-text {
    border-radius: 8px 0 0 8px;
    border: 2px solid #e9ecef;
    border-right: none;
}

.input-group .form-control {
    border-radius: 0 8px 8px 0;
}

.file-upload-card {
    border: 2px dashed #dee2e6;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
}

.file-upload-card:hover {
    border-color: var(--ocean-blue);
    background-color: rgba(74, 141, 183, 0.05);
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
    border: 3px solid #dee2e6;
    transition: all 0.3s ease;
}

.img-thumbnail:hover {
    border-color: var(--ocean-blue);
    transform: scale(1.05);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Photo preview functionality
    document.getElementById('photo').addEventListener('change', function(e) {
        const preview = document.getElementById('photo-preview');
        previewImage(e.target, preview);
    });

    document.getElementById('id_front_image').addEventListener('change', function(e) {
        const preview = document.getElementById('id-front-preview');
        previewImage(e.target, preview);
    });

    document.getElementById('id_back_image').addEventListener('change', function(e) {
        const preview = document.getElementById('id-back-preview');
        previewImage(e.target, preview);
    });

    function previewImage(input, previewElement) {
        const file = input.files[0];
        
        if (file) {
            // Check file size (2MB limit)
            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB');
                input.value = '';
                previewElement.classList.add('d-none');
                return;
            }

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

    // Form submission handling
    document.getElementById('employee-form').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submit-btn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Saving...';
        submitBtn.disabled = true;
    });

    // Date validation
    const dobInput = document.querySelector('input[name="date_of_birth"]');
    const employmentInput = document.querySelector('input[name="employment_date"]');
    
    if (dobInput && employmentInput) {
        // Set max date for date of birth (18 years ago)
        const maxDob = new Date();
        maxDob.setFullYear(maxDob.getFullYear() - 18);
        dobInput.max = maxDob.toISOString().split('T')[0];

        // Set min date for employment date (today)
        employmentInput.min = new Date().toISOString().split('T')[0];
    }
});
</script>
@endsection