@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome to The Royal Glam Management System')

@section('content')
<style>
    /* Custom Dashboard Styles */
    .dashboard-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    
    .border-left-primary {
        border-left: 4px solid var(--gold) !important;
    }
    
    .border-left-success {
        border-left: 4px solid var(--gold) !important;
    }
    
    .border-left-info {
        border-left: 4px solid var(--gold) !important;
    }
    
    .border-left-warning {
        border-left: 4px solid var(--gold) !important;
    }
    
    .border-left-danger {
        border-left: 4px solid #dc3545 !important;
    }
    
    .card-header {
        background: linear-gradient(135deg, var(--baby-pink), var(--pink-accent)) !important;
        border-bottom: none;
        padding: 15px 20px;
    }
    
    .card-header h6 {
        color: #333;
        font-weight: 700;
        margin: 0;
    }
    
    .text-primary {
        color: var(--gold) !important;
    }
    
    .text-success {
        color: #28a745 !important;
    }
    
    .text-info {
        color: #17a2b8 !important;
    }
    
    .text-warning {
        color: #ffc107 !important;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
    
    .text-xs {
        font-size: 0.8rem !important;
    }
    
    .stat-icon {
        color: var(--gold) !important;
        opacity: 0.8;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--gold), var(--dark-gold));
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, var(--dark-gold), var(--gold));
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        color: white;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #20c997, #28a745);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        color: white;
    }
    
    .btn-info {
        background: linear-gradient(135deg, #17a2b8, #6f42c1);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-info:hover {
        background: linear-gradient(135deg, #6f42c1, #17a2b8);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
        color: white;
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-warning:hover {
        background: linear-gradient(135deg, #fd7e14, #ffc107);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
        color: white;
    }
    
    .btn-block {
        width: 100%;
        text-align: center;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        color: #333;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(248, 215, 218, 0.3);
    }
    
    .table td {
        vertical-align: middle;
        border-color: rgba(0, 0, 0, 0.05);
        padding: 12px 8px;
    }
    
    .badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
    }
    
    .bg-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
    }
    
    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    }
    
    .alert-danger {
        background: rgba(220, 53, 69, 0.1);
        border: 1px solid rgba(220, 53, 69, 0.2);
        border-radius: 8px;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }
    
    h1 {
        color: #333;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .lead {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 0;
    }
    
    .text-gray-800 {
        color: #333 !important;
    }
    
    .text-gray-300 {
        color: #dee2e6 !important;
    }
</style>

<div class="row">
    <div class="col-md-12 mb-4">
        <h1>The Royal Glam Dashboard</h1>
        <p class="lead">Welcome to your luxury beauty management system</p>
    </div>
</div>

<div class="row">
    <!-- Quick Stats -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Today's Appointments</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayAppointments }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Today's Revenue</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($todayRevenue, 2) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Clients</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalClients }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Low Stock Items</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $lowStockCount }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-lg-6 mb-4">
        <div class="card dashboard-card">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-block">
                            <i class="fas fa-plus"></i> New Appointment
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('payments.process') }}" class="btn btn-success btn-block">
                            <i class="fas fa-cash-register"></i> Process Payment
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('employees.index') }}" class="btn btn-info btn-block">
                            <i class="fas fa-users"></i> Manage Employees
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('products.index') }}" class="btn btn-warning btn-block">
                            <i class="fas fa-boxes"></i> View Inventory
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="col-lg-6 mb-4">
        <div class="card dashboard-card">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Recent Appointments</h6>
            </div>
            <div class="card-body">
                @if($recentAppointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Client</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAppointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->created_at->format('H:i') }}</td>
                                    <td>{{ $appointment->client->name }}</td>
                                    <td>KES {{ number_format($appointment->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge {{ $appointment->status == 'completed' ? 'bg-success' : 'bg-warning' }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No recent appointments found.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Low Stock Alert -->
    @if($lowStockProducts->count() > 0)
    <div class="col-12">
        <div class="card dashboard-card border-left-danger">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($lowStockProducts as $product)
                    <div class="col-md-3 mb-2">
                        <div class="alert alert-danger py-2">
                            <strong>{{ $product->name }}</strong><br>
                            Stock: {{ $product->quantity }} (Min: {{ $product->reorder_level }})
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection