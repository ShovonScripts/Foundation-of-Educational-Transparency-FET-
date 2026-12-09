@props([
 'items' => [],
])

<nav {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-text-muted']) }} aria-label="Breadcrumb">
 <a href="{{ route('home') }}" class="transition-colors hover:text-fet">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
 </svg>
 </a>
 @foreach ($items as $label => $url)
 <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
 </svg>
 @if ($loop->last)
 <span class="min-w-0 truncate font-medium text-text-primary" aria-current="page">{{ $label }}</span>
 @else
 <a href="{{ $url }}" class="shrink-0 transition-colors hover:text-fet">{{ $label }}</a>
 @endif
 @endforeach
</nav>
