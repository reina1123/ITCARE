@extends('layouts.app')
@section('content')
<section class="panel">
  <p><x-badge :status="$order->status" /> {{ $order->created_at?->format('d M Y H:i') }}</p>
  <p>{{ $order->notes }}</p>
  @if ($order->address)<p>{{ $order->address->recipient }} ({{ $order->address->phone }}), {{ $order->address->address }}, {{ $order->address->city }}, {{ $order->address->province }} {{ $order->address->postal_code }}</p>@endif
  @foreach ($order->items as $i)<div class="list"><span class="item">@if($i->product)<img src="{{ $i->product->imageUrl() }}" alt="">@endif {{ $i->quantity }} × {{ $i->product?->name }}</span><span>Rp{{ number_format($i->price * $i->quantity, 0, ',', '.') }}</span></div>@endforeach
  <div class="list"><strong>Total</strong><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></div>
  <p>Pembayaran: {{ $order->payment?->method }} <x-badge :status="$order->payment?->status ?? 'pending'" /></p>
  <a href="{{ route('customer.orders.index') }}">Kembali ke daftar pesanan</a>
</section>
@endsection
