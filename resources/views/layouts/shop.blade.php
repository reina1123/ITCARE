<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Belanja') - ITCARE</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
<div class="top"><div class="wrap"><span>Gratis ongkir Semarang untuk belanja di atas Rp5.000.000</span><span>Servis dan garansi resmi di setiap toko ITCARE</span></div></div>

<header class="head"><div class="wrap">
  <a class="logo" href="{{ route('shop') }}"><i>+</i>ITCARE</a>
  <form class="search" method="GET" action="{{ route('shop') }}" role="search">
    <input name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama atau SKU" aria-label="Cari produk">
  </form>
  <nav class="nav">
    @auth
      <a class="btn line hide" href="{{ route('dashboard') }}">Dashboard</a>
    @else
      <a class="btn line hide" href="{{ route('login') }}">Masuk</a>
      <a class="btn line hide" href="{{ route('register') }}">Daftar</a>
    @endauth
    @if (! auth()->check() || auth()->user()->hasRole('customer'))
      <a class="btn line" href="{{ route('cart.index') }}">Keranjang <b>{{ array_sum(session('cart', [])) }}</b></a>
    @endif
  </nav>
</div></header>

<div class="wrap"><x-alert /></div>
@yield('content')
<footer><div class="wrap">© {{ date('Y') }} ITCARE. Marketplace, garansi, dan servis perangkat IT.</div></footer>
</body>
</html>
