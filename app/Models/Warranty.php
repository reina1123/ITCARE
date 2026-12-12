<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    protected $fillable = ['product_unit_id', 'warranty_number', 'start_date', 'end_date', 'status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
    public function productUnit() { return $this->belongsTo(ProductUnit::class, 'product_unit_id'); }
    public function claims() { return $this->hasMany(WarrantyClaim::class, 'warranty_id'); }
}
