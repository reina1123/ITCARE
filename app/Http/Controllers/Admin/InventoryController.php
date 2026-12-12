<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Inventory, Product, StockMovement, Store};
use App\Support\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate(['store_id' => 'nullable|integer', 'product_id' => 'nullable|integer', 'q' => 'nullable|string|max:100',
            'low' => 'nullable|boolean', 'form_product' => 'nullable|integer', 'form_store' => 'nullable|integer']);
        $limit = (int) config('itcare.low_stock');
        $q = trim($f['q'] ?? '');

        $scope = fn ($w) => $w
            ->when($f['store_id'] ?? null, fn ($x, $v) => $x->where('store_id', $v))
            ->when($f['product_id'] ?? null, fn ($x, $v) => $x->where('product_id', $v))
            ->when($q !== '', fn ($x) => $x->whereHas('product', fn ($p) => $p->where('name', 'like', "%$q%")->orWhere('sku', 'like', "%$q%")));

        $rows = $scope(Inventory::with('product', 'store'))
            ->when($f['low'] ?? false, fn ($w) => $w->where('stock', '<=', $limit))
            ->orderBy('stock')->orderBy('id')->paginate(15)->withQueryString();

        return $this->page('admin.inventories.index', 'Manajemen Stok', 'Stok per toko dan riwayat perubahannya.', [
            'rows' => $rows, 'limit' => $limit, 'f' => $f,
            'lowCount' => Inventory::where('stock', '<=', $limit)->count(),
            'movements' => $scope(StockMovement::with('product', 'store', 'user'))->latest('id')->paginate(10, ['*'], 'riwayat')->withQueryString(),
            'stores' => Store::orderBy('name')->get(), 'products' => Product::orderBy('name')->get(['id', 'name', 'sku']),
            'token' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'token' => 'required|uuid',
            'product_id' => 'required|exists:products,id',
            'store_id' => 'required|exists:stores,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1|max:100000',
            'reason' => 'required|string|min:3|max:255',
        ], ['required' => 'Lengkapi semua isian stok.', 'reason.min' => 'Alasan minimal 3 karakter.', 'quantity.min' => 'Jumlah minimal 1.']);

        // Cegah perubahan ganda akibat klik dua kali
        $key = "stock:{$r->user()->id}:{$d['token']}";
        if (! Cache::add($key, 1, 600)) {
            return redirect()->route('admin.inventories.index')->withErrors(['token' => 'Form ini sudah diproses.']);
        }
        try {
            $m = Stock::move((int) $d['product_id'], (int) $d['store_id'], $d['type'] === 'in' ? (int) $d['quantity'] : -$d['quantity'],
                $d['type'], $d['reason'], $r->user()->id);
        } catch (\Throwable $e) {
            Cache::forget($key);
            throw $e;
        }

        return redirect()->route('admin.inventories.index')->with('success', "Stok diperbarui: {$m->stock_before} menjadi {$m->stock_after}.");
    }
}
