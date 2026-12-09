@props([
 'title' => '',
 'value' => '0',
 'icon' => null,
 'color' => 'emerald',
 'trend' => null,
 'trendUp' => true,
])

@php
 $colors = [
 'emerald' => 'bg-emerald-50 text-emerald-600 ',
 'orange' => 'bg-orange-50 text-orange-600 ',
 'blue' => 'bg-blue-50 text-blue-600 ',
 'purple' => 'bg-purple-50 text-purple-600 ',
 'red' => 'bg-red-50 text-red-600 ',
 ];
 $iconColor = $colors[$color] ?? $colors['emerald'];
@endphp

<div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 transition-all duration-300 hover:shadow-elevated hover:-translate-y-0.5 ">
 <div class="flex items-center justify-between">
 <div class="flex-1 min-w-0">
 <p class="text-sm font-medium text-gray-500 ">{{ $title }}</p>
 <div class="mt-1 flex items-baseline gap-2">
 <p class="text-3xl font-bold text-gray-900 ">{{ $value }}</p>
 @if ($trend)
 <span class="inline-flex items-center gap-0.5 text-xs font-medium {{ $trendUp ? 'text-emerald-600 ' : 'text-red-600 ' }}">
 <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $trendUp ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m7 7V3' }}"/>
 </svg>
 {{ $trend }}
 </span>
 @endif
 </div>
 </div>
 @if ($icon)
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $iconColor }}">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
 </svg>
 </div>
 @endif
 </div>
</div>
