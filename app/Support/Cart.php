<?php

namespace App\Support;

use App\Models\{Product, Store};

/** Keranjang di session: cart = [product_id => qty], cart_store = toko terpilih. */
class Cart
{
    public static function store(): ?Store
    {
        return Store::where('is_active', true)->find(session('cart_store')) ?? Store::where('is_active', true)->orderBy('id')->first();
    }

    public static function lines(?Store $store)
    {
        $cart = session('cart', []);
        return Product::with('images', 'inventories')->where('is_active', true)->whereIn('id', array_keys($cart))->get()
            ->map(function ($p) use ($cart, $store) {
                $stock = $store ? $p->stockAt($store->id) : 0;
                return (object) ['product' => $p, 'qty' => $cart[$p->id], 'stock' => $stock,
                    'subtotal' => $p->price * $cart[$p->id], 'ok' => $cart[$p->id] <= $stock];
            });
    }
}
