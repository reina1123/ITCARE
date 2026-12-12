@extends('layouts.app')
@section('content')
<section class="panel">
  <form class="fields" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf @if ($product->exists) @method('PUT') @endif
    <label>Nama<input name="name" value="{{ old('name', $product->name) }}" maxlength="200" required></label>
    <label>SKU<input name="sku" value="{{ old('sku', $product->sku) }}" maxlength="60" required></label>
    <label>Kategori<select name="category_id" required>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
    <label>Harga (Rp)<input type="number" name="price" min="0" step="0.01" value="{{ old('price', $product->price) }}" required></label>
    <label>Garansi (bulan)<input type="number" name="warranty_months" min="0" max="120" value="{{ old('warranty_months', $product->warranty_months) }}" required></label>
    <label class="inline"><input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $product->is_active)> Aktif</label>
    <label class="wide">Deskripsi<textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea></label>
    <label class="wide">Spesifikasi (satu per baris, format Nama: Nilai)<textarea name="specs" rows="5">{{ old('specs', collect($product->specs)->map(fn ($v, $k) => $k.': '.(is_array($v) ? implode(', ', $v) : $v))->implode("\n")) }}</textarea></label>
    @foreach ($stores as $s)
      @php $stock = $product->exists ? $product->stockAt($s->id) : 0; @endphp
      <label>Stok {{ $s->name }}<input type="number" name="stock[{{ $s->id }}]" min="0" value="{{ old('stock.'.$s->id, $stock) }}"><input type="hidden" name="stock_old[{{ $s->id }}]" value="{{ old('stock_old.'.$s->id, $stock) }}"></label>
    @endforeach
    <label class="wide">Tambah gambar (maks. 5 file, JPG/PNG/WEBP, 2 MB per file)<input type="file" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple></label>
    <div class="wide"><button class="btn">Simpan produk</button> <a href="{{ route('admin.products.index') }}">Batal</a></div>
  </form>
</section>
@endsection
