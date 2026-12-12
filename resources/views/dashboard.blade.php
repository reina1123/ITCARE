@extends('layouts.app')

@php
  $roleKey = $user->role->name;
  $hour = now()->hour;
  $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
  $first = \Illuminate\Support\Str::words($user->name, 1, '');
  $icons = config("itcare_ui.stat_icons.$roleKey", ['box', 'shield', 'file', 'wrench']);
  $quick = config("itcare_ui.quick.$roleKey", []);
@endphp

@section('banner')
<section class="banner">
  <div class="eyebrow">{{ $greet }}</div>
  <h2>Halo, {{ $first }}</h2>
  <p>{{ $sub }}</p>
  @if ($quick)
    <div class="qa">
      @foreach ($quick as $q)
        <a href="{{ route('page', $q[1]) }}">@include('partials.icon', ['n' => $q[2]]){{ $q[0] }}</a>
      @endforeach
    </div>
  @endif
</section>
@endsection

@section('content')
<div class="stats">
  @foreach ($stats as $i => $s)
    <div class="stat">
      <div class="top"><span>{{ $s[0] }}</span><span class="chip">@include('partials.icon', ['n' => $icons[$i] ?? 'box'])</span></div>
      <strong>{{ $s[1] }}</strong>
      <em>{{ $s[2] }}</em>
    </div>
  @endforeach
</div>

<div class="grid">
  <section class="panel">
    <h3>{{ $tableTitle }}</h3>
    <div class="scroll">
      <table>
        <thead><tr>@foreach ($headers as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
          @forelse ($rows as $row)
            <tr>
              @foreach ($row as $i => $cell)
                <td>
                  @if (is_array($cell))
                    <span class="tag {{ $cell[1] }}">{{ $cell[0] }}</span>
                  @elseif ($i === 0)
                    <strong>{{ $cell }}</strong>
                  @else
                    {{ $cell }}
                  @endif
                </td>
              @endforeach
            </tr>
          @empty
            <tr><td colspan="{{ count($headers) }}" class="empty">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <section class="panel">
    <h3>{{ $panelTitle }}</h3>
    @if (count($steps))
      <ol class="steps">
        @foreach ($steps as $s)
          <li class="{{ $s[2] }}">{{ $s[0] }}@if($s[1])<small>{{ $s[1] }}</small>@endif</li>
        @endforeach
      </ol>
    @else
      <p class="empty">{{ $emptyText }}</p>
    @endif
  </section>
</div>
@endsection
