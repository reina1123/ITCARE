<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'description', 'specs', 'price', 'warranty_months', 'is_active'];
    protected $casts = ['specs' => 'array', 'is_active' => 'boolean', 'price' => 'decimal:2'];
    public function imageUrl(?ProductImage $image = null): string
    {
        $image ??= $this->images->sortByDesc('is_primary')->first();
        // asset() mengikuti host/port permintaan, tidak bergantung APP_URL
        return $image && \Illuminate\Support\Facades\Storage::disk('public')->exists($image->path)
            ? asset('storage/' . $image->path) : asset('images/no-image.svg');
    }
    public function stockAt(int $storeId): int { return (int) $this->inventories->where('store_id', $storeId)->sum('stock'); }
    public function category() { return $this->belongsTo(Category::class, 'category_id'); }
    public function images() { return $this->hasMany(ProductImage::class, 'product_id'); }
    public function inventories() { return $this->hasMany(Inventory::class, 'product_id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class, 'product_id'); }
    public function productUnits() { return $this->hasMany(ProductUnit::class, 'product_id'); }
    public function reviews() { return $this->hasMany(Review::class, 'product_id'); }
}
