@extends('layouts.app')
@section('content')
<section class="panel">
  <p><x-badge :status="$order->status" :type="\App\Models\Order::badgeType($order->status)" /> {{ $order->created_at?->format('d M Y H:i') }}</p>
  <p>{{ $order->user?->name }} ({{ $order->user?->email }}{{ $order->user?->phone ? ', '.$order->user->phone : '' }})</p>
  <p>{{ $order->notes }}</p>
  @if ($order->address)<p>{{ $order->address->recipient }} ({{ $order->address->phone }}), {{ $order->address->address }}, {{ $order->address->city }}, {{ $order->address->province }} {{ $order->address->postal_code }}</p>@endif
  @foreach ($order->items as $i)<div class="list"><span class="item">@if($i->product)<img src="{{ $i->product->imageUrl() }}" alt="">@endif {{ $i->quantity }} × {{ $i->product?->name ?? '-' }} @ Rp{{ number_format($i->price, 0, ',', '.') }}</span><span>Rp{{ number_format($i->price * $i->quantity, 0, ',', '.') }}</span></div>@endforeach
  <div class="list"><strong>Total</strong><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></div>
  @if ($order->payment)
    <p>Pembayaran: {{ $order->payment->method }} <x-badge :status="$order->payment->status" :type="\App\Models\Order::badgeType($order->payment->status)" />
    @if ($order->payment->paid_at) pada {{ $order->payment->paid_at->format('d M Y H:i') }}@endif @if ($order->payment->reference) (ref. {{ $order->payment->reference }})@endif</p>
  @else<p class="empty">Belum ada data pembayaran.</p>@endif
  <a href="{{ route('admin.orders.index') }}">Kembali ke daftar pesanan</a>
</section>
<section class="panel">
  <h3>Ubah status pesanan</h3>
  @if (! $order->store_id && in_array('cancelled', $statuses))<p class="empty">Toko pesanan ini tidak tercatat, jadi pembatalan tidak mengembalikan stok otomatis.</p>@endif
  @if ($statuses)
    <form class="filters" method="POST" action="{{ route('admin.orders.status', $order) }}" onsubmit="return confirm('Simpan perubahan status? Pembatalan tidak bisa diurungkan.')">
      @csrf @method('PATCH')
      <select name="status" aria-label="Status baru">@foreach ($statuses as $s)<option value="{{ $s }}">{{ ucfirst($s) }}</option>@endforeach</select>
      <input name="note" maxlength="255" placeholder="Catatan untuk pelanggan (opsional)" aria-label="Catatan">
      <button class="btn">Ubah status</button>
    </form>
  @elseif (in_array($order->status, ['completed', 'cancelled']))<p class="empty">Pesanan sudah final.</p>
  @else<p class="empty">Perbarui pembayaran lebih dulu.</p>@endif
</section>
<section class="panel">
  <h3>Ubah status pembayaran</h3>
  @if ($payments)
    <form class="filters" method="POST" action="{{ route('admin.orders.payment', $order) }}" onsubmit="return confirm('Simpan status pembayaran?')">
      @csrf @method('PATCH')
      <select name="payment_status" aria-label="Status pembayaran baru">@foreach ($payments as $s)<option value="{{ $s }}">{{ ucfirst($s) }}</option>@endforeach</select>
      <input name="reference" maxlength="100" placeholder="No. referensi (opsional)" aria-label="Referensi">
      <input name="note" maxlength="255" placeholder="Catatan (opsional)" aria-label="Catatan">
      <button class="btn">Ubah pembayaran</button>
    </form>
  @else<p class="empty">Tidak ada perubahan pembayaran yang tersedia.</p>@endif
</section>
<section class="panel">
  <h3>Riwayat transaksi</h3>
  @forelse ($order->statusLogs->sortByDesc('id') as $l)
    <div class="list"><span>{{ $l->field === 'payment' ? 'Pembayaran' : 'Pesanan' }}: {{ $l->from_value ? $l->from_value.' ke ' : '' }}<strong>{{ $l->to_value }}</strong>@if ($l->note) ({{ $l->note }})@endif</span><span>{{ $l->actor?->name ?? '-' }}, {{ $l->created_at?->format('d M Y H:i') }}</span></div>
  @empty<p class="empty">Belum ada riwayat perubahan untuk pesanan ini.</p>@endforelse
</section>
@endsection
