<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reports.view');
    }
    public function salesReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        $report = [
            'total_sales' => Payment::whereBetween('created_at', [$startDate, $endDate])
                                ->where('status', 'completed')
                                ->sum('amount'),
            'total_appointments' => Appointment::whereBetween('created_at', [$startDate, $endDate])->count(),
            'completed_appointments' => Appointment::whereBetween('created_at', [$startDate, $endDate])
                                            ->where('status', 'completed')
                                            ->count(),
            'employee_performance' => $this->getEmployeePerformance($startDate, $endDate),
            'service_popularity' => $this->getServicePopularity($startDate, $endDate),
            'product_usage' => $this->getProductUsage($startDate, $endDate),
            'daily_sales' => $this->getDailySales($startDate, $endDate)
        ];

        return view('reports.sales', compact('report', 'startDate', 'endDate'));
    }

    private function getEmployeePerformance($startDate, $endDate)
    {
        return Employee::withCount(['appointments as completed_appointments' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                      ->where('status', 'completed');
            }])
            ->withSum(['appointments as total_sales' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                      ->where('status', 'completed');
            }], 'total_amount')
            ->get();
    }

    private function getServicePopularity($startDate, $endDate)
    {
        // Get service popularity from appointments
        $servicePopularity = DB::table('appointments')
            ->join('appointment_service', 'appointments.id', '=', 'appointment_service.appointment_id')
            ->join('services', 'appointment_service.service_id', '=', 'services.id')
            ->whereBetween('appointments.created_at', [$startDate, $endDate])
            ->where('appointments.status', 'completed')
            ->select(
                'services.name',
                'services.price',
                DB::raw('COUNT(appointment_service.service_id) as times_booked'),
                DB::raw('SUM(services.price) as total_revenue')
            )
            ->groupBy('services.id', 'services.name', 'services.price')
            ->orderBy('times_booked', 'desc')
            ->get();

        return $servicePopularity;
    }

    private function getProductUsage($startDate, $endDate)
    {
        // Get product usage from completed appointments
        $productUsage = DB::table('appointments')
            ->join('appointment_service', 'appointments.id', '=', 'appointment_service.appointment_id')
            ->join('service_product', 'appointment_service.service_id', '=', 'service_product.service_id')
            ->join('products', 'service_product.product_id', '=', 'products.id')
            ->whereBetween('appointments.created_at', [$startDate, $endDate])
            ->where('appointments.status', 'completed')
            ->select(
                'products.name',
                'products.category',
                DB::raw('SUM(service_product.quantity_used) as total_used'),
                DB::raw('COUNT(DISTINCT appointments.id) as times_used_in_appointments')
            )
            ->groupBy('products.id', 'products.name', 'products.category')
            ->orderBy('total_used', 'desc')
            ->get();

        return $productUsage;
    }

    private function getDailySales($startDate, $endDate)
    {
        return Payment::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as daily_sales'),
                DB::raw('COUNT(*) as transactions')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function inventoryReport()
    {
        $products = Product::with('services')->get();
        
        $report = [
            'total_products' => $products->count(),
            'low_stock_products' => $products->where('stock_status', 'low-stock')->count(),
            'out_of_stock_products' => $products->where('stock_status', 'out-of-stock')->count(),
            'products_by_category' => $products->groupBy('category')->map->count(),
            'total_inventory_value' => $products->sum(function($product) {
                return $product->quantity * $product->price;
            })
        ];

        return view('reports.inventory', compact('report', 'products'));
    }

    public function employeeReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        $employees = Employee::withCount(['appointments as total_appointments' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withCount(['appointments as completed_appointments' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'completed');
            }])
            ->withSum(['appointments as total_revenue' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'completed');
            }], 'total_amount')
            ->get()
            ->map(function($employee) {
                // Calculate commission based on role and performance
                $employee->success_rate = $employee->total_appointments > 0 
                    ? round(($employee->completed_appointments / $employee->total_appointments) * 100, 2)
                    : 0;
                
                // Commission calculation
                if (in_array($employee->role, ['Manager', 'Supervisor'])) {
                    $employee->commission_rate = 0.10; // 10% for managers/supervisors
                } else {
                    $employee->commission_rate = 0.15; // 15% for beauticians/stylists
                }
                
                $employee->estimated_commission = $employee->total_revenue * $employee->commission_rate;
                
                return $employee;
            });

        return view('reports.employees', compact('employees', 'startDate', 'endDate'));
    }
}