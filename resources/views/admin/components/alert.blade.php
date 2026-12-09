@props([
 'variant' => 'info',
 'dismissible' => false,
])

@php
 $variants = [
 'info' => 'bg-blue-50 border-blue-200 text-blue-700 ',
 'success' => 'bg-emerald-50 border-emerald-200 text-emerald-700 ',
 'warning' => 'bg-orange-50 border-orange-200 text-orange-700 ',
 'danger' => 'bg-red-50 border-red-200 text-red-700 ',
 ];
@endphp

<div
 x-data="{ show: true }"
 x-show="show"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0 -translate-y-1"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 -translate-y-1"
 role="alert"
 {{ $attributes->merge(['class' => 'relative rounded-xl border px-4 py-3 text-sm ' . ($variants[$variant] ?? $variants['info'])]) }}
>
 <div class="flex items-start gap-3">
 <div class="flex-1">{{ $slot }}</div>
 @if ($dismissible)
 <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100" aria-label="Dismiss">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>
 @endif
 </div>
</div>
