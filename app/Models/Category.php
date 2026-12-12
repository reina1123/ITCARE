<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['parent_id', 'name', 'slug'];
    /** ID kategori ini beserta seluruh subkategorinya. */
    public function branchIds(): array
    {
        $all = static::get(['id', 'parent_id']);
        $ids = [$this->id];
        for ($i = 0; $i < count($ids); $i++) {
            foreach ($all->where('parent_id', $ids[$i]) as $c) {
                if (! in_array($c->id, $ids)) $ids[] = $c->id;
            }
        }
        return $ids;
    }
    public function parent() { return $this->belongsTo(Category::class, 'parent_id'); }
    public function products() { return $this->hasMany(Product::class, 'category_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
}
