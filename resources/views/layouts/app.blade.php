<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title }} - ITCARE</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/itcare.css') }}">
</head>
<body>
@php
  $roleKey = $user->role->name;
  $groups = config("itcare_ui.groups.$roleKey", []);
@endphp
<div class="app">
  <aside class="sidebar" id="sidebar" aria-label="Menu utama">
    <div class="logo"><i>+</i>ITCARE</div>

    <nav class="nav">
      @foreach ($menu as $m)
        @php
          $isDash = $m['slug'] === 'dashboard';
          $own = config('itcare.routes.' . $m['slug']);
          $href = $isDash ? route('dashboard') : ($own ? route($own) : route('page', $m['slug']));
          $active = $isDash ? request()->routeIs('*.dashboard') : ($own ? request()->routeIs(str_replace('.index', '.*', $own)) : request()->is('app/' . $m['slug']));
        @endphp
        @if (isset($groups[$m['slug']]))
          <div class="nav-group">{{ $groups[$m['slug']] }}</div>
        @endif
        <a href="{{ $href }}" class="navlink" @if($active) aria-current="page" @endif>
          @include('partials.icon', ['n' => $m['icon']])<span>{{ $m['label'] }}</span>
        </a>
      @endforeach
    </nav>

    <div class="who">
      <div class="av">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
      <div class="meta"><strong>{{ $user->name }}</strong><span>{{ $roleLabel }}</span></div>
      <form method="POST" action="{{ route('logout') }}" style="display:contents">
        @csrf
        <button type="submit" aria-label="Keluar">@include('partials.icon', ['n' => 'logout'])</button>
      </form>
    </div>
  </aside>
  <div class="scrim" id="scrim"></div>

  <main class="main">
    <header class="topbar">
      <button type="button" class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">@include('partials.icon', ['n' => 'menu'])</button>
      <form class="search" role="search" method="GET" action="{{ route('search') }}">
        @include('partials.icon', ['n' => 'search'])
        <input type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Cari produk, garansi, atau tiket servis" aria-label="Pencarian">
      </form>
      <div class="sp"></div>
      <a href="{{ route('notifications') }}" class="iconbtn" aria-label="Notifikasi">@include('partials.icon', ['n' => 'bell'])@if($unread)<span class="dot"></span>@endif</a>
      <div class="chipuser">
        <div class="av">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
        <div><strong>{{ \Illuminate\Support\Str::words($user->name, 1, '') }}</strong><span>{{ $roleLabel }}</span></div>
      </div>
    </header>

    @hasSection('banner')
      @yield('banner')
    @else
      <div class="pagehead"><h2>{{ $title }}</h2><p>{{ $sub }}</p></div>
    @endif

    <x-alert />
    @yield('content')
  </main>
</div>
<script src="{{ asset('js/itcare.js') }}"></script>
</body>
</html>
