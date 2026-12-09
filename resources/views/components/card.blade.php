@props([
 'padding' => true,
 'hover' => true,
 'glass' => false,
])

@php
$base = $glass ? 'card-glass' : ($hover ? 'card-hover' : 'card-base');
if ($padding) $base .= ' p-6 md:p-8';
@endphp

<div {{ $attributes->merge(['class' => $base]) }}>
 {{ $slot }}
</div>
