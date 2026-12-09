@props([
 'show' => false,
 'maxWidth' => 'lg',
 'closeable' => true,
 'title' => null,
])

@php
$maxWidthClasses = [
 'sm' => 'sm:max-w-sm',
 'md' => 'sm:max-w-md',
 'lg' => 'sm:max-w-lg',
 'xl' => 'sm:max-w-xl',
 '2xl' => 'sm:max-w-2xl',
 '3xl' => 'sm:max-w-3xl',
 '4xl' => 'sm:max-w-4xl',
 '5xl' => 'sm:max-w-5xl',
];
@endphp

<div
 x-data="{
 show: @js($show),
 focusables() {
 let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
 return [...$el.querySelectorAll(selector)].filter(el => ! el.hasAttribute('disabled'))
 },
 firstFocusable() { return this.focusables()[0] },
 lastFocusable() { return this.focusables().slice(-1)[0] },
 nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
 prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
 nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
 prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1 },
 }"
 x-init="$watch('show', val => {
 if (val) {
 document.body.style.overflow = 'hidden';
 setTimeout(() => firstFocusable()?.focus(), 100);
 } else {
 document.body.style.overflow = '';
 }
 })"
 x-on:close-modal.window="show = false"
 x-on:close.stop="show = false"
 x-on:keydown.escape.window="show = false"
 x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
 x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
 x-show="show"
 role="dialog"
 aria-modal="true"
 @if($title) aria-label="{{ $title }}" @endif
 class="fixed inset-0 z-[100] overflow-y-auto"
 style="display: none;"
>
 {{-- Backdrop --}}
 <div
 x-show="show"
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="fixed inset-0 bg-black/50 backdrop-blur-sm"
 @if($closeable)
 @click="show = false"
 @endif
 ></div>

 {{-- Panel --}}
 <div class="flex min-h-full items-center justify-center p-4">
 <div
 x-show="show"
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
 class="relative w-full {{ $maxWidthClasses[$maxWidth] ?? $maxWidthClasses['lg'] }}"
 >
 <div class="relative rounded-2xl bg-white shadow-modal border border-border-light/50 ">
 @if($title || $closeable)
 <div class="flex items-center justify-between border-b border-border-light px-6 py-4">
 @if($title)
 <h3 class="text-lg font-semibold text-text-primary">{{ $title }}</h3>
 @else
 <div></div>
 @endif
 @if($closeable)
<button
 @click="show = false"
 class="flex h-8 w-8 items-center justify-center rounded-lg text-text-muted transition-colors hover:bg-gray-100 hover:text-text-primary"
 aria-label="Close modal"
>
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>
 @endif
 </div>
 @endif
 <div class="px-6 py-4">
 {{ $slot }}
 </div>
 </div>
 </div>
 </div>
</div>
