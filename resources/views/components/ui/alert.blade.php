@props([
 'variant' => 'info',
 'dismissible' => false,
])

@php
$variants = [
 'info' => 'bg-blue-50 text-blue-800 border-blue-200 ',
 'success' => 'bg-fet/8 text-fet-dark border-fet/20 ',
 'warning' => 'bg-fet-accent/10 text-fet-accent-dark border-fet-accent/20 ',
 'error' => 'bg-red-50 text-red-800 border-red-200 ',
];
$icons = [
 'info' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
 'success' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
 'warning' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>',
 'error' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
];
@endphp

<div
 x-data="{ show: true }"
 x-show="show"
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 -translate-y-2"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 -translate-y-2"
 {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl border p-4 text-sm ' . ($variants[$variant] ?? $variants['info'])]) }}
 role="alert"
>
 <span class="mt-0.5">{!! $icons[$variant] ?? $icons['info'] !!}</span>
 <div class="flex-1">{{ $slot }}</div>
 @if ($dismissible)
 <button @click="show = false" class="shrink-0 opacity-60 transition-opacity hover:opacity-100" aria-label="Dismiss">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 @endif
</div>
