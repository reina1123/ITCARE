@extends('layouts.auth')
@section('title', 'Masuk')
@section('hero')Beli perangkat IT, <span class="hl">garansi dan servisnya</span> ikut tercatat.@endsection
@section('lead', 'Satu akun untuk berbelanja, memeriksa garansi, mengajukan klaim, dan memantau perbaikan perangkat Anda.')

@section('form')
<h2>Selamat datang kembali</h2>
<p class="sub">Masuk untuk melanjutkan ke akun ITCARE Anda.</p>

<form method="POST" action="{{ url('/login') }}" novalidate>
  @csrf
  <label for="email">Email</label>
  <div class="field">
    @include('partials.icon', ['n' => 'mail'])
    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required autofocus>
  </div>
  @error('email')<div class="field-err" role="alert">{{ $message }}</div>@enderror

  <label for="password">Kata sandi</label>
  <div class="field has-eye">
    @include('partials.icon', ['n' => 'lock'])
    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
    <button type="button" class="eye" data-toggle-pass="password" aria-label="Tampilkan kata sandi">@include('partials.icon', ['n' => 'eye'])</button>
  </div>
  @error('password')<div class="field-err" role="alert">{{ $message }}</div>@enderror

  <div class="row-between">
    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
  </div>

  <button class="btn full" type="submit">Masuk @include('partials.icon', ['n' => 'arrow'])</button>
</form>

<p class="alt">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
@endsection
