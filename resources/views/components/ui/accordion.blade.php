@props([
 'title' => null,
 'open' => false,
 'flush' => false,
])

@php
$border = $flush ? '' : 'rounded-xl border border-border-light bg-white ';
@endphp

<div
 x-data="{ open: @js($open) }"
 {{ $attributes->merge(['class' => $border]) }}
>
 <button
 @click="open = !open"
 class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-gray-50/50 :bg-gray-700/50"
 :aria-expanded="open"
 >
 <span class="text-sm font-semibold text-text-primary">{{ $title }}</span>
 <svg
 class="h-4 w-4 text-text-muted transition-transform duration-300 ease-spring"
 :class="{ 'rotate-180': open }"
 fill="none"
 viewBox="0 0 24 24"
 stroke="currentColor"
 >
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>

 <div
 x-show="open"
 x-collapse.duration.300ms
 class="overflow-hidden"
 style="display: none;"
 >
 <div class="border-t border-border-light px-6 py-4 text-sm leading-relaxed text-text-secondary">
 {{ $slot }}
 </div>
 </div>
</div>
