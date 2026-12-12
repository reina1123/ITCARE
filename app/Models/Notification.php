<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'title', 'body', 'type', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function scopeUnread($q) { return $q->whereNull('read_at'); }
}
