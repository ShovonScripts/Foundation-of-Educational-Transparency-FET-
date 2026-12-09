@props([
 'image' => null,
 'title' => null,
 'href' => null,
 'category' => null,
 'date' => null,
 'sizes' => null,
])

<a
 href="{{ $href }}"
 {{ $attributes->merge(['class' => 'group card-hover block overflow-hidden']) }}
 aria-label="{{ $title ?? 'Gallery image' }}"
>
 <div class="img-zoom relative">
 <x-image :src="$image" :alt="$title" class="aspect-[4/3] w-full object-cover" :lazy="true" :sizes="$sizes ?? '(max-width: 639px) 100vw, (max-width: 1023px) 50vw, (max-width: 1279px) 33vw, 25vw'" />
 <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent opacity-100 transition-opacity duration-300 lg:opacity-0 lg:group-hover:opacity-100 lg:group-focus-within:opacity-100"></div>

 {{-- Hover overlay content --}}
 <div class="absolute inset-0 flex flex-col justify-end p-4 opacity-100 transition-all duration-300 lg:opacity-0 lg:group-hover:opacity-100 lg:group-focus-within:opacity-100 translate-y-0 lg:translate-y-2 lg:group-hover:translate-y-0">
 @if ($category)
 <span class="badge-green mb-1.5 self-start">{{ $category }}</span>
 @endif
 @if ($title)
 <h3 class="text-sm font-semibold text-white">{{ $title }}</h3>
 @endif
 @if ($date)
 <span class="text-xs text-white/70">{{ $date }}</span>
 @endif
 </div>

 {{-- Zoom icon --}}
 <div class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-xl bg-white/80 backdrop-blur-sm text-text-secondary opacity-100 transition-all duration-300 lg:opacity-0 lg:group-hover:opacity-100 lg:group-focus-within:opacity-100 lg:group-hover:scale-100 scale-100 lg:scale-90 shadow-soft">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
 </div>
 </div>
</a>
