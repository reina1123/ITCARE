@extends('layouts.app')
@section('content')
<section class="panel"><h3>{{ $editing ? 'Ubah kategori' : 'Tambah kategori' }}</h3>
  <form class="filters" method="POST" action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}">
    @csrf @if ($editing) @method('PUT') @endif
    <input name="name" value="{{ old('name', $editing?->name) }}" placeholder="Nama kategori" maxlength="100" required>
    <select name="parent_id" aria-label="Induk"><option value="">Tanpa induk</option>@foreach ($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id', $editing?->parent_id) == $p->id)>{{ $p->name }}</option>@endforeach</select>
    <button class="btn">Simpan</button>@if ($editing)<a href="{{ route('admin.categories.index') }}">Batal</a>@endif
  </form>
</section>
<section class="panel">
  <form class="filters" method="GET" action="{{ route('admin.categories.index') }}"><input name="q" value="{{ request('q') }}" placeholder="Cari kategori"><button class="btn">Cari</button></form>
  <div class="scroll"><table><thead><tr><th>Nama</th><th>Induk</th><th>Produk</th><th>Sub</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->parent?->name ?? '-' }}</td><td>{{ $c->products_count }}</td><td>{{ $c->children_count }}</td>
      <td><a href="{{ route('admin.categories.edit', $c) }}">Ubah</a>
        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="link">Hapus</button></form></td></tr>
    @empty<tr><td colspan="5" class="empty">Tidak ada kategori.</td></tr>@endforelse
  </tbody></table></div>
  {{ $categories->links('partials.pagination') }}
</section>
@endsection
