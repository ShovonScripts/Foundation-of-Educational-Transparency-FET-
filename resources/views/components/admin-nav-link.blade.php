@props(['active' => false, 'href' => '#', 'icon' => null])

@php
 $classes = $active
 ? 'flex items-center gap-3 rounded-xl bg-fet/10 px-3 py-2.5 text-sm font-semibold text-fet transition-colors '
 : 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 :bg-gray-800 :text-white';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
 @if ($icon)
 <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
 </svg>
 @endif
 <span>{{ $slot }}</span>
 @if ($active)
 <span class="ml-auto h-2 w-2 rounded-full bg-fet"></span>
 @endif
</a>
