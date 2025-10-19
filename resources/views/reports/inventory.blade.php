@extends('layouts.app')

@section('page-title', 'Inventory Report')
@section('page-subtitle', 'Stock management and inventory analytics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Inventory Report</h2>
        <p class="text-muted mb-0">Stock management and inventory analytics</p>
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
        <a href="{{ route('reports.employees') }}" class="btn btn-warning">
            <i class="fas fa-users me-2"></i> Employee Report
        </a>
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
                            Total Products</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $report['total_products'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-primary"></i>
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
                            Low Stock Items</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $report['low_stock_products'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-danger h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Out of Stock</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $report['out_of_stock_products'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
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
                            Inventory Value</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            KES {{ number_format($report['total_inventory_value'], 2) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Products by Category -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-layer-group me-2"></i>Products by Category</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['products_by_category'] as $category => $count)
                            <tr>
                                <td>{{ $category }}</td>
                                <td>
                                    <span class="badge bg-soft-primary text-primary">{{ $count }}</span>
                                </td>
                                <td>{{ round(($count / $report['total_products']) * 100, 2) }}%</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Stock Status Overview</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <canvas id="stockChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inventory Details Table -->
<div class="card shadow">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Inventory Details</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="inventoryTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Reorder Level</th>
                        <th>Stock Status</th>
                        <th>Price</th>
                        <th>Stock Value</th>
                        <th>Used in Services</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                     class="img-thumbnail me-2 rounded" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid var(--soft-pink);">
                                <span class="fw-bold text-primary">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-soft-info text-info">{{ $product->category }}</span>
                        </td>
                        <td class="{{ $product->quantity <= $product->reorder_level ? 'text-danger fw-bold' : '' }}">
                            {{ $product->quantity }}
                            @if($product->quantity <= $product->reorder_level)
                            <i class="fas fa-exclamation-triangle text-danger ms-1"></i>
                            @endif
                        </td>
                        <td>{{ $product->reorder_level }}</td>
                        <td>
                            @if($product->stock_status == 'out-of-stock')
                                <span class="badge bg-soft-danger text-danger">
                                    <i class="fas fa-times-circle me-1"></i>Out of Stock
                                </span>
                            @elseif($product->stock_status == 'low-stock')
                                <span class="badge bg-soft-warning text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Low Stock
                                </span>
                            @else
                                <span class="badge bg-soft-success text-success">
                                    <i class="fas fa-check-circle me-1"></i>In Stock
                                </span>
                            @endif
                        </td>
                        <td>
                            <strong class="text-success">KES {{ number_format($product->price, 2) }}</strong>
                        </td>
                        <td>
                            <strong class="text-primary">KES {{ number_format($product->quantity * $product->price, 2) }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $product->services->count() }} services</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th colspan="6">TOTAL INVENTORY VALUE</th>
                        <th>
                            <strong class="text-success">KES {{ number_format($report['total_inventory_value'], 2) }}</strong>
                        </th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function exportToPDF() {
    const { jsPDF } = window.jspdf;
    
    const element = document.getElementById('inventoryTable');
    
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
        
        pdf.save('inventory-report-{{ now()->format("Y-m-d") }}.pdf');
    });
}

function exportToExcel() {
    const table = document.getElementById('inventoryTable');
    const wb = XLSX.utils.table_to_book(table, {sheet: "Inventory Report"});
    XLSX.writeFile(wb, 'inventory-report-{{ now()->format("Y-m-d") }}.xlsx');
}

// Stock Status Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['In Stock', 'Low Stock', 'Out of Stock'],
            datasets: [{
                data: [
                    {{ $products->where('stock_status', 'in-stock')->count() }},
                    {{ $products->where('stock_status', 'low-stock')->count() }},
                    {{ $products->where('stock_status', 'out-of-stock')->count() }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#ffc107',
                    '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>

<style>
.border-left-primary { 
    border-left: 0.25rem solid var(--ocean-blue) !important; 
}
.border-left-success { 
    border-left: 0.25rem solid #28a745 !important; 
}
.border-left-warning { 
    border-left: 0.25rem solid var(--gold) !important; 
}
.border-left-danger { 
    border-left: 0.25rem solid #dc3545 !important; 
}

.stat-card {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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

.bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.bg-soft-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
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

.img-thumbnail {
    transition: all 0.3s ease;
}

.img-thumbnail:hover {
    transform: scale(1.1);
}
</style>
@endsection