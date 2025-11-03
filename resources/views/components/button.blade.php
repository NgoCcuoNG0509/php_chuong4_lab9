@props([
'type' => 'button',
'variant' => 'primary', // primary|danger
])

@php
$classes = 'px-3 py-1 rounded text-white border-0 cursor-pointer ';
$classes .= $variant === 'danger' ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700';
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>