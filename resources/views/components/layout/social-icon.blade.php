@props([
 'href' => null,
 'label' => null,
 'variant' => 'default',
])

@php
$base = 'flex min-h-11 min-w-11 items-center justify-center rounded-xl transition-all duration-300 ease-spring';
$variants = [
 'default' => 'bg-gray-100 text-text-secondary hover:bg-fet hover:text-white hover:shadow-glow',
 'outline' => 'border border-border-light text-text-secondary hover:border-fet hover:text-fet hover:bg-fet/5',
 'ghost' => 'text-text-secondary hover:text-fet hover:bg-fet/5',
 'glass' => 'glass text-text-secondary hover:text-fet',
];
@endphp

<a
 href="{{ $href }}"
 target="_blank"
 rel="noopener noreferrer"
 {{ $attributes->merge(['class' => $base . ' ' . ($variants[$variant] ?? $variants['default'])]) }}
 aria-label="{{ $label }}"
>
 {{ $slot }}
</a>
