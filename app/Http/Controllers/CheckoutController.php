<?php

namespace App\Http\Controllers;

use App\Models\{Inventory, Order, Product, Store, UserAddress};
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule, ValidationException};

class CheckoutController extends Controller
{
    public function create(Request $r)
    {
        $store = Cart::store();
        $lines = Cart::lines($store);
        if ($lines->isEmpty() || $lines->contains('ok', false)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Periksa keranjang: kosong atau stok toko tidak cukup.']);
        }
        return view('shop.checkout', ['store' => $store, 'lines' => $lines, 'token' => (string) Str::uuid(),
            'addresses' => $r->user()->addresses()->orderByDesc('is_default')->get()]);
    }

    public function store(Request $r)
    {
        $user = $r->user();
        $needNew = fn () => $r->input('delivery') === 'ship' && ! $r->filled('address_id');
        $new = fn (int $max) => [Rule::requiredIf($needNew), 'nullable', 'string', "max:$max"];
        $d = $r->validate([
            'token' => 'required|uuid',
            'store_id' => ['required', Rule::exists('stores', 'id')->where('is_active', 1)],
            'delivery' => 'required|in:pickup,ship',
            'method' => ['required', Rule::in($r->input('delivery') === 'ship' ? ['transfer', 'ewallet'] : ['transfer', 'ewallet', 'cash'])],
            'address_id' => ['nullable', Rule::exists('user_addresses', 'id')->where('user_id', $user->id)],
            'label' => $new(50), 'recipient' => $new(150), 'phone' => $new(30), 'address' => $new(500),
            'city' => $new(100), 'province' => $new(100), 'postal_code' => 'nullable|string|max:10',
        ], ['method.in' => 'Bayar di toko hanya untuk ambil di toko.', 'required' => 'Lengkapi semua data alamat.']);

        $cart = session('cart', []);
        if (! $cart) return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang kosong.']);

        // Cegah pesanan ganda akibat tombol diklik dua kali
        $key = "checkout:{$user->id}:{$d['token']}";
        if (! Cache::add($key, 1, 600)) return redirect()->route('customer.orders.index');

        try {
            $order = DB::transaction(function () use ($d, $user, $cart) {
                $store = Store::findOrFail($d['store_id']);
                $addressId = null;
                if ($d['delivery'] === 'ship') {
                    $addressId = $d['address_id'] ?? UserAddress::create(['user_id' => $user->id] + collect($d)
                        ->only(['label', 'recipient', 'phone', 'address', 'city', 'province', 'postal_code'])->all())->id;
                }
                $order = Order::create([
                    'order_number' => 'TMP-' . Str::random(12), 'user_id' => $user->id, 'address_id' => $addressId,
                    'total' => 0, 'status' => 'pending',
                    'notes' => ($d['delivery'] === 'ship' ? 'Dikirim dari toko: ' : 'Ambil di toko: ') . $store->name,
                ]);
                $total = 0;
                ksort($cart); // urutan kunci tetap untuk menghindari deadlock
                foreach ($cart as $productId => $qty) {
                    $product = Product::where('is_active', true)->find($productId);
                    $inv = Inventory::where('product_id', $productId)->where('store_id', $store->id)->lockForUpdate()->first();
                    if (! $product || ! $inv || $qty < 1 || $inv->stock < $qty) {
                        throw ValidationException::withMessages(['cart' => 'Stok ' . ($product->name ?? 'produk') . " di {$store->name} tidak mencukupi."]);
                    }
                    $inv->decrement('stock', $qty);
                    $order->items()->create(['product_id' => $productId, 'quantity' => $qty, 'price' => $product->price]);
                    $total += $product->price * $qty;
                }
                $order->update(['order_number' => sprintf('ITC-%s-%04d', now()->year, $order->id), 'total' => $total]);
                $order->payment()->create(['method' => $d['method'], 'amount' => $total, 'status' => 'pending']);
                $user->notifications()->create(['title' => 'Pesanan dibuat', 'type' => 'order',
                    'body' => "Pesanan {$order->order_number} menunggu pembayaran."]);
                return $order;
            }, 3);
        } catch (\Throwable $e) {
            Cache::forget($key);
            if ($e instanceof ValidationException) return redirect()->route('cart.index')->withErrors($e->errors());
            throw $e;
        }

        session()->forget('cart');
        return redirect()->route('customer.orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }
}
