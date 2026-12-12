<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id', 'product_id', 'service_ticket_id', 'rating', 'comment'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function product() { return $this->belongsTo(Product::class, 'product_id'); }
    public function ticket() { return $this->belongsTo(ServiceTicket::class, 'service_ticket_id'); }
}
