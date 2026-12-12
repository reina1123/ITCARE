@php
$extra = [
  'mail' => '<path d="M4 6h16v12H4zM4 7l8 6 8-6"/>',
  'lock' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
  'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
  'phone' => '<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>',
  'eye' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
  'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
  'bell' => '<path d="M6 16v-5a6 6 0 0 1 12 0v5l2 2H4l2-2zM10 21h4"/>',
  'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
  'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
  'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
  'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
  'bolt' => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>',
];
@endphp
<svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! $extra[$n] ?? config('itcare.icons.' . $n) !!}</svg>
