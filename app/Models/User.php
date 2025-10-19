<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Check if user is Admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is Manager
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user can access specific permission
     */
    public function canAccess($permission)
    {
        // Admin has access to everything
        if ($this->isAdmin()) {
            return true;
        }

        // Define manager permissions
        $managerPermissions = [
            // Dashboard
            'dashboard.view',
            
            // Appointments
            'appointments.create',
            'appointments.view', 
            'appointments.index',
            'appointments.show',
            'appointments.store',
            'appointments.destroy',
            'appointments.resend-sms',
            'appointments.complete',
            'appointments.check-stock',
            
            // Payments
            'payments.process',
            'payments.showProcess',
            
            // Reports
            // 'reports.view',
            // 'reports.sales',
            // 'reports.inventory', 
            // 'reports.employees',
            // 'reports.employees.export-pdf',
            // 'reports.employees.export-excel',
            // 'reports.inventory.export-pdf',
            // 'reports.inventory.export-excel',
            // 'reports.sales.export-pdf',
            // 'reports.sales.export-excel',
            
            // Feedback
            'feedback.create',
            'feedback.store',
            
            // API
            'api.appointments.getByReceipt',
            
            // Management permissions (set to false for managers)
            // 'employees.manage' => false,
            // 'services.manage' => false, 
            // 'products.manage' => false,
            // 'clients.manage' => false
        ];

        return in_array($permission, $managerPermissions);
    }

    /**
     * Check if user is active
     */
    public function isActive()
    {
        return $this->is_active;
    }
}