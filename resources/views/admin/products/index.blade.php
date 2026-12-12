@extends('layouts.app')
@section('content')
<section class="panel">
  <form class="filters" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="Nama atau SKU" aria-label="Cari">
    <select name="category" aria-label="Kategori"><option value="">Semua kategori</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select>
    <select name="active" aria-label="Status"><option value="">Semua status</option><option value="1" @selected(request('active') === '1')>Aktif</option><option value="0" @selected(request('active') === '0')>Nonaktif</option></select>
    <button class="btn">Filter</button><a href="{{ route('admin.products.index') }}">Reset</a><a class="btn" href="{{ route('admin.products.create') }}">Tambah produk</a>
  </form>
  <div class="scroll"><table><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($products as $p)<tr>
      <td><span class="item"><img src="{{ $p->imageUrl() }}" alt=""><a href="{{ route('admin.products.show', $p) }}">{{ $p->name }}</a></span></td>
      <td>{{ $p->category?->name }}</td><td>Rp{{ number_format($p->price, 0, ',', '.') }}</td><td>{{ (int) $p->inventories_sum_stock }}</td>
      <td><x-badge :status="$p->is_active ? 'aktif' : 'nonaktif'" :type="$p->is_active ? 'g' : 'b'" /></td>
      <td><a href="{{ route('admin.products.edit', $p) }}">Ubah</a>
        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="link">Hapus</button></form></td>
    </tr>@empty<tr><td colspan="6" class="empty">Produk tidak ditemukan.</td></tr>@endforelse
  </tbody></table></div>
  {{ $products->links('partials.pagination') }}
</section>
@endsection
