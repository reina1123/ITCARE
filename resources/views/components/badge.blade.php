@props(['status', 'type' => ''])
<span class="tag {{ $type }}">{{ ucwords(str_replace('_', ' ', $status)) }}</span>
