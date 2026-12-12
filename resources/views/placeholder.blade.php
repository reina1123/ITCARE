@extends('layouts.app')

@section('content')
<section class="panel" style="margin-top:18px">
  <div class="soon">
    <span class="tag">Segera hadir</span>
    <h3 style="margin:0">{{ $title }}</h3>
    <p class="empty">Tampilan menu ini sudah tersedia di sidebar. Fitur dan halamannya akan dibuat pada tahap pengembangan berikutnya.</p>
    <a class="btn" href="{{ route('dashboard') }}" style="margin-top:4px">Kembali ke dashboard</a>
  </div>
</section>
@endsection
