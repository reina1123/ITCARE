<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    protected $fillable = ['product_id', 'order_item_id', 'owner_id', 'serial_number', 'status', 'sold_at'];
    protected $casts = ['sold_at' => 'datetime'];
    public function product() { return $this->belongsTo(Product::class, 'product_id'); }
    public function orderItem() { return $this->belongsTo(OrderItem::class, 'order_item_id'); }
    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function serviceBookings() { return $this->hasMany(ServiceBooking::class, 'product_unit_id'); }
    public function serviceTickets() { return $this->hasMany(ServiceTicket::class, 'product_unit_id'); }
    public function warranty() { return $this->hasOne(Warranty::class, 'product_unit_id'); }
}
