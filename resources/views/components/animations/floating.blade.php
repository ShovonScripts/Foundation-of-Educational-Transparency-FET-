@props([
 'duration' => 4,
 'delay' => 0,
 'x' => 0,
 'y' => 0,
 'size' => 'md',
])

@php
$sizes = [
 'sm' => 'h-8 w-8',
 'md' => 'h-16 w-16',
 'lg' => 'h-24 w-24',
 'xl' => 'h-32 w-32',
 '2xl' => 'h-48 w-48',
];
@endphp

<div
 class="floating-element {{ $sizes[$size] ?? $sizes['md'] }}"
 style="
 --float-duration: {{ $duration }}s;
 --float-delay: {{ $delay }}s;
 {{ $x ? 'left: ' . $x . '%;' : '' }}
 {{ $y ? 'top: ' . $y . '%;' : '' }}
 "
 {{ $attributes }}
>
 {{ $slot }}
</div>
