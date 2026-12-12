<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') - ITCARE</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/itcare.css') }}">
</head>
<body>
<div class="auth">
  <aside class="auth-side">
    <div class="logo"><i>+</i>ITCARE</div>

    <div>
      <h1>@yield('hero')</h1>
      <p class="lead">@yield('lead')</p>
      <ul class="perks">
        <li><span class="tick">@include('partials.icon', ['n' => 'check'])</span>Garansi digital tercatat per unit perangkat</li>
        <li><span class="tick">@include('partials.icon', ['n' => 'check'])</span>Klaim dan booking servis tanpa antre berkas</li>
        <li><span class="tick">@include('partials.icon', ['n' => 'check'])</span>Pantau status perbaikan kapan saja</li>
      </ul>
    </div>

    <div>
      <div class="floats" aria-hidden="true">
        <div class="fcard a">
          <span class="chip">@include('partials.icon', ['n' => 'shield'])</span>
          <div><strong>Laptop Zenbook 14</strong><small>Garansi sampai 12 Mar 2028</small></div>
          <span class="pill">Aktif</span>
        </div>
        <div class="fcard b">
          <span class="chip">@include('partials.icon', ['n' => 'wrench'])</span>
          <div><strong>Servis SRV-2026-0001</strong><small>Diagnosis teknisi</small></div>
        </div>
      </div>
      <p class="auth-foot">© {{ date('Y') }} ITCARE. Marketplace, garansi, dan servis perangkat IT.</p>
    </div>
  </aside>

  <main class="auth-main">
    <div class="card">
      <div class="m-logo"><div class="logo"><i>+</i>ITCARE</div></div>
      @yield('form')
    </div>
  </main>
</div>
<script src="{{ asset('js/itcare.js') }}"></script>
</body>
</html>
