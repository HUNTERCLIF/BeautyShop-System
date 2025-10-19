<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'employee_id',
        'amount',
        'payment_method',
        'status',
        'transaction_id',
        'mpesa_receipt_number'
    ];

    protected $attributes = [
        'status' => 'pending'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function client()
    {
        return $this->hasOneThrough(Client::class, Appointment::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}