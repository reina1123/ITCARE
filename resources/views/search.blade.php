@extends('layouts.app')
@section('content')
<section class="panel"><h3>Produk</h3>
  @forelse ($products as $p)<div class="list"><a href="{{ route('shop.show', $p->slug) }}">{{ $p->name }}</a><span>{{ $p->sku }} · Rp{{ number_format($p->price, 0, ',', '.') }}</span></div>
  @empty<p class="empty">Tidak ada produk.</p>@endforelse
  {{ $products->links('partials.pagination') }}
</section>
<section class="panel"><h3>Tiket servis</h3>
  @forelse ($tickets as $t)<div class="list"><span>{{ $t->ticket_number }} · {{ $t->device_name }}</span><x-badge :status="$t->status" /></div>
  @empty<p class="empty">Tidak ada tiket.</p>@endforelse
</section>
<section class="panel"><h3>Garansi</h3>
  @forelse ($warranties as $w)<div class="list"><span>{{ $w->warranty_number }} · {{ $w->productUnit?->product?->name }}</span><span>s.d. {{ $w->end_date->format('d M Y') }}</span></div>
  @empty<p class="empty">Tidak ada garansi.</p>@endforelse
</section>
@endsection
