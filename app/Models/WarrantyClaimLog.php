<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyClaimLog extends Model
{
    protected $fillable = ['warranty_claim_id', 'status', 'note', 'changed_by'];
    public function claim() { return $this->belongsTo(WarrantyClaim::class, 'warranty_claim_id'); }
    public function changer() { return $this->belongsTo(User::class, 'changed_by'); }
}
