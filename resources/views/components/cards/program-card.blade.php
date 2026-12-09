@props([
 'title' => null,
 'description' => null,
 'image' => null,
 'href' => null,
 'category' => null,
 'duration' => null,
 'status' => null,
 'icon' => null,
 'sizes' => null,
])

<a
 href="{{ $href }}"
 aria-label="{{ $title }}"
 {{ $attributes->merge(['class' => 'group card-hover flex flex-col overflow-hidden']) }}
>
 @if ($image)
 <div class="img-zoom relative">
 <x-image :src="$image" :alt="$title" class="aspect-[16/10] w-full object-cover" :lazy="true" :sizes="$sizes ?? '(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw'" />
 @if ($category)
 <span class="absolute left-4 top-4 badge-green">{{ $category }}</span>
 @endif
 @if ($status)
 <span class="absolute right-4 top-4 badge-orange">{{ $status }}</span>
 @endif
 </div>
 @elseif ($icon)
 <div class="flex aspect-[16/7] items-center justify-center bg-gradient-to-br from-fet/5 to-fet/10">
 <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10 text-fet transition-all duration-300 group-hover:scale-110 group-hover:bg-fet group-hover:text-white">
 <span class="text-2xl">{{ $icon }}</span>
 </div>
 </div>
 @endif

 <div class="flex flex-1 flex-col p-6">
 @if ($title)
 <h3 class="text-lg font-semibold text-text-primary transition-colors group-hover:text-fet">{{ $title }}</h3>
 @endif

 @if ($description)
 <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-text-secondary">{{ $description }}</p>
 @endif

 @if ($duration)
 <div class="mt-auto flex items-center gap-2 pt-4 text-xs text-text-muted">
 <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $duration }}
 </div>
 @endif

 {{ $slot }}
 </div>

 {{-- Hover arrow indicator --}}
 <div class="absolute bottom-6 right-6 opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:translate-x-1">
 <svg class="h-5 w-5 text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
 </div>
</a>
