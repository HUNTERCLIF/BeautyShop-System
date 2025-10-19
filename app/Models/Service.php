<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'image',
        'description',
        'duration_minutes',
        'is_active'
    ];

    protected $attributes = [
        'is_active' => true,
        'duration_minutes' => 60
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function appointments()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_service')
                    ->withTimestamps();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'service_product')
                    ->withPivot('quantity_used')
                    ->withTimestamps();
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/services/' . $this->image);
        }
        return asset('images/default-service.jpg');
    }

    public function getTotalProductsCostAttribute()
    {
        return $this->products->sum(function($product) {
            return $product->pivot->quantity_used * $product->price;
        });
    }

    public function getProfitMarginAttribute()
    {
        if ($this->price == 0) return 0;
        return (($this->price - $this->total_products_cost) / $this->price) * 100;
    }

    public function getLimitedDescriptionAttribute()
    {
        return Str::limit($this->description, 100);
    }
}