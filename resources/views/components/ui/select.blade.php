@props([
 'id' => null,
 'label' => null,
 'name' => null,
 'options' => [],
 'placeholder' => 'Select an option',
 'selected' => null,
 'error' => null,
 'required' => false,
 'disabled' => false,
])

@php
$id = $id ?? $name ?? 'select-' . Str::random(8);
$selected = $selected ?? old($name);
$base = 'peer w-full appearance-none rounded-xl border bg-transparent px-4 pt-6 pb-2 text-base text-text-primary transition-all duration-200 ease-spring border-border-light focus:border-fet focus:ring-2 focus:ring-fet/10 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50';
if ($error) $base .= ' border-red-300 focus:border-red-500 focus:ring-red-500/10';
@endphp

<div {{ $attributes->except(['class'])->merge(['class' => 'group relative']) }}>
 <select
 id="{{ $id }}"
 name="{{ $name }}"
 {{ $required ? 'required' : '' }}
 {{ $disabled ? 'disabled' : '' }}
 class="{{ $base }}"
 >
 @if ($placeholder)
 <option value="" disabled {{ is_null($selected) ? 'selected' : '' }}>{{ $placeholder }}</option>
 @endif
 @foreach ($options as $value => $option)
 <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $option }}</option>
 @endforeach
 </select>

 <div class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-text-muted">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
 </div>

 @if ($label)
 <label
 for="{{ $id }}"
 class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-text-muted transition-all duration-200 ease-spring peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:text-sm peer-focus:top-3 peer-focus:-translate-y-0 peer-focus:text-xs peer-focus:text-fet"
 >
 {{ $label }}
 @if ($required)<span class="text-red-600">*</span>@endif
 </label>
 @endif

 @if ($error)
 <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $error }}</p>
 @endif
</div>
