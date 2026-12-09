@props([
 'title' => null,
 'subtitle' => null,
 'variant' => 'green',
 'align' => 'center',
 'background' => null,
])

@php
$variants = [
 'green' => 'bg-gradient-to-br from-fet to-fet-dark text-white',
 'accent' => 'bg-gradient-to-br from-fet-accent to-fet-accent-dark text-white',
 'glass' => 'glass',
 'surface' => 'bg-surface border border-border-light',
];
$alignClasses = [
 'center' => 'text-center items-center',
 'left' => 'text-left items-start',
 'right' => 'text-right items-end',
];
$hasBgImage = $background && in_array($variant, ['green', 'accent']);
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden flex flex-col rounded-3xl p-8 md:p-12 lg:p-16 ' . ($variants[$variant] ?? $variants['green']) . ' ' . ($alignClasses[$align] ?? $alignClasses['center'])]) }}>
 {{-- Background image overlay --}}
 @if ($hasBgImage)
 <div class="absolute inset-0">
 <x-image :src="$background" :alt="''" class="h-full w-full object-cover opacity-15" :lazy="true" sizes="100vw" />
 </div>
 <div class="absolute inset-0 bg-gradient-to-br from-fet/80 to-fet-dark/80"></div>
 @endif

 {{-- Decorative floating elements --}}
 @if (in_array($variant, ['green', 'accent']))
 <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/5 blur-[60px] animate-float-slow"></div>
 <div class="pointer-events-none absolute -bottom-16 -left-16 h-36 w-36 rounded-full bg-white/5 blur-[60px] animate-float" style="animation-delay: -2s"></div>
 @endif

 <div class="relative z-10">
 @if ($title)
 <h3 class="text-2xl font-bold tracking-tight md:text-3xl lg:text-4xl {{ $variant === 'glass' || $variant === 'surface' ? 'text-text-primary' : 'text-white' }}">
 {{ $title }}
 </h3>
 @endif

 @if ($subtitle)
 <p class="mt-3 max-w-2xl text-lg leading-relaxed {{ $variant === 'glass' || $variant === 'surface' ? 'text-text-secondary' : 'text-white/80' }} @if ($align === 'center') mx-auto @endif">
 {{ $subtitle }}
 </p>
 @endif

 @if ($slot && $slot->isNotEmpty())
 <div class="mt-6 flex flex-wrap gap-4 @if ($align === 'center') justify-center @endif">
 {{ $slot }}
 </div>
 @endif
 </div>
</div>
