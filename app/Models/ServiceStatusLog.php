<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceStatusLog extends Model
{
    protected $fillable = ['service_ticket_id', 'status', 'note', 'changed_by'];
    public function ticket() { return $this->belongsTo(ServiceTicket::class, 'service_ticket_id'); }
    public function changer() { return $this->belongsTo(User::class, 'changed_by'); }
}
