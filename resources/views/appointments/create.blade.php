@extends('layouts.app')

@section('page-title', 'Create Appointment')
@section('page-subtitle', 'Schedule a new beauty appointment')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-calendar-plus me-2"></i>Create New Appointment</h4>
            <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Appointments
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf
            
            <!-- Client Information -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label fw-bold">Client Name *</label>
                        <input type="text" name="client_name" class="form-control form-control-lg" 
                               value="{{ old('client_name') }}" required placeholder="Enter client full name">
                        @error('client_name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label fw-bold">Client Phone *</label>
                        <input type="text" name="client_phone" class="form-control form-control-lg" 
                               value="{{ old('client_phone') }}" required placeholder="Enter client phone number">
                        @error('client_phone')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Services Selection -->
            <div class="form-group mb-4">
                <label class="form-label fw-bold">Select Beauty Services *</label>
                <div class="alert alert-info bg-soft-info border-0">
                    <i class="fas fa-spa me-2"></i> Select one or more luxury beauty services for this appointment
                </div>
                
                <div class="row" id="services-container">
                    @foreach($services as $service)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card service-card h-100">
                            <div class="card-body text-center p-3">
                                <div class="service-image mb-3">
                                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" 
                                         class="img-fluid rounded" style="height: 100px; object-fit: cover; width: 100%;">
                                </div>
                                <h6 class="card-title fw-bold text-primary">{{ $service->name }}</h6>
                                <p class="card-text text-muted small mb-2">
                                    {{ $service->description ? Str::limit($service->description, 80) : 'Premium beauty service' }}
                                </p>
                                <div class="service-details">
                                    <p class="mb-1">
                                        <strong class="text-success">KES {{ number_format($service->price, 2) }}</strong>
                                    </p>
                                    <p class="mb-1 small text-muted">
                                        <i class="fas fa-clock me-1"></i> {{ $service->duration_minutes }} mins
                                    </p>
                                    @if($service->products->count() > 0)
                                    <p class="mb-1 small text-info">
                                        <i class="fas fa-gem me-1"></i> Uses {{ $service->products->count() }} premium product(s)
                                    </p>
                                    @endif
                                </div>
                                <div class="form-check mt-3">
                                    <input type="checkbox" name="services[]" value="{{ $service->id }}" 
                                           class="form-check-input service-checkbox" 
                                           id="service-{{ $service->id }}"
                                           data-price="{{ $service->price }}"
                                           data-name="{{ $service->name }}"
                                           {{ in_array($service->id, old('services', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium" for="service-{{ $service->id }}">
                                        Select Service
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                @error('services')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Beauty Expert Selection -->
            <div class="form-group mb-4">
                <label class="form-label fw-bold">Assigned Beauty Expert *</label>
                <select name="employee_id" class="form-control form-select form-select-lg" required>
                    <option value="">Select Beauty Expert</option>
                    @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }} - {{ $employee->role }}
                    </option>
                    @endforeach
                </select>
                @error('employee_id')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Selected Services Summary -->
            <div class="card mb-4" id="selected-services-summary" style="display: none;">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Selected Services Summary</h5>
                </div>
                <div class="card-body">
                    <div id="selected-services-list" class="mb-3"></div>
                    <div class="mt-3 pt-3 border-top">
                        <h4 class="text-end text-success mb-0">
                            Total Amount: KES <span id="total-amount" class="fw-bold">0.00</span>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="{{ route('appointments.index') }}" class="btn btn-lg btn-outline-secondary me-md-3">
                    <i class="fas fa-arrow-left me-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-lg btn-primary">
                    <i class="fas fa-calendar-check me-2"></i> Create Appointment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
.service-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
    border-radius: 12px;
    cursor: pointer;
    overflow: hidden;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-color: var(--ocean-blue);
}

.service-card.selected {
    border-color: var(--ocean-blue);
    background: linear-gradient(135deg, var(--soft-pink), white);
    box-shadow: 0 4px 15px rgba(74, 141, 183, 0.2);
}

.service-image {
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 8px;
    background: var(--light-blue);
}

.service-image img {
    transition: transform 0.3s ease;
}

.service-card:hover .service-image img {
    transform: scale(1.1);
}

.bg-soft-info {
    background-color: rgba(74, 141, 183, 0.1) !important;
    border-left: 4px solid var(--ocean-blue);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, var(--ocean-blue), var(--deep-blue)) !important;
}

.form-control-lg {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: var(--ocean-blue);
    box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
}

.form-select-lg {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-select-lg:focus {
    border-color: var(--ocean-blue);
    box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
}

#selected-services-list .selected-service {
    padding: 12px 16px;
    margin-bottom: 8px;
    background: rgba(248, 215, 218, 0.3);
    border-radius: 8px;
    border-left: 4px solid var(--ocean-blue);
    display: flex;
    justify-content: between;
    align-items: center;
}

.selected-service strong {
    color: var(--deep-blue);
}

.btn-lg {
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: 600;
}

.card-header {
    background: linear-gradient(135deg, var(--soft-pink), white);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.alert {
    border-radius: 8px;
    border: none;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.service-checkbox');
    const totalElement = document.getElementById('total-amount');
    const summaryElement = document.getElementById('selected-services-summary');
    const servicesListElement = document.getElementById('selected-services-list');
    
    // Initialize service cards
    checkboxes.forEach(checkbox => {
        const card = checkbox.closest('.service-card');
        
        // Add click event to entire card
        card.addEventListener('click', function(e) {
            if (e.target.type !== 'checkbox') {
                checkbox.checked = !checkbox.checked;
                updateServiceSelection(checkbox);
                calculateTotal();
            }
        });
        
        // Add change event to checkbox
        checkbox.addEventListener('change', function() {
            updateServiceSelection(this);
            calculateTotal();
        });
        
        // Initialize selection state
        updateServiceSelection(checkbox);
    });
    
    // Calculate initial total
    calculateTotal();
    
    function updateServiceSelection(checkbox) {
        const card = checkbox.closest('.service-card');
        if (checkbox.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    }
    
    function calculateTotal() {
        let total = 0;
        let selectedServices = [];
        
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                total += parseFloat(checkbox.dataset.price);
                selectedServices.push({
                    name: checkbox.dataset.name,
                    price: parseFloat(checkbox.dataset.price)
                });
            }
        });
        
        // Update total display
        totalElement.textContent = total.toFixed(2);
        
        // Update selected services list
        if (selectedServices.length > 0) {
            summaryElement.style.display = 'block';
            servicesListElement.innerHTML = selectedServices.map(service => 
                `<div class="selected-service">
                    <strong>${service.name}</strong>
                    <span class="ms-auto fw-bold text-success">KES ${service.price.toFixed(2)}</span>
                </div>`
            ).join('');
        } else {
            summaryElement.style.display = 'none';
            servicesListElement.innerHTML = '';
        }
    }
    
    // Add animation to total when it changes
    let lastTotal = 0;
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'characterData' || mutation.type === 'childList') {
                const newTotal = parseFloat(totalElement.textContent);
                if (newTotal !== lastTotal) {
                    totalElement.style.transform = 'scale(1.2)';
                    totalElement.style.color = '#28a745';
                    setTimeout(() => {
                        totalElement.style.transform = 'scale(1)';
                        totalElement.style.color = '';
                    }, 300);
                    lastTotal = newTotal;
                }
            }
        });
    });
    
    observer.observe(totalElement, {
        characterData: true,
        childList: true,
        subtree: true
    });
});
</script>
@endsection