@props([
 'background' => 'white',
 'padding' => 'default',
 'wave' => false,
 'id' => null,
 'pattern' => false,
])

@php
$bgClasses = [
 'white' => 'bg-white ',
 'surface' => 'bg-surface-secondary ',
 'green' => 'bg-gradient-to-br from-fet to-fet-dark text-white',
 'dark' => 'bg-gray-950 text-white',
 'accent' => 'bg-gradient-to-br from-fet-accent to-fet-accent-dark text-white',
 'none' => '',
];
$padClasses = [
 'sm' => 'section-padding-sm',
 'default' => 'section-padding',
 'lg' => 'section-padding-lg',
 'none' => '',
];
@endphp

<section
 @if ($id) id="{{ $id }}" @endif
 {{ $attributes->merge(['class' => 'relative ' . ($bgClasses[$background] ?? $bgClasses['white']) . ' ' . ($padClasses[$padding] ?? $padClasses['default'])]) }}
>
 @if ($pattern && in_array($background, ['green', 'dark', 'accent']))
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-20"></div>
 @elseif ($pattern && $background === 'white')
 <div class="pointer-events-none absolute inset-0 bg-dot-pattern"></div>
 @elseif ($pattern && $background === 'surface')
 <div class="pointer-events-none absolute inset-0 bg-dot-pattern"></div>
 @endif

 {{ $slot }}

 @if ($wave)
 <div class="wave-separator"></div>
 @endif
</section>
