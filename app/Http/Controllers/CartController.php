<?php

namespace App\Http\Controllers;

use App\Models\{Inventory, Product, Store};
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    // Tamu boleh mengisi keranjang; akun non-customer tidak.
    private function guard(Request $r): void
    {
        abort_if($r->user() && ! $r->user()->hasRole('customer'), 403, 'Keranjang hanya untuk customer.');
    }

    public function index(Request $r)
    {
        $this->guard($r);
        $store = Cart::store();
        return view('shop.cart', ['store' => $store, 'lines' => Cart::lines($store), 'stores' => Store::where('is_active', true)->get()]);
    }

    public function add(Request $r)
    {
        $this->guard($r);
        $d = $r->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->where('is_active', 1)],
            'store_id' => ['required', Rule::exists('stores', 'id')->where('is_active', 1)],
            'qty' => 'required|integer|min:1|max:99',
        ]);
        session(['cart_store' => (int) $d['store_id']]);
        return $this->put((int) $d['product_id'], session("cart.{$d['product_id']}", 0) + $d['qty'], 'Produk masuk keranjang.');
    }

    public function update(Request $r, Product $product)
    {
        $this->guard($r);
        $d = $r->validate(['qty' => 'required|integer|min:1|max:99']);
        return $this->put($product->id, (int) $d['qty'], 'Jumlah diperbarui.');
    }

    public function remove(Request $r, Product $product)
    {
        $this->guard($r);
        session()->forget("cart.{$product->id}");
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function changeStore(Request $r)
    {
        $this->guard($r);
        $d = $r->validate(['store_id' => ['required', Rule::exists('stores', 'id')->where('is_active', 1)]]);
        session(['cart_store' => (int) $d['store_id']]);
        return back();
    }

    private function put(int $id, int $qty, string $message)
    {
        $stock = (int) Inventory::where('product_id', $id)->where('store_id', Cart::store()?->id)->value('stock');
        if ($qty > $stock || $qty > 99) {
            return back()->withErrors(['qty' => "Jumlah melebihi stok toko terpilih (tersedia $stock, maksimal 99)."]);
        }
        session()->put("cart.$id", $qty);
        return back()->with('success', $message);
    }
}
