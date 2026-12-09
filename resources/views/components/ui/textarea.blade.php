@props([
 'id' => null,
 'label' => null,
 'name' => null,
 'placeholder' => '',
 'value' => null,
 'rows' => 4,
 'error' => null,
 'helper' => null,
 'required' => false,
 'disabled' => false,
])

@php
$id = $id ?? $name ?? 'textarea-' . Str::random(8);
$value = $value ?? old($name);
$base = 'peer w-full rounded-xl border bg-transparent px-4 pt-8 pb-3 text-base text-text-primary transition-all duration-200 ease-spring border-border-light focus:border-fet focus:ring-2 focus:ring-fet/10 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50 resize-y min-h-[100px]';
if ($error) $base .= ' border-red-300 focus:border-red-500 focus:ring-red-500/10';
@endphp

<div {{ $attributes->except(['class'])->merge(['class' => 'group relative']) }}>
 <textarea
 id="{{ $id }}"
 name="{{ $name }}"
 rows="{{ $rows }}"
 placeholder="{{ $placeholder ?: ' ' }}"
 {{ $required ? 'required' : '' }}
 {{ $disabled ? 'disabled' : '' }}
 class="{{ $base }}"
 >{{ $value }}</textarea>

 @if ($label)
 <label
 for="{{ $id }}"
 class="absolute left-4 top-5 text-sm text-text-muted transition-all duration-200 ease-spring peer-placeholder-shown:top-5 peer-placeholder-shown:text-sm peer-focus:top-3 peer-focus:text-xs peer-focus:text-fet"
 >
 {{ $label }}
 @if ($required)<span class="text-red-600">*</span>@endif
 </label>
 @endif

 @if ($error)
 <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $error }}</p>
 @elseif ($helper)
 <p class="mt-1.5 text-xs text-text-muted">{{ $helper }}</p>
 @endif
</div>
