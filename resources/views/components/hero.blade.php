@props([
 'title' => null,
 'subtitle' => null,
 'background' => null,
 'size' => 'default',
 'floating' => true,
 'overlay' => true,
])

@php
$heights = [
 'sm' => 'py-20 md:py-24',
 'default' => 'py-24 md:py-32',
 'lg' => 'py-28 md:py-36 lg:py-40',
 'xl' => 'py-36 md:py-48 min-h-svh',
];
@endphp

<section {{ $attributes->merge(['class' => 'relative overflow-hidden bg-gradient-to-br from-fet via-fet-dark to-green-900 text-white ' . ($heights[$size] ?? $heights['default'])]) }}>
 {{-- Background image --}}
 @if ($background)
 <div class="absolute inset-0 opacity-10">
 <x-image :src="$background" :alt="''" class="h-full w-full object-cover" :lazy="true" sizes="100vw" />
 </div>
 @endif

 {{-- Grid pattern overlay --}}
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-20"></div>

 {{-- Animated orbs --}}
 @if ($floating)
 <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-fet-light/20 blur-[100px] animate-float-slow"></div>
 <div class="pointer-events-none absolute -bottom-32 -right-32 h-80 w-80 rounded-full bg-fet-accent-light/15 blur-[100px] animate-float-reverse" style="animation-delay: -2s"></div>
 <div class="pointer-events-none absolute left-1/3 top-1/2 h-64 w-64 -translate-y-1/2 rounded-full bg-fet/10 blur-[80px] animate-float" style="animation-delay: -1s"></div>
 @endif

 {{-- Overlay --}}
 @if ($overlay)
 <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/40"></div>
 @endif

 {{-- Content --}}
 <div class="container-fet relative z-10 flex items-center justify-center px-4 md:px-6 lg:px-8">
 <div class="mx-auto max-w-4xl text-center">
 <div class="animate animate-fade-up">
 @if ($title)
 <h1 class="text-4xl font-extrabold tracking-tight md:text-5xl lg:text-6xl xl:text-7xl leading-[1.1]" style="text-shadow: 0 2px 8px rgba(0,0,0,0.45), 0 8px 25px rgba(0,0,0,0.25)">
 {{ $title }}
 </h1>
 @endif

 @if ($subtitle)
 <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80 md:text-xl mx-auto" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5), 0 4px 15px rgba(0,0,0,0.2)">
 {{ $subtitle }}
 </p>
 @endif
 </div>

 @if ($slot && $slot->isNotEmpty())
 <div class="mt-8 flex flex-wrap justify-center gap-4 animate animate-fade-up" style="--stagger-delay: 200ms">
 {{ $slot }}
 </div>
 @endif
 </div>
 </div>

 {{-- Animated scroll indicator --}}
 <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate animate-fade-up" style="--stagger-delay: 800ms">
 <div class="flex flex-col items-center gap-2 text-white/50">
 <span class="text-xs font-medium tracking-wider uppercase">Scroll</span>
 <div class="h-8 w-5 rounded-full border-2 border-white/30 flex items-start justify-center p-1">
 <div class="h-2 w-1 rounded-full bg-white/60 animate-bounce"></div>
 </div>
 </div>
 </div>
</section>
