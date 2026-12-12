<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTicket extends Model
{
    protected $fillable = ['ticket_number', 'customer_id', 'store_id', 'service_booking_id', 'warranty_claim_id', 'product_unit_id', 'device_name', 'source', 'technician_id', 'received_by', 'initial_condition', 'estimated_cost', 'estimated_days', 'customer_approval', 'status'];
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function store() { return $this->belongsTo(Store::class, 'store_id'); }
    public function booking() { return $this->belongsTo(ServiceBooking::class, 'service_booking_id'); }
    public function warrantyClaim() { return $this->belongsTo(WarrantyClaim::class, 'warranty_claim_id'); }
    public function productUnit() { return $this->belongsTo(ProductUnit::class, 'product_unit_id'); }
    public function technician() { return $this->belongsTo(User::class, 'technician_id'); }
    public function receiver() { return $this->belongsTo(User::class, 'received_by'); }
    public function diagnostics() { return $this->hasMany(ServiceDiagnostic::class, 'service_ticket_id'); }
    public function parts() { return $this->hasMany(ServicePart::class, 'service_ticket_id'); }
    public function statusLogs() { return $this->hasMany(ServiceStatusLog::class, 'service_ticket_id'); }
    public function reviews() { return $this->hasMany(Review::class, 'service_ticket_id'); }
}
