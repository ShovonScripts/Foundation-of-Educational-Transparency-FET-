@props([
 'title' => null,
 'description' => null,
 'image' => null,
 'href' => null,
 'date' => null,
 'time' => null,
 'location' => null,
 'category' => null,
 'featured' => false,
 'sizes' => null,
])

@php
$classes = $featured
 ? 'group card-hover flex flex-col overflow-hidden md:flex-row'
 : 'group card-hover flex flex-col overflow-hidden';
@endphp

<a href="{{ $href }}" aria-label="{{ $title ?? 'Event' }}" {{ $attributes->merge(['class' => $classes]) }}>
 @if ($image)
 <div class="img-zoom relative {{ $featured ? 'md:w-1/2' : '' }}">
 <x-image :src="$image" :alt="$title" :class="$featured ? 'aspect-[16/10] md:aspect-[4/3] h-full object-cover' : 'aspect-[16/9] w-full object-cover'" :lazy="true" :sizes="$sizes ?? ($featured ? '(max-width: 767px) 100vw, 50vw' : '(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw')" />
 @if ($featured && $category)
 <span class="absolute left-4 top-4 badge-orange">{{ $category }}</span>
 @endif
 </div>
 @endif

 <div class="flex flex-1 flex-col p-6">
 <div class="flex items-start gap-4">
 @if ($date && !$featured)
 <div class="flex shrink-0 flex-col items-center rounded-xl bg-fet/10 px-3 py-2 text-center">
 <span class="text-sm font-bold text-fet">{{ \Carbon\Carbon::parse($date)->format('d') }}</span>
 <span class="text-xs font-medium text-fet/70">{{ \Carbon\Carbon::parse($date)->format('M') }}</span>
 </div>
 @endif
 <div class="flex-1">
 @if ($category && !$featured)
 <x-ui.badge variant="green" class="mb-2">{{ $category }}</x-ui.badge>
 @endif
 @if ($title)
 <h3 class="text-lg font-semibold text-text-primary transition-colors group-hover:text-fet">{{ $title }}</h3>
 @endif
 </div>
 </div>

 @if ($description)
 <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-text-secondary">{{ $description }}</p>
 @endif

 <div class="mt-auto flex flex-wrap items-center gap-4 pt-4 text-xs text-text-muted">
 @if ($date && $featured)
 <span class="flex items-center gap-1.5">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}
 </span>
 @endif
 @if ($time)
 <span class="flex items-center gap-1.5">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $time }}
 </span>
 @endif
 @if ($location)
 <span class="flex items-center gap-1.5">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 {{ $location }}
 </span>
 @endif
 </div>

 {{ $slot }}
 </div>
</a>
