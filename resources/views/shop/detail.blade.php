@extends('layouts.shop')
@section('title', $product->name)
@section('content')
<main class="wrap two">
  <div>
    <div class="thumb box"><img id="main" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"></div>
    <div class="thumbs">
      @foreach ($product->images->sortByDesc('is_primary') as $img)
        <button type="button" onclick="document.getElementById('main').src=this.firstElementChild.src" aria-label="Tampilkan gambar {{ $loop->iteration }}"><img src="{{ $product->imageUrl($img) }}" alt=""></button>
      @endforeach
    </div>
  </div>
  <div>
    <h1>{{ $product->name }}</h1>
    <p class="cat">{{ $product->category?->name }}, SKU {{ $product->sku }}</p>
    <div class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
    <p>Garansi {{ $product->warranty_months }} bulan.</p>
    <h3>Stok per toko</h3>
    <ul>@foreach ($stores as $s)<li>{{ $s->name }}: {{ $product->stockAt($s->id) }} unit</li>@endforeach</ul>
    @if (! auth()->check() || auth()->user()->hasRole('customer'))
      <form class="box fields" method="POST" action="{{ route('cart.add') }}">@csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <label>Toko<select name="store_id">@foreach ($stores as $s)<option value="{{ $s->id }}" @selected(session('cart_store') == $s->id) @disabled(! $product->stockAt($s->id))>{{ $s->name }}</option>@endforeach</select></label>
        <label>Jumlah<input type="number" name="qty" value="1" min="1" max="99" required></label>
        <button class="btn">Tambah ke keranjang</button>
      </form>
    @endif
    <p>{!! nl2br(e($product->description)) !!}</p>
    @if ($product->specs)<h3>Spesifikasi</h3><table>@foreach ($product->specs as $k => $v)<tr><th>{{ $k }}</th><td>{{ is_array($v) ? implode(', ', $v) : $v }}</td></tr>@endforeach</table>@endif
  </div>
</main>
@endsection
