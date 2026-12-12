<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = ['name', 'address', 'city', 'phone', 'latitude', 'longitude', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function users() { return $this->hasMany(User::class, 'store_id'); }
    public function inventories() { return $this->hasMany(Inventory::class, 'store_id'); }
    public function serviceBookings() { return $this->hasMany(ServiceBooking::class, 'store_id'); }
    public function serviceTickets() { return $this->hasMany(ServiceTicket::class, 'store_id'); }
}
