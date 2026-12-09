@props([
 'title' => null,
 'youtubeId' => null,
 'thumbnail' => null,
 'href' => null,
 'date' => null,
 'channelName' => null,
 'isNew' => false,
])

<a
 href="{{ $href }}"
 aria-label="{{ $title ?? 'Video' }}"
 {{ $attributes->merge(['class' => 'group card-hover flex flex-col overflow-hidden']) }}
>
 <div class="img-zoom relative bg-black">
 @if ($thumbnail)
 <img src="{{ $thumbnail }}" alt="{{ $title }}" class="aspect-[16/9] w-full object-cover" loading="lazy">
 @elseif ($youtubeId)
 <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg" alt="{{ $title }}"
 class="aspect-[16/9] w-full object-cover" loading="lazy">
 @endif
 <div class="absolute inset-0 flex items-center justify-center">
 <div class="flex h-14 w-14 items-center justify-center rounded-full bg-red-600/90 text-white shadow-lg transition-transform group-hover:scale-110">
 <svg class="ml-0.5 h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
 <path d="M8 5v14l11-7z"/>
 </svg>
 </div>
 </div>
 @if ($isNew)
 <span class="absolute right-3 top-3 rounded bg-red-600 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-white">New</span>
 @endif
 </div>

 <div class="flex flex-1 flex-col p-5">
 <div class="flex items-center gap-2">
 @if ($date)
 <span class="text-xs text-text-muted">{{ $date }}</span>
 @endif
 </div>

 @if ($title)
 <h3 class="mt-1.5 text-base font-semibold text-text-primary transition-colors group-hover:text-fet line-clamp-2">{{ $title }}</h3>
 @endif

 <div class="mt-auto flex items-center justify-between pt-3">
 @if ($channelName)
 <span class="text-xs text-text-muted">{{ $channelName }}</span>
 @endif
 <span class="flex items-center gap-1 text-xs font-medium text-fet transition-all group-hover:gap-2 ml-auto">
 Watch
 <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
 </span>
 </div>

 {{ $slot }}
 </div>
</a>
