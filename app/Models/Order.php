<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_number', 'user_id', 'address_id', 'total', 'status', 'notes'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function address() { return $this->belongsTo(UserAddress::class, 'address_id'); }
    public function items() { return $this->hasMany(OrderItem::class, 'order_id'); }
    public function payment() { return $this->hasOne(Payment::class, 'order_id'); }
}
