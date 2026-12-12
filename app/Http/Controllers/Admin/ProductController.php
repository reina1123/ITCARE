<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Inventory, Product, ProductImage, Store};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->string('q'));
        $category = Category::find($r->integer('category'));
        $products = Product::with('images', 'category')->withSum('inventories', 'stock')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$q%")->orWhere('sku', 'like', "%$q%")))
            ->when($category, fn ($w) => $w->whereIn('category_id', $category->branchIds()))
            ->when(in_array($r->query('active'), ['0', '1'], true), fn ($w) => $w->where('is_active', $r->query('active')))
            ->latest('id')->paginate(10)->withQueryString();
        return $this->page('admin.products.index', 'Produk & Stok', 'Kelola katalog toko.', compact('products') + ['categories' => Category::orderBy('name')->get()]);
    }

    public function create() { return $this->form(new Product(['warranty_months' => 12, 'is_active' => true])); }
    public function edit(Product $product) { return $this->form($product); }

    private function form(Product $product)
    {
        return $this->page('admin.products.form', $product->exists ? 'Ubah produk' : 'Tambah produk', 'Data, gambar, dan stok per toko.', [
            'product' => $product, 'categories' => Category::orderBy('name')->get(), 'stores' => Store::orderBy('id')->get(),
        ]);
    }

    public function show(Product $product)
    {
        return $this->page('admin.products.show', $product->name, 'Detail produk dan gambar.', [
            'product' => $product->load('images', 'category', 'inventories.store'),
        ]);
    }

    public function store(Request $r) { return $this->save($r, new Product); }
    public function update(Request $r, Product $product) { return $this->save($r, $product); }

    private function save(Request $r, Product $product)
    {
        $d = $r->validate([
            'name' => 'required|string|max:200',
            'sku' => ['required', 'string', 'max:60', Rule::unique('products')->ignore($product->id)],
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0|max:9999999999',
            'description' => 'nullable|string|max:5000',
            'specs' => 'nullable|string|max:5000',
            'warranty_months' => 'required|integer|min:0|max:120',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'stock' => 'array', 'stock.*' => 'nullable|integer|min:0|max:100000',
            'stock_old' => 'array', 'stock_old.*' => 'integer',
        ], ['images.*.max' => 'Ukuran tiap gambar maksimal 2 MB.', 'images.*.mimes' => 'Gambar harus JPG, PNG, atau WEBP.', 'sku.unique' => 'SKU sudah dipakai.']);

        $specs = [];
        foreach (preg_split('/\R/', $d['specs'] ?? '') as $line) {
            [$k, $v] = array_pad(explode(':', $line, 2), 2, '');
            if (trim($k) !== '') $specs[trim($k)] = trim($v);
        }

        DB::transaction(function () use ($r, $d, $product, $specs) {
            if (! $product->exists) {
                $slug = $base = Str::slug($d['name']) ?: 'produk';
                for ($i = 2; Product::where('slug', $slug)->exists(); $i++) $slug = "$base-$i";
                $product->slug = $slug;
            }
            $product->fill(collect($d)->only(['name', 'sku', 'category_id', 'price', 'description', 'warranty_months'])->all()
                + ['specs' => $specs ?: null, 'is_active' => $r->boolean('is_active')])->save();

            // Terapkan selisih perubahan agar penjualan yang terjadi saat form terbuka tidak tertimpa
            foreach (Store::pluck('id') as $storeId) {
                $new = $d['stock'][$storeId] ?? null;
                if ($new === null) continue;
                $inv = Inventory::where('product_id', $product->id)->where('store_id', $storeId)->lockForUpdate()->first();
                if (! $inv) {
                    Inventory::create(['product_id' => $product->id, 'store_id' => $storeId, 'stock' => $new]);
                } elseif (($delta = $new - (int) ($d['stock_old'][$storeId] ?? $inv->stock)) !== 0) {
                    $inv->update(['stock' => max(0, $inv->stock + $delta)]);
                }
            }

            foreach ($r->file('images', []) as $file) {
                $product->images()->create(['path' => $file->store('products', 'public'),
                    'is_primary' => ! $product->images()->where('is_primary', true)->exists()]);
            }
        });
        return redirect()->route('admin.products.show', $product)->with('success', 'Produk disimpan.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists() || $product->productUnits()->exists()) {
            $product->update(['is_active' => false]);
            return back()->with('success', 'Produk punya riwayat transaksi, jadi dinonaktifkan (tidak dihapus).');
        }
        $images = $product->images;
        $product->delete();
        $images->each(fn ($i) => $this->removeFile($i->path));
        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    public function primary(Product $product, ProductImage $image)
    {
        abort_unless((int) $image->product_id === (int) $product->id, 404);
        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });
        return back()->with('success', 'Gambar utama diganti.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_unless((int) $image->product_id === (int) $product->id, 404);
        $image->delete();
        $this->removeFile($image->path);
        if ($image->is_primary) $product->images()->orderBy('id')->first()?->update(['is_primary' => true]);
        return back()->with('success', 'Gambar dihapus.');
    }

    private function removeFile(string $path): void
    {
        if (! ProductImage::where('path', $path)->exists()) Storage::disk('public')->delete($path);
    }
}
