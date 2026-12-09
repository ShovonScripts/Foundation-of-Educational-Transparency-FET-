@props([
 'tabs' => [],
 'active' => null,
 'variant' => 'underline',
])

@php
$activeTab = $active ?? ($tabs[0] ?? null);
@endphp

<div
 x-data="{ active: '{{ $activeTab }}' }"
 {{ $attributes->merge(['class' => 'w-full']) }}
>
 <div class="flex border-b border-border-light" role="tablist">
 @foreach ($tabs as $value => $label)
 <button
 @click="active = '{{ $value }}'"
 role="tab"
 :aria-selected="active === '{{ $value }}'"
 class="relative px-5 py-3 text-sm font-medium transition-colors duration-200"
 :class="active === '{{ $value }}' ? 'text-fet' : 'text-text-muted hover:text-text-secondary'"
 >
 {{ $label }}
 <span
 x-show="active === '{{ $value }}'"
 class="absolute bottom-0 left-0 right-0 h-0.5 bg-fet"
 x-transition:enter="transition ease-out duration-200"
 ></span>
 </button>
 @endforeach
 </div>

 <div class="mt-6">
 {{ $slot }}
 </div>
</div>
