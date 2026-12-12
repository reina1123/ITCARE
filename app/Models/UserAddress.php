<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = ['user_id', 'label', 'recipient', 'phone', 'address', 'city', 'province', 'postal_code', 'is_default'];
    protected $casts = ['is_default' => 'boolean'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function orders() { return $this->hasMany(Order::class, 'address_id'); }
}
