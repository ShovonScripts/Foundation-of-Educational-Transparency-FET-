@props([
 'variant' => 'default',
 'padding' => true,
 'hover' => true,
 'glass' => false,
 'gradientBorder' => false,
 'glow' => false,
 'interactive' => false,
])

@php
$base = match(true) {
 $glass => 'card-glass',
 $interactive => 'card-interactive',
 $hover && $glow => 'card-base hover-glow',
 $hover => 'card-hover',
 default => 'card-base',
};
if ($padding) $base .= ' p-6 md:p-8';
if ($gradientBorder) $base .= ' gradient-border';
$classes = $base;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
 {{ $slot }}
</div>
