<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePart extends Model
{
    protected $fillable = ['service_ticket_id', 'part_name', 'quantity', 'unit_price'];
    public function ticket() { return $this->belongsTo(ServiceTicket::class, 'service_ticket_id'); }
}
