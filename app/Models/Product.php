<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'reorder_level',
        'price',
        'image',
        'is_active'
    ];

    protected $attributes = [
        'is_active' => true,
        'quantity' => 0,
        'reorder_level' => 5
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->where('quantity', '<=', \DB::raw('reorder_level'));
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_product')
                    ->withPivot('quantity_used')
                    ->withTimestamps();
    }

    public function getStockStatusAttribute()
    {
        if ($this->quantity == 0) {
            return 'out-of-stock';
        } elseif ($this->quantity <= $this->reorder_level) {
            return 'low-stock';
        } else {
            return 'in-stock';
        }
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/products/' . $this->image);
        }
        return asset('images/default-product.jpg');
    }

    public function deductQuantity($quantity)
    {
        $this->decrement('quantity', $quantity);
    }

    public function hasSufficientStock($quantity)
    {
        return $this->quantity >= $quantity;
    }
}