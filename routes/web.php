<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Authentication Routes
Auth::routes();

// Protected Routes - All routes require authentication
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - Accessible to all authenticated users
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Appointments - Accessible to all authenticated users
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::post('/appointments/{appointment}/resend-sms', [AppointmentController::class, 'resendSMS'])->name('appointments.resend-sms');
    Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'completeAppointment'])->name('appointments.complete');
    Route::post('/appointments/check-stock', [AppointmentController::class, 'checkStock'])->name('appointments.check-stock');

    // Payments - Accessible to all authenticated users
    Route::get('/payments/process', [PaymentController::class, 'showProcess'])->name('payments.process');
    Route::post('/payments/process', [PaymentController::class, 'processPayment'])->name('payments.process');

    // Reports - Accessible to all authenticated users
    Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/inventory', [ReportController::class, 'inventoryReport'])->name('reports.inventory');
    Route::get('/reports/employees', [ReportController::class, 'employeeReport'])->name('reports.employees');

    // Report Exports - Accessible to all authenticated users
    Route::get('/reports/employees/export-pdf', [ReportController::class, 'exportEmployeesPDF'])->name('reports.employees.export-pdf');
    Route::get('/reports/employees/export-excel', [ReportController::class, 'exportEmployeesExcel'])->name('reports.employees.export-excel');
    Route::get('/reports/inventory/export-pdf', [ReportController::class, 'exportInventoryPDF'])->name('reports.inventory.export-pdf');
    Route::get('/reports/inventory/export-excel', [ReportController::class, 'exportInventoryExcel'])->name('reports.inventory.export-excel');
    Route::get('/reports/sales/export-pdf', [ReportController::class, 'exportSalesPDF'])->name('reports.sales.export-pdf');
    Route::get('/reports/sales/export-excel', [ReportController::class, 'exportSalesExcel'])->name('reports.sales.export-excel');

    // Feedback - Accessible to all authenticated users
    Route::get('/feedback/{appointmentId}', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // API routes for AJAX - Accessible to all authenticated users
    Route::get('/api/appointments/{receiptNumber}', [AppointmentController::class, 'getByReceipt']);

    // ==================== ADMIN ONLY ROUTES ====================
    
    // Employees Management - Admin only
    Route::middleware(['permission:employees.manage'])->group(function () {
        Route::resource('employees', EmployeeController::class);
    });

    // Services Management - Admin only
    Route::middleware(['permission:services.manage'])->group(function () {
        Route::resource('services', ServiceController::class);
    });

    // Products Management - Admin only
    Route::middleware(['permission:products.manage'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
    });

    // Clients Management - Admin only
    Route::middleware(['permission:clients.manage'])->group(function () {
        Route::resource('clients', ClientController::class)->only(['index', 'show']);
    });
});

// Home route redirect to dashboard (outside auth middleware for guests)
Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// Default Laravel auth home route (if needed)
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');