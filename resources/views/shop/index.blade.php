@extends('layouts.shop')
@section('content')
<section class="hero"><div class="wrap">
  <div>
    <h1>Beli perangkat IT, garansi dan servisnya ikut tercatat.</h1>
    <p>Laptop, komponen PC, penyimpanan, printer, dan jaringan. Setiap produk bergaransi dan bisa diservis di toko ITCARE Semarang.</p>
    <a class="btn" href="#produk">Lihat produk</a><a class="btn ghost" href="#toko">Cari toko</a>
  </div>
  <div>
    <div class="perk"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 4.5 3.2 8 8 9 4.8-1 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg><div><b>Garansi hingga 36 bulan</b><span>Masa garansi tertera di setiap produk</span></div></div>
    <div class="perk"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h13v10H3zM16 10h3l2 3v4h-5"/><circle cx="7.5" cy="18" r="1.5"/><circle cx="17.5" cy="18" r="1.5"/></svg><div><b>Ambil di toko</b><span>Stok mengikuti data di tiap cabang</span></div></div>
    <div class="perk"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.7 2.7-2.4-.6-.6-2.4z"/></svg><div><b>Riwayat pembelian di akun</b><span>Pesanan tercatat dengan nomor ITC</span></div></div>
  </div>
</div></section>

<main class="wrap" id="produk">
  <form class="bar" method="GET" action="{{ route('shop') }}#produk">
    <input name="q" value="{{ request('q') }}" placeholder="Cari produk" aria-label="Kata kunci">
    <select name="category" aria-label="Kategori"><option value="">Semua kategori</option>
      @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select>
    <input name="min" type="number" min="0" value="{{ request('min') }}" placeholder="Harga min" aria-label="Harga minimum">
    <input name="max" type="number" min="0" value="{{ request('max') }}" placeholder="Harga maks" aria-label="Harga maksimum">
    <select name="sort" aria-label="Urutkan"><option value="">Terbaru</option>
      <option value="lo" @selected(request('sort') === 'lo')>Harga terendah</option><option value="hi" @selected(request('sort') === 'hi')>Harga tertinggi</option></select>
    <button class="btn">Terapkan</button><a href="{{ route('shop') }}#produk">Reset</a>
  </form>
  <div class="grid">
    @forelse ($products as $p)
      <article class="card">
        <a class="thumb" href="{{ route('shop.show', $p->slug) }}"><img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" loading="lazy"></a>
        <div class="body"><h3><a href="{{ route('shop.show', $p->slug) }}">{{ $p->name }}</a></h3>
          <span class="cat">Garansi {{ $p->warranty_months }} bulan</span>
          <span class="stock">{{ $p->inventories_sum_stock ? 'Stok total: '.$p->inventories_sum_stock : 'Stok habis' }}</span>
          <div class="price">Rp{{ number_format($p->price, 0, ',', '.') }}</div>
          <a class="btn" href="{{ route('shop.show', $p->slug) }}">Lihat detail</a></div>
      </article>
    @empty<div class="empty">Produk tidak ditemukan. Ubah kata kunci atau filter.</div>@endforelse
  </div>
  {{ $products->links('partials.pagination') }}
</main>
<section class="stores" id="toko"><div class="wrap"><h2>Toko ITCARE</h2><div class="sgrid">
  @foreach ($stores as $s)<div class="store"><b>{{ $s->name }}</b><span>{{ $s->address }}, {{ $s->city }}<br>Telp. {{ $s->phone }}</span></div>@endforeach
</div></div></section>
@endsection
