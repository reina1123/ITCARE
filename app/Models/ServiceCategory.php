<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $fillable = ['name', 'description', 'base_price', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function serviceBookings() { return $this->hasMany(ServiceBooking::class, 'service_category_id'); }
}
