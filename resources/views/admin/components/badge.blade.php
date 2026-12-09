@props([
 'variant' => 'default',
])

@php
 $variants = [
 'default' => 'bg-gray-100 text-gray-700 ',
 'success' => 'bg-emerald-50 text-emerald-700 ',
 'warning' => 'bg-orange-50 text-orange-700 ',
 'danger' => 'bg-red-50 text-red-700 ',
 'info' => 'bg-blue-50 text-blue-700 ',
 ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-lg px-2.5 py-0.5 text-xs font-medium ' . ($variants[$variant] ?? $variants['default'])]) }}>
 {{ $slot }}
</span>
