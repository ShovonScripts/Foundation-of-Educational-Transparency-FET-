@props(['label' => '', 'open' => false, 'icon' => ''])

<div x-data="{ open: @js($open) }">
 <button @click="open = !open"
 class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors"
 :class="open ? 'bg-fet/10 text-fet font-semibold ' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 :bg-gray-800 :text-white'">
 @if ($icon)
 <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
 </svg>
 @endif
 <span class="flex-1 text-left">{{ $label }}</span>
 <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>
 <div x-show="open" x-collapse class="mt-1 space-y-0.5 pl-4">
 {{ $slot }}
 </div>
</div>
