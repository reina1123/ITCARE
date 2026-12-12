@extends('layouts.app')
@section('content')
<section class="panel">
  <form class="filters" method="GET">
    <input name="q" value="{{ $f['q'] ?? '' }}" placeholder="Nama, email, atau telepon" aria-label="Cari">
    <select name="role_id" aria-label="Role"><option value="">Semua role</option>@foreach ($roles as $role)<option value="{{ $role->id }}" @selected(($f['role_id'] ?? null) == $role->id)>{{ $role->label }}</option>@endforeach</select>
    <select name="active" aria-label="Status"><option value="">Semua status</option><option value="1" @selected(($f['active'] ?? '') === '1')>Aktif</option><option value="0" @selected(($f['active'] ?? '') === '0')>Nonaktif</option></select>
    <button class="btn">Filter</button><a href="{{ route('admin.users.index') }}">Reset</a><a class="btn" href="{{ route('admin.users.create') }}">Tambah pengguna</a>
  </form>
  <div class="scroll"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Toko</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($users as $u)<tr>
      <td><strong>{{ $u->name }}</strong></td><td>{{ $u->email }}</td><td>{{ $u->role?->label ?? '-' }}</td><td>{{ $u->store?->name ?? '-' }}</td>
      <td><x-badge :status="$u->isInactive() ? 'nonaktif' : 'aktif'" :type="$u->isInactive() ? 'b' : 'g'" /></td>
      <td class="actions"><a href="{{ route('admin.users.edit', $u) }}">Ubah</a>
        @if (! $u->is($user))
          <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')<button class="link">{{ $u->isInactive() ? 'Aktifkan' : 'Nonaktifkan' }}</button></form>
          <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="link">Hapus</button></form>
        @else<span class="empty">(Anda)</span>@endif</td>
    </tr>@empty<tr><td colspan="6" class="empty">Pengguna tidak ditemukan.</td></tr>@endforelse
  </tbody></table></div>
  {{ $users->links('partials.pagination') }}
</section>
@endsection
