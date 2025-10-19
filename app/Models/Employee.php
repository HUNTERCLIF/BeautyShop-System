<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email', 
        'phone',
        'national_id',
        'photo',
        'id_front_image',
        'id_back_image',
        'address',
        'date_of_birth',
        'employment_date',
        'role',
        'is_active'
    ];

    protected $attributes = [
        'is_active' => true
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessors for image URLs
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/employees/photos/' . $this->photo) : asset('images/default-employee.jpg');
    }

    public function getIdFrontImageUrlAttribute()
    {
        return $this->id_front_image ? asset('storage/employees/id_front/' . $this->id_front_image) : null;
    }

    public function getIdBackImageUrlAttribute()
    {
        return $this->id_back_image ? asset('storage/employees/id_back/' . $this->id_back_image) : null;
    }

    public function getEmploymentDurationAttribute()
    {
        if (!$this->employment_date) return null;
        
        $now = now();
        $employmentDate = \Carbon\Carbon::parse($this->employment_date);
        
        return $employmentDate->diffForHumans($now, true);
    }
}