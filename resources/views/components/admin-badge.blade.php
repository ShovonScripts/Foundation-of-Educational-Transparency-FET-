@props([
 'variant' => 'default',
])

@php
 $classes = match ($variant) {
 'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 ',
 'warning' => 'bg-amber-50 text-amber-700 ring-amber-600/20 ',
 'danger' => 'bg-red-50 text-red-700 ring-red-600/20 ',
 'info' => 'bg-blue-50 text-blue-700 ring-blue-600/20 ',
 default => 'bg-gray-50 text-gray-700 ring-gray-600/20 ',
 };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
 {{ $slot }}
</span>
