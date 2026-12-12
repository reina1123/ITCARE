<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceBooking extends Model
{
    protected $fillable = ['booking_number', 'user_id', 'store_id', 'service_category_id', 'product_unit_id', 'scheduled_at', 'device_description', 'complaint', 'status'];
    protected $casts = ['scheduled_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function store() { return $this->belongsTo(Store::class, 'store_id'); }
    public function category() { return $this->belongsTo(ServiceCategory::class, 'service_category_id'); }
    public function productUnit() { return $this->belongsTo(ProductUnit::class, 'product_unit_id'); }
    public function ticket() { return $this->hasOne(ServiceTicket::class, 'service_booking_id'); }
}
