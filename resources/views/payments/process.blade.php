@extends('layouts.app')

@section('page-title', 'Process Payment')
@section('page-subtitle', 'Complete payment for beauty services')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-credit-card me-2"></i>Process Payment</h4>
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('payments.process') }}" method="POST" id="payment-form">
                    @csrf
                    
                    <!-- Receipt Number Input -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Receipt Number *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-soft-primary">
                                <i class="fas fa-receipt text-primary"></i>
                            </span>
                            <input type="text" name="receipt_number" class="form-control" required 
                                   placeholder="Enter receipt number from client" id="receipt-input">
                        </div>
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i> Enter the receipt number provided during appointment booking
                        </div>
                    </div>
                    
                    <!-- Appointment Details -->
                    <div class="card mb-4" id="appointment-details" style="display: none;">
                        <div class="card-header bg-soft-success">
                            <h5 class="mb-0 text-success">
                                <i class="fas fa-calendar-check me-2"></i>Appointment Details
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong class="text-primary">Client Information</strong>
                                        <div class="mt-2">
                                            <i class="fas fa-user me-2 text-muted"></i>
                                            <span id="client-name" class="fw-bold"></span>
                                        </div>
                                        <div>
                                            <i class="fas fa-phone me-2 text-muted"></i>
                                            <span id="client-phone" class="text-muted"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong class="text-primary">Total Amount Due</strong>
                                        <div class="mt-2">
                                            <h4 class="text-success fw-bold" id="total-amount"></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <strong class="text-primary">Services Booked</strong>
                                <div class="mt-2" id="services-list">
                                    <!-- Services will be populated here -->
                                </div>
                            </div>
                            
                            <div class="alert alert-info bg-soft-info border-0 mt-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Note:</strong> Please verify the services and amount before processing payment.
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Payment Method *</label>
                        <select name="payment_method" class="form-control form-select-lg" required id="payment-method">
                            <option value="">Select Payment Method</option>
                            <option value="cash">💵 Cash</option>
                            <option value="mpesa">📱 M-Pesa</option>
                            <option value="card">💳 Credit/Debit Card</option>
                        </select>
                    </div>

                    <!-- Amount Paid -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Amount Paid *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-soft-success">
                                <span class="fw-bold text-success">KES</span>
                            </span>
                            <input type="number" name="amount_paid" step="0.01" class="form-control" required 
                                   placeholder="Enter amount received" id="amount-input">
                        </div>
                        <div class="form-text text-muted" id="amount-feedback">
                            <!-- Feedback message will appear here -->
                        </div>
                    </div>

                    <!-- Beauty Expert -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Attending Beauty Expert *</label>
                        <select name="employee_id" class="form-control form-select-lg" required>
                            <option value="">Select Beauty Expert</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->name }} - {{ $employee->role }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <a href="{{ route('dashboard') }}" class="btn btn-lg btn-outline-secondary me-md-3">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-lg btn-success" id="submit-btn">
                            <i class="fas fa-check-circle me-2"></i> Process Payment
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

.bg-soft-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.input-group-lg .form-control,
.input-group-lg .input-group-text {
    padding: 12px 16px;
    border-radius: 8px;
}

.form-select-lg {
    padding: 12px 16px;
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-select-lg:focus {
    border-color: var(--ocean-blue);
    box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
}

.service-badge {
    background: linear-gradient(135deg, var(--soft-pink), #f5e1e3);
    color: var(--deep-blue);
    padding: 8px 12px;
    border-radius: 20px;
    margin: 2px;
    display: inline-block;
    font-size: 0.85rem;
    font-weight: 500;
}

.btn-lg {
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: 600;
}

#appointment-details {
    border: 2px solid rgba(40, 167, 69, 0.2);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.amount-correct {
    color: #28a745;
    font-weight: 600;
}

.amount-incorrect {
    color: #dc3545;
    font-weight: 600;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const receiptInput = document.getElementById('receipt-input');
    const amountInput = document.getElementById('amount-input');
    const appointmentDetails = document.getElementById('appointment-details');
    const amountFeedback = document.getElementById('amount-feedback');
    const submitBtn = document.getElementById('submit-btn');
    let currentTotalAmount = 0;

    // Receipt number lookup
    receiptInput.addEventListener('blur', function() {
        const receiptNumber = this.value.trim();
        if (receiptNumber) {
            // Show loading state
            appointmentDetails.style.display = 'block';
            appointmentDetails.innerHTML = `
                <div class="card-body text-center py-4">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted">Loading appointment details...</p>
                </div>
            `;

            // AJAX call to get appointment details
            fetch(`/api/appointments/${receiptNumber}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('API Response:', data); // Debug log
                    
                    if (data.success) {
                        currentTotalAmount = parseFloat(data.appointment.total_amount.replace(/,/g, ''));
                        
                        // Parse services (handle both string and object formats)
                        let services = [];
                        try {
                            if (typeof data.appointment.services === 'string') {
                                services = JSON.parse(data.appointment.services);
                            } else {
                                services = data.appointment.services;
                            }
                        } catch (e) {
                            console.error('Error parsing services:', e);
                            services = [];
                        }

                        // Populate appointment details
                        const detailsHTML = `
                            <div class="card-header bg-soft-success">
                                <h5 class="mb-0 text-success">
                                    <i class="fas fa-calendar-check me-2"></i>Appointment Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong class="text-primary">Client Information</strong>
                                            <div class="mt-2">
                                                <i class="fas fa-user me-2 text-muted"></i>
                                                <span class="fw-bold">${data.appointment.client.name}</span>
                                            </div>
                                            <div>
                                                <i class="fas fa-phone me-2 text-muted"></i>
                                                <span class="text-muted">${data.appointment.client.phone}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong class="text-primary">Total Amount Due</strong>
                                            <div class="mt-2">
                                                <h4 class="text-success fw-bold">KES ${data.appointment.total_amount}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <strong class="text-primary">Services Booked</strong>
                                    <div class="mt-2">
                                        ${services.map(service => 
                                            `<span class="service-badge">
                                                <i class="fas fa-spa me-1"></i>${service.name || service}
                                            </span>`
                                        ).join('')}
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong class="text-primary">Beauty Expert</strong>
                                            <div class="mt-2">
                                                <i class="fas fa-user-tie me-2 text-muted"></i>
                                                <span>${data.appointment.employee.name}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong class="text-primary">Appointment Date</strong>
                                            <div class="mt-2">
                                                <i class="fas fa-calendar me-2 text-muted"></i>
                                                <span>${data.appointment.created_at}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info bg-soft-info border-0 mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Note:</strong> Please verify the services and amount before processing payment.
                                </div>
                            </div>
                        `;
                        
                        appointmentDetails.innerHTML = detailsHTML;
                        
                        // Auto-fill amount field
                        amountInput.value = currentTotalAmount;
                        checkAmount();
                    } else {
                        appointmentDetails.innerHTML = `
                            <div class="card-body text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                                <h5 class="text-warning">Appointment Not Found</h5>
                                <p class="text-muted">${data.message || 'No appointment found with receipt number: ' + receiptNumber}</p>
                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('appointment-details').style.display='none'">
                                    Try Again
                                </button>
                            </div>
                        `;
                        currentTotalAmount = 0;
                        amountInput.value = '';
                        checkAmount();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    appointmentDetails.innerHTML = `
                        <div class="card-body text-center py-4">
                            <i class="fas fa-exclamation-circle fa-2x text-danger mb-3"></i>
                            <h5 class="text-danger">Error Loading Details</h5>
                            <p class="text-muted">Please check your connection and try again.</p>
                            <p class="text-muted small">Error: ${error.message}</p>
                            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('appointment-details').style.display='none'">
                                Try Again
                            </button>
                        </div>
                    `;
                    currentTotalAmount = 0;
                    amountInput.value = '';
                    checkAmount();
                });
        } else {
            appointmentDetails.style.display = 'none';
            currentTotalAmount = 0;
            amountInput.value = '';
            checkAmount();
        }
    });

    // Amount validation
    amountInput.addEventListener('input', checkAmount);

    function checkAmount() {
        const amountPaid = parseFloat(amountInput.value) || 0;
        
        if (currentTotalAmount > 0) {
            if (amountPaid === currentTotalAmount) {
                amountFeedback.innerHTML = `<span class="amount-correct"><i class="fas fa-check-circle me-1"></i>Amount matches exactly!</span>`;
                amountInput.classList.remove('is-invalid');
                amountInput.classList.add('is-valid');
                submitBtn.disabled = false;
            } else if (amountPaid > currentTotalAmount) {
                const change = amountPaid - currentTotalAmount;
                amountFeedback.innerHTML = `<span class="amount-incorrect"><i class="fas fa-exclamation-triangle me-1"></i>Change due: KES ${change.toFixed(2)}</span>`;
                amountInput.classList.remove('is-valid');
                amountInput.classList.add('is-invalid');
                submitBtn.disabled = false;
            } else if (amountPaid > 0 && amountPaid < currentTotalAmount) {
                const balance = currentTotalAmount - amountPaid;
                amountFeedback.innerHTML = `<span class="amount-incorrect"><i class="fas fa-exclamation-triangle me-1"></i>Balance due: KES ${balance.toFixed(2)}</span>`;
                amountInput.classList.remove('is-valid');
                amountInput.classList.add('is-invalid');
                submitBtn.disabled = false;
            } else {
                amountFeedback.innerHTML = `<span class="text-muted">Enter the amount received from client</span>`;
                amountInput.classList.remove('is-valid', 'is-invalid');
                submitBtn.disabled = false;
            }
        } else {
            amountFeedback.innerHTML = `<span class="text-muted">Enter receipt number first to validate amount</span>`;
            amountInput.classList.remove('is-valid', 'is-invalid');
        }
    }

    // Form submission
    document.getElementById('payment-form').addEventListener('submit', function(e) {
        const amountPaid = parseFloat(amountInput.value) || 0;
        
        if (currentTotalAmount > 0 && amountPaid === 0) {
            e.preventDefault();
            alert('Please enter the amount paid before processing payment.');
            amountInput.focus();
            return;
        }
        
        if (currentTotalAmount === 0) {
            e.preventDefault();
            alert('Please enter a valid receipt number first.');
            receiptInput.focus();
            return;
        }
        
        // Add loading state to submit button
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection