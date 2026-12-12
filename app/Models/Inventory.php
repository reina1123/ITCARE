<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['product_id', 'store_id', 'stock'];
    public function product() { return $this->belongsTo(Product::class, 'product_id'); }
    public function store() { return $this->belongsTo(Store::class, 'store_id'); }
}
