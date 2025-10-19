<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'client_id',
        'employee_id',
        'total_amount',
        'status',
        'services',
        'notes'
    ];

    protected $casts = [
        'services' => 'array',
        'total_amount' => 'decimal:2'
    ];

    protected $attributes = [
        'status' => 'pending'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function servicesList()
    {
        return $this->belongsToMany(Service::class, 'appointment_service')
                    ->withTimestamps();
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function markAsCompleted()
    {
        // Deduct product quantities before marking as completed
        $this->deductServiceProducts();
        $this->update(['status' => 'completed']);
    }

    protected function deductServiceProducts()
    {
        foreach ($this->formatted_services as $serviceData) {
            $service = Service::find($serviceData->id);
            if ($service) {
                foreach ($service->products as $product) {
                    $quantityUsed = $product->pivot->quantity_used;
                    if ($product->hasSufficientStock($quantityUsed)) {
                        $product->deductQuantity($quantityUsed);
                    } else {
                        \Log::warning("Insufficient stock for product: {$product->name}. Required: {$quantityUsed}, Available: {$product->quantity}");
                    }
                }
            }
        }
    }

    public static function generateReceiptNumber()
    {
        do {
            $receiptNumber = 'BS' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (self::where('receipt_number', $receiptNumber)->exists());

        return $receiptNumber;
    }

    public function getFormattedServicesAttribute()
    {
        if (empty($this->services)) {
            return collect();
        }

        return collect($this->services)->map(function ($service) {
            return (object) $service;
        });
    }
}