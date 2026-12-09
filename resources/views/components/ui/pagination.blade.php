@props([
 'paginator' => null,
])

@if ($paginator && $paginator->hasPages())
 @php
 $window = 2;
 $current = $paginator->currentPage();
 $last = $paginator->lastPage();
 $visible = collect(range(1, $last))
  ->filter(fn($page) =>
  $page === 1 ||
  $page === $last ||
  abs($page - $current) <= $window
  )->values();
 $items = [];
 foreach ($visible as $index => $page) {
  if ($index > 0 && $page - $visible[$index - 1] > 1) {
  $items[] = ['ellipsis' => true];
  }
  $items[] = ['page' => $page];
 }
 @endphp
 <nav {{ $attributes->merge(['class' => 'flex flex-wrap items-center justify-center gap-2']) }} aria-label="Pagination">
 {{-- Previous --}}
 @if ($paginator->onFirstPage())
 <span class="flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-border-light text-text-muted opacity-50 cursor-not-allowed">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
 </span>
 @else
 <a href="{{ $paginator->previousPageUrl() }}" class="flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-border-light text-text-secondary transition-all hover:border-fet hover:text-fet hover:shadow-sm">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
 </a>
 @endif

 {{-- Pages --}}
 @foreach ($items as $item)
 @if (isset($item['ellipsis']))
 <span class="flex min-h-11 min-w-11 items-center justify-center text-sm text-text-muted">…</span>
 @else
 @php $page = $item['page']; $url = $paginator->url($page); @endphp
 @if ($page == $current)
 <span class="flex min-h-11 min-w-11 items-center justify-center rounded-xl bg-fet text-sm font-semibold text-white shadow-sm">{{ $page }}</span>
 @else
 <a href="{{ $url }}" class="flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-border-light text-sm font-medium text-text-secondary transition-all hover:border-fet hover:text-fet hover:shadow-sm">{{ $page }}</a>
 @endif
 @endif
 @endforeach

 {{-- Next --}}
 @if ($paginator->hasMorePages())
 <a href="{{ $paginator->nextPageUrl() }}" class="flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-border-light text-text-secondary transition-all hover:border-fet hover:text-fet hover:shadow-sm">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
 </a>
 @else
 <span class="flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-border-light text-text-muted opacity-50 cursor-not-allowed">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
 </span>
 @endif
 </nav>
@endif
