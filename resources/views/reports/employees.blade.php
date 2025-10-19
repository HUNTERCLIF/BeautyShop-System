@extends('layouts.app')

@section('page-title', 'Employee Performance Report')
@section('page-subtitle', 'Beauty expert performance analytics and commission tracking')

@section('content')
@php
    use Carbon\Carbon;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Employee Performance Report</h2>
        <p class="text-muted mb-0">Beauty expert performance analytics and commission tracking</p>
    </div>
    <div>
        <button onclick="exportToPDF()" class="btn btn-danger me-2">
            <i class="fas fa-file-pdf me-2"></i> Export PDF
        </button>
        <button onclick="exportToExcel()" class="btn btn-success me-2">
            <i class="fas fa-file-excel me-2"></i> Export Excel
        </button>
        <a href="{{ route('reports.sales') }}" class="btn btn-info me-2">
            <i class="fas fa-chart-bar me-2"></i> Sales Report
        </a>
        <a href="{{ route('reports.inventory') }}" class="btn btn-warning">
            <i class="fas fa-boxes me-2"></i> Inventory Report
        </a>
    </div>
</div>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-header bg-gradient-primary text-white">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Report</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.employees') }}" class="row">
            <div class="col-md-4">
                <label for="start_date" class="form-label fw-bold">Start Date</label>
                <div class="input-group">
                    <span class="input-group-text bg-soft-primary">
                        <i class="fas fa-calendar text-primary"></i>
                    </span>
                    <input type="date" class="form-control" id="start_date" name="start_date" 
                           value="{{ request('start_date', Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label fw-bold">End Date</label>
                <div class="input-group">
                    <span class="input-group-text bg-soft-primary">
                        <i class="fas fa-calendar text-primary"></i>
                    </span>
                    <input type="date" class="form-control" id="end_date" name="end_date" 
                           value="{{ request('end_date', Carbon::now()->endOfMonth()->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
                <a href="{{ route('reports.employees') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-2"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-primary h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Beauty Experts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $employees->count() }}</div>
                        <div class="mt-2 text-primary small">
                            <i class="fas fa-users me-1"></i>
                            <span>Active team members</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-success h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Revenue</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            KES {{ number_format($employees->sum('total_revenue'), 2) }}
                        </div>
                        <div class="mt-2 text-success small">
                            <i class="fas fa-chart-line me-1"></i>
                            <span>Generated revenue</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-info h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Appointments</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $employees->sum('total_appointments') }}</div>
                        <div class="mt-2 text-info small">
                            <i class="fas fa-calendar me-1"></i>
                            <span>Total bookings</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-warning h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Avg Success Rate</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $employees->avg('success_rate') }}%
                        </div>
                        <div class="mt-2 text-warning small">
                            <i class="fas fa-percentage me-1"></i>
                            <span>Average completion</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-pie fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employee Performance Table -->
<div class="card shadow">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-user-tie me-2"></i>Beauty Expert Performance Details</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="employeeTable">
                <thead>
                    <tr>
                        <th>Beauty Expert</th>
                        <th>Role</th>
                        <th>Total Appointments</th>
                        <th>Completed</th>
                        <th>Success Rate</th>
                        <th>Total Revenue</th>
                        <th>Avg Revenue/Appointment</th>
                        <th>Estimated Commission</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                    @php
                        $commission_rate = $employee->role == 'Manager' ? 0.10 : 0.15; // 10% for managers, 15% for others
                        $estimated_commission = $employee->total_revenue * $commission_rate;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-soft-primary rounded-circle me-2 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user text-primary fa-xs"></i>
                                </div>
                                <div>
                                    <strong class="text-primary">{{ $employee->name }}</strong>
                                    @if(!$employee->is_active)
                                    <span class="badge bg-soft-danger text-danger ms-2">Inactive</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-soft-info text-info">{{ $employee->role }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $employee->total_appointments }}</span>
                        </td>
                        <td>
                            <span class="badge bg-soft-success text-success">{{ $employee->completed_appointments }}</span>
                        </td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar {{ $employee->success_rate >= 80 ? 'bg-success' : ($employee->success_rate >= 60 ? 'bg-warning' : 'bg-danger') }}" 
                                     role="progressbar" style="width: {{ $employee->success_rate }}%" 
                                     aria-valuenow="{{ $employee->success_rate }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ $employee->success_rate }}%
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong class="text-success">KES {{ number_format($employee->total_revenue, 2) }}</strong>
                        </td>
                        <td>
                            <span class="text-primary fw-bold">KES {{ number_format($employee->completed_appointments > 0 ? $employee->total_revenue / $employee->completed_appointments : 0, 2) }}</span>
                        </td>
                        <td class="fw-bold text-success">KES {{ number_format($estimated_commission, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="5">TOTALS</th>
                        <th>
                            <strong class="text-success">KES {{ number_format($employees->sum('total_revenue'), 2) }}</strong>
                        </th>
                        <th></th>
                        <th class="text-success">
                            <strong>KES {{ number_format($employees->sum(function($emp) { 
                                $rate = $emp->role == 'Manager' ? 0.10 : 0.15;
                                return $emp->total_revenue * $rate;
                            }), 2) }}</strong>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Payment Calculation Notes -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Payment Calculation Notes</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary">Commission Rates:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-user-tie text-primary me-2"></i>
                        <strong>Managers:</strong> 10% of revenue from completed appointments
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-spa text-primary me-2"></i>
                        <strong>Beauticians/Hair Stylists/Technicians:</strong> 15% of revenue from completed appointments
                    </li>
                    <li>
                        <i class="fas fa-headset text-primary me-2"></i>
                        <strong>Receptionists:</strong> Fixed salary (not shown in commission calculation)
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">Calculation Formula:</h6>
                <div class="bg-light p-3 rounded">
                    <p class="mb-2"><strong>Commission = Total Revenue × Commission Rate</strong></p>
                    <p class="mb-2 text-muted small">Only completed appointments are considered in revenue calculation.</p>
                    <p class="mb-0 text-muted small">Success Rate = (Completed Appointments ÷ Total Appointments) × 100</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
function exportToPDF() {
    const { jsPDF } = window.jspdf;
    
    // Get the report element
    const element = document.getElementById('employeeTable');
    
    html2canvas(element).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4');
        const imgWidth = 210;
        const pageHeight = 295;
        const imgHeight = canvas.height * imgWidth / canvas.width;
        let heightLeft = imgHeight;
        
        let position = 10;
        
        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;
        
        while (heightLeft >= 0) {
            position = heightLeft - imgHeight;
            pdf.addPage();
            pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }
        
        pdf.save('employee-report-{{ now()->format("Y-m-d") }}.pdf');
    });
}

function exportToExcel() {
    const table = document.getElementById('employeeTable');
    const wb = XLSX.utils.table_to_book(table, {sheet: "Employee Report"});
    XLSX.writeFile(wb, 'employee-report-{{ now()->format("Y-m-d") }}.xlsx');
}
</script>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, var(--ocean-blue), var(--deep-blue)) !important;
}

.bg-soft-primary {
    background-color: rgba(74, 141, 183, 0.1) !important;
}

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.bg-soft-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-soft-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.border-left-primary { 
    border-left: 0.25rem solid var(--ocean-blue) !important; 
}
.border-left-success { 
    border-left: 0.25rem solid #28a745 !important; 
}
.border-left-info { 
    border-left: 0.25rem solid var(--pink-accent) !important; 
}
.border-left-warning { 
    border-left: 0.25rem solid var(--gold) !important; 
}

.stat-card {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.avatar-sm {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.badge {
    font-size: 0.75rem;
    padding: 6px 10px;
    border-radius: 12px;
    font-weight: 500;
}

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

.input-group-text {
    border-right: none;
}

.form-control {
    border-radius: 0 6px 6px 0;
    border-left: none;
}

.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: 600;
}
</style>
@endsection