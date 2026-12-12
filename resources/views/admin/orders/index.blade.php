@extends('layouts.app')
@section('content')
<section class="panel">
  <form class="filters" method="GET">
    <input name="q" value="{{ $f['q'] ?? '' }}" placeholder="Nomor, nama, atau email" aria-label="Cari">
    <select name="status" aria-label="Status pesanan"><option value="">Semua status</option>@foreach (\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected(($f['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
    <select name="payment" aria-label="Status pembayaran"><option value="">Semua pembayaran</option>@foreach (['pending', 'paid', 'failed', 'refunded'] as $s)<option value="{{ $s }}" @selected(($f['payment'] ?? '') === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
    <label class="check">Dari <input type="date" name="from" value="{{ $f['from'] ?? '' }}"></label>
    <label class="check">Sampai <input type="date" name="to" value="{{ $f['to'] ?? '' }}"></label>
    <button class="btn">Filter</button><a href="{{ route('admin.orders.index') }}">Reset</a>
  </form>
  <div class="scroll"><table><thead><tr><th>Nomor</th><th>Tanggal</th><th>Pelanggan</th><th>Toko</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($orders as $o)<tr>
      <td><strong>{{ $o->order_number }}</strong></td><td>{{ $o->created_at?->format('d M Y H:i') }}</td><td>{{ $o->user?->name ?? '-' }}</td><td>{{ $o->store?->name ?? '-' }}</td>
      <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
      <td><x-badge :status="$o->status" :type="\App\Models\Order::badgeType($o->status)" /></td>
      <td>@if ($o->payment)<x-badge :status="$o->payment->status" :type="\App\Models\Order::badgeType($o->payment->status)" />@else - @endif</td>
      <td><a href="{{ route('admin.orders.show', $o) }}">Detail</a></td>
    </tr>@empty<tr><td colspan="8" class="empty">Tidak ada pesanan yang cocok.</td></tr>@endforelse
  </tbody></table></div>
  {{ $orders->links('partials.pagination') }}
</section>
@endsection
