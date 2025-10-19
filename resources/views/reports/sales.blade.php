@extends('layouts.app')

@section('page-title', 'Sales Report')
@section('page-subtitle', 'Comprehensive sales and performance analytics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Sales Report</h2>
        <p class="text-muted mb-0">Comprehensive sales and performance analytics</p>
    </div>
    <div>
        <a href="{{ route('reports.employees') }}" class="btn btn-info me-2">
            <i class="fas fa-users me-2"></i>Employee Report
        </a>
        <a href="{{ route('reports.inventory') }}" class="btn btn-warning">
            <i class="fas fa-boxes me-2"></i>Inventory Report
        </a>
    </div>
</div>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-header bg-gradient-primary text-white">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Report</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.sales') }}" class="row">
            <div class="col-md-4">
                <label for="start_date" class="form-label fw-bold">Start Date</label>
                <div class="input-group">
                    <span class="input-group-text bg-soft-primary">
                        <i class="fas fa-calendar text-primary"></i>
                    </span>
                    <input type="date" class="form-control" id="start_date" name="start_date" 
                           value="{{ $startDate->format('Y-m-d') }}">
                </div>
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label fw-bold">End Date</label>
                <div class="input-group">
                    <span class="input-group-text bg-soft-primary">
                        <i class="fas fa-calendar text-primary"></i>
                    </span>
                    <input type="date" class="form-control" id="end_date" name="end_date" 
                           value="{{ $endDate->format('Y-m-d') }}">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
                <a href="{{ route('reports.sales') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-2"></i>Reset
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
                            Total Sales</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            KES {{ number_format($report['total_sales'], 2) }}
                        </div>
                        <div class="mt-2 text-success small">
                            <i class="fas fa-chart-line me-1"></i>
                            <span>Overall revenue</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-primary"></i>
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
                            Total Appointments</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $report['total_appointments'] }}</div>
                        <div class="mt-2 text-info small">
                            <i class="fas fa-calendar me-1"></i>
                            <span>All bookings</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-success"></i>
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
                            Completed</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $report['completed_appointments'] }}</div>
                        <div class="mt-2 text-success small">
                            <i class="fas fa-check-circle me-1"></i>
                            <span>Successful services</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-info"></i>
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
                            Completion Rate</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $report['total_appointments'] > 0 ? round(($report['completed_appointments'] / $report['total_appointments']) * 100, 2) : 0 }}%
                        </div>
                        <div class="mt-2 text-warning small">
                            <i class="fas fa-percentage me-1"></i>
                            <span>Success rate</span>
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

<div class="row">
    <!-- Employee Performance -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-tie me-2"></i>Employee Performance</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Beauty Expert</th>
                                <th>Completed</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['employee_performance'] as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-soft-primary rounded-circle me-2 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-user text-primary fa-xs"></i>
                                        </div>
                                        <span>{{ $employee->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-soft-info text-info">{{ $employee->completed_appointments }}</span>
                                </td>
                                <td>
                                    <strong class="text-success">KES {{ number_format($employee->total_sales, 2) }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Popularity -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-spa me-2"></i>Service Popularity</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Bookings</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['service_popularity'] as $service)
                            <tr>
                                <td>{{ $service->name }}</td>
                                <td>
                                    <span class="badge bg-soft-primary text-primary">{{ $service->times_booked }}</span>
                                </td>
                                <td>
                                    <strong class="text-success">KES {{ number_format($service->total_revenue, 2) }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Product Usage -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Product Usage</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Units Used</th>
                                <th>Appointments</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['product_usage'] as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>
                                    <span class="badge bg-soft-info text-info">{{ $product->category }}</span>
                                </td>
                                <td>
                                    <span class="text-primary fw-bold">{{ $product->total_used }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $product->times_used_in_appointments }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Sales -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Daily Sales Trend</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Sales</th>
                                <th>Transactions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['daily_sales'] as $daily)
                            <tr>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($daily->date)->format('M d, Y') }}</strong>
                                </td>
                                <td>
                                    <strong class="text-success">KES {{ number_format($daily->daily_sales, 2) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-soft-primary text-primary">{{ $daily->transactions }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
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

.table-hover tbody tr:hover {
    background-color: rgba(248, 215, 218, 0.2);
}

.badge {
    font-size: 0.7rem;
    padding: 4px 8px;
    border-radius: 10px;
    font-weight: 500;
}

.card-header {
    background: linear-gradient(135deg, var(--soft-pink), white);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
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
</style>
@endsection