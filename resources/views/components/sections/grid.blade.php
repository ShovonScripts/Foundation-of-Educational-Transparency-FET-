@props([
 'cols' => 3,
 'gap' => 8,
 'stagger' => false,
])

@php
$colMap = [
 1 => 'grid-cols-1',
 2 => 'grid-cols-1 md:grid-cols-2',
 3 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
 4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
 5 => 'grid-cols-1 md:grid-cols-3 lg:grid-cols-5',
 6 => 'grid-cols-1 md:grid-cols-3 lg:grid-cols-6',
];
$colsClass = $colMap[$cols] ?? $colMap[3];
$gapClass = 'gap-' . min($gap, 8);
@endphp

<div {{ $attributes->merge(['class' => 'grid ' . $colsClass . ' ' . $gapClass . ($stagger ? ' stagger-children' : '')]) }}>
 {{ $slot }}
</div>
