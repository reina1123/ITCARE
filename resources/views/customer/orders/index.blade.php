@extends('layouts.app')
@section('content')
<section class="panel">
  <form class="filters" method="GET"><select name="status" aria-label="Status"><option value="">Semua status</option>
    @foreach (['pending','paid','processing','shipped','completed','cancelled'] as $s)<option @selected($status === $s)>{{ $s }}</option>@endforeach</select><button class="btn">Filter</button></form>
  <div class="scroll"><table><thead><tr><th>Nomor</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Bayar</th></tr></thead><tbody>
    @forelse ($orders as $o)<tr><td><a href="{{ route('customer.orders.show', $o) }}">{{ $o->order_number }}</a></td><td>{{ $o->created_at?->format('d M Y') }}</td><td>Rp{{ number_format($o->total, 0, ',', '.') }}</td><td><x-badge :status="$o->status" /></td><td><x-badge :status="$o->payment?->status ?? 'pending'" /></td></tr>
    @empty<tr><td colspan="5" class="empty">Belum ada pesanan.</td></tr>@endforelse
  </tbody></table></div>
  {{ $orders->links('partials.pagination') }}
</section>
@endsection
