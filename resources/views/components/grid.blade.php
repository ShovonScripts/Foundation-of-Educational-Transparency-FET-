@props([
 'cols' => 3,
 'gap' => 8,
])

@php
 $colClasses = match ($cols) {
 1 => 'md:grid-cols-1',
 2 => 'md:grid-cols-2',
 3 => 'md:grid-cols-2 lg:grid-cols-3',
 4 => 'md:grid-cols-2 lg:grid-cols-4',
 default => 'md:grid-cols-2 lg:grid-cols-3',
 };
@endphp

<div {{ $attributes->merge(['class' => 'grid gap-' . $gap . ' ' . $colClasses]) }}>
 {{ $slot }}
</div>
