<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product, Store};
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->string('q'));
        $category = Category::find($request->integer('category'));
        $query = Product::with('images')->withSum('inventories', 'stock')->where('is_active', true)
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$q%")->orWhere('sku', 'like', "%$q%")))
            ->when($category, fn ($w) => $w->whereIn('category_id', $category->branchIds()));
        foreach (['min' => '>=', 'max' => '<='] as $key => $op) {
            if (is_numeric($request->query($key))) $query->where('price', $op, (float) $request->query($key));
        }
        match ($request->query('sort')) {
            'lo' => $query->orderBy('price'),
            'hi' => $query->orderByDesc('price'),
            default => $query->orderByDesc('id'),
        };

        return view('shop.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'stores' => Store::where('is_active', true)->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('shop.detail', [
            'product' => $product->load('images', 'inventories', 'category'),
            'stores' => Store::where('is_active', true)->get(),
        ]);
    }
}
