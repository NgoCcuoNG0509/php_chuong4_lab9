@props(['type' => 'success','title' => 'Thông báo'])

@php
$classes = $type === 'success'
? 'bg-emerald-50 text-emerald-800'
: 'bg-amber-100 text-amber-800';
@endphp

<div class="p-2 rounded-lg mb-2 {{ $classes }}">
    <strong>{{ $title }}:</strong> {{ $slot }}
</div>