@props([
 'variant' => 'green',
 'dot' => false,
])

@php
$variants = [
 'green' => 'badge-green',
 'orange' => 'badge-orange',
 'gray' => 'badge-gray',
 'red' => 'bg-red-100 text-red-700',
 'blue' => 'bg-blue-100 text-blue-700',
 'purple' => 'bg-purple-100 text-purple-700',
];
$classes = $variants[$variant] ?? $variants['green'];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
 @if ($dot)
 <span class="mr-1.5 inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
 @endif
 {{ $slot }}
</span>
