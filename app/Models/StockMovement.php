<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    public const TYPES = ['in' => 'Tambah', 'out' => 'Kurang', 'sale' => 'Penjualan', 'return' => 'Pengembalian', 'adjust' => 'Penyesuaian'];
    protected $fillable = ['product_id', 'store_id', 'user_id', 'order_id', 'type', 'quantity', 'stock_before', 'stock_after', 'reason'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function user() { return $this->belongsTo(User::class); }
}
