@props([
 'title' => null,
 'excerpt' => null,
 'image' => null,
 'href' => null,
 'author' => null,
 'authorAvatar' => null,
 'date' => null,
 'category' => null,
 'readTime' => null,
 'sizes' => null,
])

<a
 href="{{ $href }}"
 aria-label="{{ $title }}"
 {{ $attributes->merge(['class' => 'group card-hover flex flex-col overflow-hidden']) }}
>
 @if ($image)
 <div class="img-zoom relative">
 <x-image :src="$image" :alt="$title" class="aspect-[16/9] w-full object-cover" :lazy="true" :sizes="$sizes ?? '(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw'" />
 @if ($category)
 <span class="absolute left-4 top-4 badge-green">{{ $category }}</span>
 @endif
 </div>
 @endif

 <div class="flex flex-1 flex-col p-6">
 @if ($date)
 <time class="text-xs text-text-muted">{{ $date }}</time>
 @endif

 @if ($title)
 <h3 class="mt-1.5 text-lg font-semibold text-text-primary transition-colors group-hover:text-fet">{{ $title }}</h3>
 @endif

 @if ($excerpt)
 <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-text-secondary">{{ $excerpt }}</p>
 @endif

 <div class="mt-auto flex items-center justify-between pt-4">
 @if ($author)
 <div class="flex items-center gap-2">
 @if ($authorAvatar)
 <img src="{{ $authorAvatar }}" alt="{{ $author }}" class="h-7 w-7 rounded-full object-cover">
 @else
 <div class="flex h-7 w-7 items-center justify-center rounded-full bg-fet/10 text-xs font-bold text-fet">
 {{ substr($author, 0, 1) }}
 </div>
 @endif
 <span class="text-xs font-medium text-text-muted">{{ $author }}</span>
 </div>
 @endif
 @if ($readTime)
 <span class="flex items-center gap-1 text-xs text-text-muted">
 <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $readTime }} min
 </span>
 @endif
 </div>

 {{ $slot }}
 </div>
</a>
