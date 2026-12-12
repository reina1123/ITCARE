@extends('layouts.auth')
@section('title', 'Daftar')
@section('hero')Satu akun untuk <span class="hl">semua perangkat</span> Anda.@endsection
@section('lead', 'Daftar gratis, lalu lihat garansi tiap unit dan pesan servis ke cabang terdekat.')

@section('form')
<h2>Buat akun baru</h2>
<p class="sub">Lengkapi data berikut. Akun baru terdaftar sebagai Customer.</p>

<form method="POST" action="{{ url('/register') }}" novalidate>
  @csrf
  <label for="name">Nama lengkap</label>
  <div class="field">
    @include('partials.icon', ['n' => 'user'])
    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama sesuai identitas" required autofocus>
  </div>
  @error('name')<div class="field-err" role="alert">{{ $message }}</div>@enderror

  <div class="row2">
    <div>
      <label for="email">Email</label>
      <div class="field">
        @include('partials.icon', ['n' => 'mail'])
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
      </div>
      @error('email')<div class="field-err" role="alert">{{ $message }}</div>@enderror
    </div>
    <div>
      <label for="phone">No. telepon</label>
      <div class="field">
        @include('partials.icon', ['n' => 'phone'])
        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xxxxxxxxxx" required>
      </div>
      @error('phone')<div class="field-err" role="alert">{{ $message }}</div>@enderror
    </div>
  </div>

  <label for="password">Kata sandi</label>
  <div class="field has-eye">
    @include('partials.icon', ['n' => 'lock'])
    <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
    <button type="button" class="eye" data-toggle-pass="password" aria-label="Tampilkan kata sandi">@include('partials.icon', ['n' => 'eye'])</button>
  </div>
  <div class="meter" id="meter" data-level="0"><span></span><span></span><span></span><span></span><b id="meter-text"></b></div>
  @error('password')<div class="field-err" role="alert">{{ $message }}</div>@enderror

  <label for="password_confirmation">Ulangi kata sandi</label>
  <div class="field has-eye">
    @include('partials.icon', ['n' => 'lock'])
    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ketik ulang kata sandi" required>
    <button type="button" class="eye" data-toggle-pass="password_confirmation" aria-label="Tampilkan kata sandi">@include('partials.icon', ['n' => 'eye'])</button>
  </div>

  <button class="btn full" type="submit">Daftar @include('partials.icon', ['n' => 'arrow'])</button>
</form>

<p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
