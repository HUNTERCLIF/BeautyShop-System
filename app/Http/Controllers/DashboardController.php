<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Today's appointments count
        $todayAppointments = Appointment::whereDate('created_at', $today)->count();
        
        // Today's revenue from completed payments
        $todayRevenue = Payment::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('amount');
            
        // Total clients
        $totalClients = Client::count();
        
        // Low stock products
        $lowStockProducts = Product::where('quantity', '<=', DB::raw('reorder_level'))
            ->where('is_active', true)
            ->get();
        $lowStockCount = $lowStockProducts->count();
        
        // Recent appointments
        $recentAppointments = Appointment::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayAppointments',
            'todayRevenue', 
            'totalClients',
            'lowStockCount',
            'lowStockProducts',
            'recentAppointments'
        ));
    }
}