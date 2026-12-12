<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyClaim extends Model
{
    protected $fillable = ['claim_number', 'warranty_id', 'user_id', 'complaint', 'evidence_path', 'status', 'reviewed_by', 'decision_note'];
    public function warranty() { return $this->belongsTo(Warranty::class, 'warranty_id'); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function logs() { return $this->hasMany(WarrantyClaimLog::class, 'warranty_claim_id'); }
    public function serviceTicket() { return $this->hasOne(ServiceTicket::class, 'warranty_claim_id'); }
}
