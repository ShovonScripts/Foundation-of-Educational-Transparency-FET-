@props([
 'title' => null,
 'description' => null,
 'cover' => null,
 'href' => null,
 'author' => null,
 'category' => null,
 'rating' => null,
 'pages' => null,
 'downloadUrl' => null,
 'sizes' => null,
])

<a
 href="{{ $href }}"
 aria-label="{{ $title ?? 'Book' }}"
 {{ $attributes->merge(['class' => 'group card-hover flex flex-col overflow-hidden']) }}
>
 <div class="img-zoom relative">
 @if ($cover)
 <x-image :src="$cover" :alt="$title" class="aspect-[3/4] w-full object-cover" :lazy="true" :sizes="$sizes ?? '(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 25vw'" />
 @else
 <div class="flex aspect-[3/4] w-full items-center justify-center bg-gray-100 ">
 <svg class="h-12 w-12 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
 </svg>
 </div>
 @endif
 @if ($category)
 <span class="absolute left-4 top-4 badge-green">{{ $category }}</span>
 @endif
 @if ($rating)
 <div class="absolute right-4 top-4 flex items-center gap-1 rounded-xl bg-black/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
 <svg class="h-3.5 w-3.5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
 {{ $rating }}
 </div>
 @endif
 </div>

 <div class="flex flex-1 flex-col p-5">
 @if ($title)
 <h3 class="text-base font-semibold text-text-primary transition-colors group-hover:text-fet line-clamp-2">{{ $title }}</h3>
 @endif

 @if ($author)
 <p class="mt-1 text-xs text-text-muted">by {{ $author }}</p>
 @endif

 @if ($description)
 <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-text-secondary">{{ $description }}</p>
 @endif

 <div class="mt-auto flex items-center justify-between pt-4">
 @if ($pages)
 <span class="text-xs text-text-muted">{{ $pages }} pages</span>
 @endif
 @if ($downloadUrl)
 <a href="{{ $downloadUrl }}" target="_blank" aria-label="Download {{ $title ?? 'book' }}" class="flex items-center gap-1 text-xs font-medium text-fet hover:underline" @click.stop>
 <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
 Download
 </a>
 @endif
 </div>

 {{ $slot }}
 </div>
</a>
