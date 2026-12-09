@props([
 'title' => null,
 'subtitle' => null,
 'align' => 'center',
 'badge' => null,
 'light' => false,
])

@php
$textPrimary = $light ? 'text-white' : 'text-text-primary';
$textSecondary = $light ? 'text-white/70' : 'text-text-secondary';
$alignClasses = [
 'center' => 'text-center items-center',
 'left' => 'text-left items-start',
 'right' => 'text-right items-end',
];
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col mb-12 md:mb-16 ' . ($alignClasses[$align] ?? $alignClasses['center'])]) }}>
 @if ($badge)
 <x-ui.badge variant="green" class="mb-4 @if ($align === 'center') mx-auto @endif">
 {{ $badge }}
 </x-ui.badge>
 @endif

 @if ($title)
 <h2 class="section-title {{ $textPrimary }}">
 {{ $title }}
 </h2>
 @endif

 @if ($subtitle)
 <p class="section-subtitle {{ $textSecondary }} @if ($align === 'center') mx-auto @endif">
 {{ $subtitle }}
 </p>
 @endif

 @if ($slot && $slot->isNotEmpty())
 <div class="mt-6 @if ($align === 'center') mx-auto @endif">
 {{ $slot }}
 </div>
 @endif
</div>
