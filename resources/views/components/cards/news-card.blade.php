@props([
 'title' => null,
 'excerpt' => null,
 'image' => null,
 'href' => null,
 'date' => null,
 'category' => null,
 'source' => null,
 'isNew' => false,
 'isExternal' => false,
 'sizes' => null,
])

<a
 href="{{ $href }}"
 aria-label="{{ $title }}"
 @if($isExternal) target="_blank" rel="noopener noreferrer" @endif
 {{ $attributes->merge(['class' => 'group card-hover flex flex-col overflow-hidden']) }}
>
  @if ($image)
  <div class="img-zoom relative">
  <x-image :src="$image" :alt="$title" class="aspect-[16/9] w-full object-cover" :lazy="true" :sizes="$sizes ?? '(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw'" referrerpolicy="no-referrer" />
  @if ($isNew)
  <span class="absolute right-4 top-4 badge-red">New</span>
  @endif
  </div>
  @endif

 <div class="flex flex-1 flex-col p-6">
 <div class="flex items-center gap-2">
 @if ($category)
 <x-ui.badge variant="blue" class="mb-2">{{ $category }}</x-ui.badge>
 @endif
 @if ($date)
 <span class="text-xs text-text-muted">{{ $date }}</span>
 @endif
 </div>

 @if ($title)
 <h3 class="mt-1 text-lg font-semibold text-text-primary transition-colors group-hover:text-fet flex items-start gap-1.5">
 {{ $title }}
 @if ($isExternal)
 <svg class="mt-1 h-3.5 w-3.5 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
 <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
 </svg>
 @endif
 </h3>
 @endif

 @if ($excerpt)
 <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-text-secondary">{{ $excerpt }}</p>
 @endif

 <div class="mt-auto flex items-center justify-between pt-4">
 @if ($source)
 <span class="text-xs text-text-muted">{{ $source }}</span>
 @endif
 <span class="flex items-center gap-1 text-xs font-medium text-fet transition-all group-hover:gap-2">
 @if($isExternal) Open Article @else Read More @endif
 <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
 </span>
 </div>

 {{ $slot }}
 </div>
</a>
