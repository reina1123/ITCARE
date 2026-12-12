@extends('layouts.app')
@section('content')
<section class="panel">
  @forelse ($items as $n)
    <div class="list"><div><strong>{{ $n->title }}</strong><p>{{ $n->body }}</p></div>
      @if (! $n->read_at)
        <form method="POST" action="{{ route('notifications.read', $n) }}">@csrf @method('PATCH')<button class="btn">Tandai dibaca</button></form>
      @else<span>Dibaca</span>@endif
    </div>
  @empty<p class="empty">Belum ada notifikasi.</p>@endforelse
  {{ $items->links('partials.pagination') }}
</section>
@endsection
