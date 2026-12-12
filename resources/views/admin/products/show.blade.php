@extends('layouts.app')
@section('content')
<section class="panel">
  <p><x-badge :status="$product->is_active ? 'aktif' : 'nonaktif'" /> <a href="{{ route('admin.products.edit', $product) }}">Ubah produk dan tambah gambar</a></p>
  <p>SKU {{ $product->sku }}, {{ $product->category?->name }}, Rp{{ number_format($product->price, 0, ',', '.') }}, garansi {{ $product->warranty_months }} bulan.</p>
  <p>{{ $product->description }}</p>
  @foreach ($product->specs ?? [] as $k => $v)<div class="list"><span>{{ $k }}</span><span>{{ is_array($v) ? implode(', ', $v) : $v }}</span></div>@endforeach
  @foreach ($product->inventories as $inv)<div class="list"><span>Stok {{ $inv->store?->name }}</span><span>{{ $inv->stock }}</span></div>@endforeach
</section>
<section class="panel"><h3>Gambar</h3>
  <div class="gallery">
    @forelse ($product->images as $img)
      <figure><img src="{{ $product->imageUrl($img) }}" alt="">
        @if ($img->is_primary)<span class="tag g">Utama</span>@else
          <form method="POST" action="{{ route('admin.products.images.primary', [$product, $img]) }}">@csrf @method('PATCH')<button class="link">Jadikan utama</button></form>@endif
        <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $img]) }}" onsubmit="return confirm('Hapus gambar ini?')">@csrf @method('DELETE')<button class="link">Hapus gambar</button></form>
      </figure>
    @empty<img src="{{ asset('images/no-image.svg') }}" alt="Belum ada gambar" width="240">@endforelse
  </div>
</section>
@endsection
