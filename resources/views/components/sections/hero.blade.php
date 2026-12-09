@props([
 'variant' => null,
 'title' => null,
 'subtitle' => null,
 'eyebrow' => null,
 'meta' => null,
 'background' => null,
 'overlay' => true,
 'size' => 'lg',
 'align' => 'center',
 'floating' => true,
 'stats' => null,
 'gridPattern' => true,
 'images' => null,
 'showScroll' => false,
 'scrollTarget' => '#content-start',
 'slideshowControls' => false,
 'proof' => null,
])

@php
// ─── Resolve variant ─────────────────────────────────────────────
$variants = [
 'home' => [
  'height' => 'min-h-[60svh] py-20 md:min-h-svh md:py-36',
  'title' => 'text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl',
  'align' => 'center',
  'maxw' => 'max-w-4xl',
  'slideshow' => true,
  'floating' => true,
  'subtitle' => 'text-lg md:text-xl',
  'overlay' => 'bg-gradient-to-b from-black/75 via-black/55 to-black/80',
 ],
 'listing' => [
  'height' => 'min-h-[38vh] py-14 md:min-h-[42vh] md:py-20',
  'title' => 'text-3xl md:text-4xl lg:text-5xl',
  'align' => 'center',
  'maxw' => 'max-w-3xl',
  'slideshow' => false,
  'floating' => true,
  'subtitle' => 'text-base md:text-lg',
  'overlay' => 'bg-gradient-to-b from-black/70 via-black/50 to-black/75',
 ],
 'editorial' => [
  'height' => 'min-h-[52vh] py-16 md:min-h-[56vh] md:py-24',
  'title' => 'text-3xl md:text-4xl lg:text-5xl leading-[1.1] line-clamp-3',
  'align' => 'left',
  'maxw' => 'max-w-3xl',
  'slideshow' => false,
  'floating' => false,
  'subtitle' => 'text-base md:text-lg line-clamp-2',
  'overlay' => 'bg-gradient-to-r from-black/85 via-black/55 to-black/20',
  'bottomOverlay' => 'bg-gradient-to-t from-black/70 via-transparent to-transparent',
 ],
 'utility' => [
  'height' => 'min-h-[26vh] py-10 md:min-h-[30vh] md:py-14',
  'title' => 'text-2xl md:text-3xl lg:text-4xl',
  'align' => 'center',
  'maxw' => 'max-w-2xl',
  'slideshow' => false,
  'floating' => false,
  'subtitle' => 'text-base md:text-lg line-clamp-2',
  'overlay' => 'bg-gradient-to-b from-black/70 via-black/55 to-black/75',
 ],
];

$titleSizes = [
 'sm' => 'text-2xl md:text-3xl lg:text-4xl',
 'md' => 'text-3xl md:text-4xl lg:text-5xl',
 'lg' => 'text-3xl md:text-4xl lg:text-5xl xl:text-6xl',
 'xl' => 'text-4xl md:text-5xl lg:text-6xl xl:text-7xl',
];

if (!isset($variants[$variant])) {
 $variant = match ($size) {
  'xl' => 'home',
  'sm' => 'utility',
  default => 'listing',
 };
}

$cfg = $variants[$variant];

// ─── Images ──────────────────────────────────────────────────────
$rawImages = $images ?? '[]';
if (is_string($rawImages)) {
 $rawImages = json_decode($rawImages, true) ?? [];
}
$heroImages = collect($rawImages)
 ->filter()
 ->values()
 ->map(fn($path) => str_starts_with($path, 'http') ? $path : Storage::url($path))
 ->toArray();

if (empty($heroImages) && $background) {
 $heroImages = [$background];
}

$fallbackGradient = empty($heroImages);
$interval = config('fet.homepage.hero_interval', 6);

$useSlideshow = $cfg['slideshow'] && count($heroImages) > 1;
$showControls = $useSlideshow && ($slideshowControls || $variant === 'home');
$showFloating = $floating && $cfg['floating'];
$effectiveAlign = $align !== 'center' ? $align : $cfg['align'];
$alignClass = $effectiveAlign === 'left'
 ? 'items-center text-left'
 : ($effectiveAlign === 'right' ? 'items-center text-right' : 'items-center text-center');
$contentWrap = $effectiveAlign === 'center' ? 'mx-auto ' . $cfg['maxw'] : $cfg['maxw'];
$titleClass = $cfg['title'];
$subtitleClass = $cfg['subtitle'];
$metaItems = is_array($meta) ? collect($meta)->filter()->values()->all() : (is_string($meta) && trim($meta) ? [$meta] : []);
@endphp

<section
 {{ $attributes->merge(['class' => 'relative flex overflow-hidden ' . $cfg['height']]) }}
 x-data='{{ $fallbackGradient ? '{}' : "heroSlideshow(" . json_encode($heroImages) . ", " . $interval . ")" }}'
 aria-label="{{ $title ? e($title) : 'Hero' }}"
>
 {{-- Background --}}
 <div class="absolute inset-0">
 @if ($fallbackGradient)
 <div class="absolute inset-0 bg-gradient-to-br from-fet via-fet-dark to-green-900"></div>
 @else
 <div class="absolute inset-0">
 @foreach($heroImages as $index => $image)
 <div
 x-show="currentSlide === {{ $index }}"
 x-transition:enter="transition-opacity duration-1000"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition-opacity duration-1000"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="absolute inset-0"
 >
 <x-image :src="$image" :alt="''" class="h-full w-full object-cover" :lazy="$index > 0" :fetchpriority="$index === 0 ? 'high' : null" sizes="100vw" />
 </div>
 @endforeach
 </div>
 @endif
 </div>

 {{-- Grid pattern overlay --}}
 @if ($gridPattern)
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-30"></div>
 @endif

 {{-- Animated gradient orbs --}}
 @if ($showFloating)
 <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-fet-light/20 blur-[100px] animate-float-slow"></div>
 <div class="pointer-events-none absolute -bottom-32 -right-32 h-80 w-80 rounded-full bg-fet-accent-light/15 blur-[100px] animate-float-reverse" style="animation-delay: -2s"></div>
 <div class="pointer-events-none absolute left-1/3 top-1/2 h-64 w-64 -translate-y-1/2 rounded-full bg-fet/10 blur-[80px] animate-float" style="animation-delay: -1s"></div>
 @endif

 {{-- Overlay — content-side gradient, only over real imagery --}}
 @if ($overlay && !$fallbackGradient)
 <div class="absolute inset-0 {{ $cfg['overlay'] }}"></div>
 @if (!empty($cfg['bottomOverlay']))
 <div class="absolute inset-0 {{ $cfg['bottomOverlay'] }}"></div>
 @endif
 @endif

 {{-- Content --}}
 <div class="container-fet relative z-10 flex {{ $alignClass }} px-4 md:px-6 lg:px-8">
 <div class="{{ $contentWrap }}">
 <div class="animate animate-fade-up">
 @if ($eyebrow)
 <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/25 bg-black/35 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.15em] text-white backdrop-blur-sm {{ $effectiveAlign === 'center' ? 'mx-auto' : '' }}">
 {{ $eyebrow }}
 </div>
 @endif

 @if ($title)
 <h1 class="{{ $titleClass }} font-extrabold tracking-tight text-white" style="text-shadow: 0 2px 8px rgba(0,0,0,0.45), 0 8px 25px rgba(0,0,0,0.25)">
 {{ $title }}
 </h1>
 @endif

 @if ($subtitle)
 <p class="mt-5 max-w-2xl leading-relaxed text-white/85 {{ $subtitleClass }} {{ $effectiveAlign === 'center' ? 'mx-auto' : '' }}" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5), 0 4px 15px rgba(0,0,0,0.2)">
 {{ $subtitle }}
 </p>
 @endif

 @if (!empty($metaItems))
 <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/85 {{ $effectiveAlign === 'center' ? 'justify-center' : '' }}">
 @foreach ($metaItems as $item)
 <span class="inline-flex items-center gap-2">
 <span class="h-1.5 w-1.5 rounded-full bg-white/40"></span>
 {{ $item }}
 </span>
 @endforeach
 </div>
 @endif
 </div>

 @if ($slot && $slot->isNotEmpty())
 <div class="mt-8 flex flex-wrap gap-4 {{ $effectiveAlign === 'center' ? 'justify-center' : '' }} animate animate-fade-up" style="--stagger-delay: 200ms">
 {{ $slot }}
 </div>
 @endif

 @if ($proof)
 <div class="mt-6 flex items-center gap-2 text-sm text-white/75 {{ $effectiveAlign === 'center' ? 'justify-center' : '' }} animate animate-fade-up" style="--stagger-delay: 300ms">
 <svg class="h-4 w-4 shrink-0 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
 {{ $proof }}
 </div>
 @endif

 {{-- Stats — solid panel for dependable contrast --}}
 @if ($stats)
 <div class="mt-14 {{ $effectiveAlign === 'center' ? 'justify-center' : '' }} animate animate-fade-up" style="--stagger-delay: 350ms">
 <div class="inline-flex flex-wrap gap-px overflow-hidden rounded-2xl border border-white/20 bg-black/50 backdrop-blur-md divide-x divide-white/15">
 @foreach ($stats as $stat)
 <div class="px-6 py-4 md:px-8 md:py-5">
 <div class="text-2xl font-bold text-white md:text-3xl">{{ $stat['value'] }}</div>
 <div class="mt-0.5 text-xs text-white/80 md:text-sm">{{ $stat['label'] }}</div>
 </div>
 @endforeach
 </div>
 </div>
 @endif
 </div>
 </div>

  {{-- Slide indicators — Home only --}}
  @if ($showControls)
  <div class="absolute bottom-8 right-4 z-20 hidden items-center gap-1.5 md:flex md:right-8" role="tablist" aria-label="Hero slides">
 <template x-for="(image, index) in images" :key="index">
 <button
 type="button"
 @click="go(index)"
 role="tab"
 :aria-selected="currentSlide === index"
 :aria-label="`Go to slide ${index + 1}`"
 class="flex h-11 w-11 items-center justify-center"
 >
 <span class="h-1.5 rounded-full transition-all duration-300"
 :class="currentSlide === index ? 'w-6 bg-white' : 'w-2.5 bg-white/35 hover:bg-white/60'"></span>
 </button>
 </template>
 </div>
 @endif

 {{-- Scroll cue — Home only, acts as a real anchor --}}
 @if ($showScroll)
 <a
 href="{{ $scrollTarget }}"
 class="absolute bottom-8 left-1/2 z-20 -translate-x-1/2 flex flex-col items-center gap-2 text-white/40 transition hover:text-white/70 animate animate-fade-up"
 style="--stagger-delay: 800ms"
 aria-label="Scroll down to content"
 >
 <span class="text-[10px] font-medium tracking-[0.2em] uppercase">Scroll</span>
 <span class="h-8 w-5 rounded-full border-2 border-white/25 flex items-start justify-center p-1">
 <span class="h-2 w-1 rounded-full bg-white/50 animate-bounce"></span>
 </span>
 </a>
 @endif
</section>

@if (!$fallbackGradient)
@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('heroSlideshow', (images, interval) => ({
  images: images,
  currentSlide: 0,
  timer: null,
  paused: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
  reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

  init() {
  if (this.images.length < 2 || this.reducedMotion) return;
  this.resume();
  this.visibilityHandler = () => document.hidden ? this.pause() : this.resume();
  document.addEventListener('visibilitychange', this.visibilityHandler);
  },

  next() {
  this.currentSlide = (this.currentSlide + 1) % this.images.length;
  },

  go(index) {
  this.currentSlide = index;
  },

  pause() {
  this.paused = true;
  if (this.timer) clearInterval(this.timer);
  this.timer = null;
  },

  resume() {
  if (this.reducedMotion || this.images.length < 2 || document.hidden) return;
  this.paused = false;
  if (this.timer) return;
  this.timer = setInterval(() => this.next(), interval * 1000);
  },

  destroy() {
  if (this.timer) clearInterval(this.timer);
  if (this.visibilityHandler) document.removeEventListener('visibilitychange', this.visibilityHandler);
  },
 }));
});
</script>
@endpush
@endif
