<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceDiagnostic extends Model
{
    protected $fillable = ['service_ticket_id', 'technician_id', 'findings', 'photo_path'];
    public function ticket() { return $this->belongsTo(ServiceTicket::class, 'service_ticket_id'); }
    public function technician() { return $this->belongsTo(User::class, 'technician_id'); }
}
