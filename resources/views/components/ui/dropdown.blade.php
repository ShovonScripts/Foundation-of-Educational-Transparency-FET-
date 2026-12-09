@props([
 'align' => 'right',
 'width' => '48',
 'trigger' => null,
])

@php
$alignClasses = match ($align) {
 'left' => 'left-0 origin-top-left',
 'right' => 'right-0 origin-top-right',
 'center' => 'left-1/2 -translate-x-1/2 origin-top',
 default => 'right-0 origin-top-right',
};
@endphp

<div
 x-data="{ open: false }"
 @click.outside="open = false"
 @close.stop="open = false"
 {{ $attributes->merge(['class' => 'relative inline-block']) }}
>
 <div @click="open = !open" class="cursor-pointer">
 {{ $trigger ?? $slot }}
 </div>

 <div
 x-show="open"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0 scale-95"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 class="absolute z-50 mt-2 min-w-[{{ $width }}] rounded-xl bg-white py-1 shadow-dropdown ring-1 ring-black/5 {{ $alignClasses }}"
 style="display: none;"
 @click="open = false"
 >
 {{ $content ?? '' }}
 </div>
</div>
