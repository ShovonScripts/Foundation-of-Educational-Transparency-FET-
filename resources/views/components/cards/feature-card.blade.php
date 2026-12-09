@props([
 'title' => null,
 'quote' => null,
 'source' => null,
 'sourceLogo' => null,
 'href' => null,
 'date' => null,
])

<a
 href="{{ $href }}"
 target="_blank"
 rel="noopener noreferrer nofollow"
 aria-label="{{ $title ?? $source ?? 'Feature article' }}"
 {{ $attributes->merge(['class' => 'group card-hover flex flex-col p-6 md:p-8']) }}
>
 {{-- Quote mark --}}
 <svg class="h-8 w-8 text-fet/20" fill="currentColor" viewBox="0 0 24 24">
 <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
 </svg>

 @if ($quote)
 <blockquote class="mt-3 flex-1 text-sm leading-relaxed text-text-secondary italic">
 "{{ $quote }}"
 </blockquote>
 @endif

 <div class="mt-4 flex items-center gap-3 pt-4 border-t border-border-light/50">
 @if ($sourceLogo)
 <img src="{{ $sourceLogo }}" alt="{{ $source }}" class="h-8 w-8 rounded-lg object-cover">
 @elseif ($source)
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-xs font-bold text-fet">
 {{ substr($source, 0, 1) }}
 </div>
 @endif
 <div class="flex-1">
 <p class="text-sm font-medium text-text-primary">{{ $source }}</p>
 @if ($date)
 <p class="text-xs text-text-muted">{{ $date }}</p>
 @endif
 </div>
 <svg class="h-4 w-4 text-text-muted transition-all duration-300 group-hover:translate-x-1 group-hover:text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
 </svg>
 </div>
</a>
