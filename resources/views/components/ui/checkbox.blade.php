@props([
 'id' => null,
 'name' => null,
 'label' => null,
 'checked' => false,
 'value' => '1',
 'disabled' => false,
 'error' => null,
])

@php
$id = $id ?? $name ?? 'checkbox-' . Str::random(8);
@endphp

<div {{ $attributes->except(['class'])->merge(['class' => 'flex items-start gap-3']) }}>
 <div class="relative flex h-5 w-5 shrink-0 items-center justify-center">
 <input
 id="{{ $id }}"
 type="checkbox"
 name="{{ $name }}"
 value="{{ $value }}"
 {{ $checked ? 'checked' : '' }}
 {{ $disabled ? 'disabled' : '' }}
 class="peer h-5 w-5 cursor-pointer appearance-none rounded-md border-2 border-border transition-all duration-200 ease-spring checked:border-fet checked:bg-fet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-fet/50 disabled:cursor-not-allowed disabled:opacity-50"
 >
 <svg class="pointer-events-none absolute hidden h-3.5 w-3.5 text-white peer-checked:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
 <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
 </svg>
 </div>
 @if ($label)
 <label for="{{ $id }}" class="cursor-pointer text-sm text-text-secondary transition-colors hover:text-text-primary">
 {{ $label }}
 </label>
 @endif
 @if ($error)
 <p class="text-xs text-red-600">{{ $error }}</p>
 @endif
</div>
