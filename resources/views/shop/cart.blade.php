@extends('layouts.shop')
@section('title', 'Keranjang')
@section('content')
<main class="wrap page">
  <h1>Keranjang</h1>
  @if ($lines->isEmpty())
    <div class="empty">Keranjang masih kosong. <a href="{{ route('shop') }}">Pilih produk</a></div>
  @else
    <form class="box bar" method="POST" action="{{ route('cart.store') }}">@csrf @method('PATCH')
      <label for="st">Toko</label><select id="st" name="store_id">@foreach ($stores as $s)<option value="{{ $s->id }}" @selected($store?->id === $s->id)>{{ $s->name }}</option>@endforeach</select><button class="btn line">Ganti toko</button></form>
    @foreach ($lines as $l)
      <div class="box row-item">
        <img src="{{ $l->product->imageUrl() }}" alt="{{ $l->product->name }}">
        <div><b>{{ $l->product->name }}</b><br>Rp{{ number_format($l->subtotal, 0, ',', '.') }}
          @unless($l->ok)<div class="err">Stok di toko ini hanya {{ $l->stock }}.</div>@endunless</div>
        <form class="bar" method="POST" action="{{ route('cart.update', $l->product->id) }}">@csrf @method('PATCH')<input type="number" name="qty" value="{{ $l->qty }}" min="1" max="99" aria-label="Jumlah"><button class="btn line">Ubah</button></form>
        <form method="POST" action="{{ route('cart.remove', $l->product->id) }}">@csrf @method('DELETE')<button class="btn line">Hapus</button></form>
      </div>
    @endforeach
    <div class="price">Total Rp{{ number_format($lines->sum('subtotal'), 0, ',', '.') }}</div>
    @if ($lines->every('ok'))<a class="btn" href="{{ route('checkout.create') }}">{{ auth()->check() ? 'Lanjut ke checkout' : 'Masuk untuk checkout' }}</a>@endif
  @endif
</main>
@endsection
