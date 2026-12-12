@extends('layouts.app')
@section('content')
@if ($lowCount)
  <div class="alert warn" role="status">{{ $lowCount }} stok menipis ({{ $limit }} atau kurang). <a href="{{ route('admin.inventories.index', ['low' => 1]) }}">Tampilkan</a></div>
@endif
<section class="panel" id="ubah-stok">
  <h3>Ubah stok</h3>
  <form class="fields" method="POST" action="{{ route('admin.inventories.store') }}">
    @csrf <input type="hidden" name="token" value="{{ $token }}">
    <label>Produk<select name="product_id" required><option value="">Pilih produk</option>@foreach ($products as $p)<option value="{{ $p->id }}" @selected(old('product_id', $f['form_product'] ?? null) == $p->id)>{{ $p->name }} ({{ $p->sku }})</option>@endforeach</select></label>
    <label>Toko<select name="store_id" required><option value="">Pilih toko</option>@foreach ($stores as $s)<option value="{{ $s->id }}" @selected(old('store_id', $f['form_store'] ?? null) == $s->id)>{{ $s->name }}</option>@endforeach</select></label>
    <label>Jenis<select name="type"><option value="in" @selected(old('type') === 'in')>Tambah stok</option><option value="out" @selected(old('type') === 'out')>Kurangi stok</option></select></label>
    <label>Jumlah<input type="number" name="quantity" min="1" max="100000" value="{{ old('quantity') }}" required></label>
    <label class="wide">Alasan<input name="reason" minlength="3" maxlength="255" value="{{ old('reason') }}" placeholder="Contoh: barang datang dari pemasok" required></label>
    <div><button class="btn">Simpan perubahan</button></div>
  </form>
</section>
<section class="panel">
  <h3>Stok per toko</h3>
  <form class="filters" method="GET">
    <input name="q" value="{{ $f['q'] ?? '' }}" placeholder="Nama atau SKU" aria-label="Cari produk">
    <select name="store_id" aria-label="Toko"><option value="">Semua toko</option>@foreach ($stores as $s)<option value="{{ $s->id }}" @selected(($f['store_id'] ?? null) == $s->id)>{{ $s->name }}</option>@endforeach</select>
    <select name="product_id" aria-label="Produk"><option value="">Semua produk</option>@foreach ($products as $p)<option value="{{ $p->id }}" @selected(($f['product_id'] ?? null) == $p->id)>{{ $p->name }}</option>@endforeach</select>
    <label class="check"><input type="checkbox" name="low" value="1" @checked($f['low'] ?? false)> Hanya menipis</label>
    <button class="btn">Filter</button><a href="{{ route('admin.inventories.index') }}">Reset</a>
  </form>
  <div class="scroll"><table><thead><tr><th>Produk</th><th>Toko</th><th>Stok</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($rows as $i)<tr>
      <td>{{ $i->product?->name ?? '-' }}</td><td>{{ $i->store?->name ?? '-' }}</td><td><strong>{{ $i->stock }}</strong></td>
      <td>@if ($i->stock <= 0)<span class="tag b">Habis</span>@elseif ($i->stock <= $limit)<span class="tag w">Menipis</span>@else<span class="tag g">Aman</span>@endif</td>
      <td><a href="{{ route('admin.inventories.index', ['form_product' => $i->product_id, 'form_store' => $i->store_id]) }}#ubah-stok">Ubah stok</a></td>
    </tr>@empty<tr><td colspan="5" class="empty">Tidak ada stok yang cocok.</td></tr>@endforelse
  </tbody></table></div>
  {{ $rows->links('partials.pagination') }}
</section>
<section class="panel">
  <h3>Riwayat perubahan stok</h3>
  <div class="scroll"><table><thead><tr><th>Waktu</th><th>Produk</th><th>Toko</th><th>Jenis</th><th>Jumlah</th><th>Stok</th><th>Alasan</th><th>Oleh</th></tr></thead><tbody>
    @forelse ($movements as $m)<tr>
      <td>{{ $m->created_at?->format('d M Y H:i') }}</td><td>{{ $m->product?->name ?? '-' }}</td><td>{{ $m->store?->name ?? '-' }}</td>
      <td>{{ \App\Models\StockMovement::TYPES[$m->type] ?? $m->type }}</td><td>{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
      <td>{{ $m->stock_before }} ke {{ $m->stock_after }}</td><td class="wrap">{{ $m->reason }}</td><td>{{ $m->user?->name ?? '-' }}</td>
    </tr>@empty<tr><td colspan="8" class="empty">Belum ada perubahan stok yang tercatat.</td></tr>@endforelse
  </tbody></table></div>
  {{ $movements->links('partials.pagination') }}
</section>
@endsection
