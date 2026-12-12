@extends('layouts.app')
@section('content')
<section class="panel">
  <form class="fields" method="POST" action="{{ $target->exists ? route('admin.users.update', $target) : route('admin.users.store') }}">
    @csrf @if ($target->exists) @method('PUT') @endif
    <label>Nama<input name="name" value="{{ old('name', $target->name) }}" maxlength="150" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email', $target->email) }}" maxlength="255" required></label>
    <label>Telepon<input name="phone" value="{{ old('phone', $target->phone) }}" maxlength="20"></label>
    <label>Role<select name="role_id" required>@foreach ($roles as $role)<option value="{{ $role->id }}" @selected(old('role_id', $target->role_id) == $role->id)>{{ $role->label }}</option>@endforeach</select></label>
    <label>Toko (wajib untuk staff dan teknisi)<select name="store_id"><option value="">Tanpa toko</option>@foreach ($stores as $s)<option value="{{ $s->id }}" @selected(old('store_id', $target->store_id) == $s->id)>{{ $s->name }}</option>@endforeach</select></label>
    <label>Kata sandi {{ $target->exists ? '(kosongkan jika tetap)' : '' }}<input type="password" name="password" minlength="8" autocomplete="new-password" @required(! $target->exists)></label>
    <label>Ulangi kata sandi<input type="password" name="password_confirmation" autocomplete="new-password" @required(! $target->exists)></label>
    <label class="inline"><input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : ($target->exists ? ! $target->isInactive() : true))> Akun aktif</label>
    <div class="wide"><button class="btn">Simpan pengguna</button> <a href="{{ route('admin.users.index') }}">Batal</a></div>
  </form>
</section>
@endsection
