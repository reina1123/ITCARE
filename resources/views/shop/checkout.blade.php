@extends('layouts.shop')
@section('title', 'Checkout')
@section('content')
<main class="wrap page">
  <h1>Checkout</h1>
  <div class="box">@foreach ($lines as $l)<div>{{ $l->qty }} × {{ $l->product->name }}: Rp{{ number_format($l->subtotal, 0, ',', '.') }}</div>@endforeach
    <div class="price">Total Rp{{ number_format($lines->sum('subtotal'), 0, ',', '.') }}</div>
    <p>Toko: <b>{{ $store->name }}</b>. <a href="{{ route('cart.index') }}">Ganti toko di keranjang</a></p></div>
  <form class="box fields" method="POST" action="{{ route('checkout.store') }}">@csrf
    <input type="hidden" name="token" value="{{ old('token', $token) }}"><input type="hidden" name="store_id" value="{{ $store->id }}">
    <label>Penerimaan<select name="delivery"><option value="pickup">Ambil di toko</option><option value="ship" @selected(old('delivery') === 'ship')>Kirim ke alamat</option></select></label>
    <label>Pembayaran<select name="method"><option value="transfer">Transfer bank</option><option value="ewallet">E-wallet</option><option value="cash">Bayar di toko (khusus ambil)</option></select></label>
    <label>Alamat tersimpan<select name="address_id"><option value="">Isi alamat baru</option>@foreach ($addresses as $a)<option value="{{ $a->id }}">{{ $a->label }}: {{ $a->address }}, {{ $a->city }}</option>@endforeach</select></label>
    <fieldset class="fields"><legend>Alamat baru (hanya untuk pengiriman)</legend>
      <label>Label (mis. Rumah)<input name="label" value="{{ old('label') }}"></label>
      <label>Penerima<input name="recipient" value="{{ old('recipient') }}"></label>
      <label>Telepon<input name="phone" value="{{ old('phone') }}"></label>
      <label>Alamat lengkap<input name="address" value="{{ old('address') }}"></label>
      <label>Kota<input name="city" value="{{ old('city') }}"></label>
      <label>Provinsi<input name="province" value="{{ old('province') }}"></label>
      <label>Kode pos<input name="postal_code" value="{{ old('postal_code') }}"></label>
    </fieldset>
    <button class="btn">Buat pesanan</button>
  </form>
</main>
@endsection
