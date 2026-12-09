@props([
 'name' => 'modal',
 'maxWidth' => 'lg',
 'show' => false,
])

@php
 $maxWidthClasses = [
 'sm' => 'max-w-sm',
 'md' => 'max-w-md',
 'lg' => 'max-w-lg',
 'xl' => 'max-w-xl',
 '2xl' => 'max-w-2xl',
 '3xl' => 'max-w-3xl',
 ][$maxWidth] ?? 'max-w-lg';
@endphp

<div
 x-data="{ show: @js($show) }"
 x-show="show"
 x-on:open-modal.window="if ($event.detail === '{{ $name }}') show = true"
 x-on:close-modal.window="if ($event.detail === '{{ $name }}') show = false"
 x-on:keydown.escape.window="show = false"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4 py-6"
 style="display: none;"
>
 <div @click="show = false" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm"></div>

 <div
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0 scale-95"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 class="relative z-10 w-full {{ $maxWidthClasses }} rounded-2xl bg-white shadow-xl "
 >
 {{ $slot }}
 </div>
</div>
