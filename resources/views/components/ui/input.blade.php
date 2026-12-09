@props([
 'id' => null,
 'label' => null,
 'name' => null,
 'type' => 'text',
 'placeholder' => '',
 'value' => null,
 'error' => null,
 'helper' => null,
 'required' => false,
 'disabled' => false,
'leadingIcon' => null,
 'trailingIcon' => null,
 'autocomplete' => null,
 'variant' => 'outlined',
 ])

 @php
 $id = $id ?? $name ?? 'input-' . Str::random(8);
 $value = $value ?? old($name);
$base = 'peer w-full rounded-xl border bg-transparent px-4 pt-6 pb-2 text-base text-text-primary transition-all duration-200 ease-spring focus:outline-none disabled:cursor-not-allowed disabled:opacity-50';
if ($leadingIcon) $base .= ' pl-10';
if ($variant === 'filled') {
 $base .= ' border-transparent bg-surface-secondary focus:bg-white focus:border-fet focus:ring-2 focus:ring-fet/10 :bg-gray-800';
} else {
 $base .= ' border-border-light focus:border-fet focus:ring-2 focus:ring-fet/10';
}
if ($error) $base .= ' border-red-300 focus:border-red-500 focus:ring-red-500/10';
@endphp

<div {{ $attributes->except(['class'])->merge(['class' => 'group relative']) }}>
 @if ($leadingIcon)
 <div class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted transition-colors duration-200 peer-focus:text-fet">
 {!! $leadingIcon !!}
 </div>
 @endif

 <input
 id="{{ $id }}"
 type="{{ $type }}"
 name="{{ $name }}"
 value="{{ $value }}"
 placeholder="{{ $placeholder ?: ' ' }}"
 {{ $required ? 'required' : '' }}
 {{ $disabled ? 'disabled' : '' }}
 @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
 class="{{ $base }}"
 >

 @if ($label)
 <label
 for="{{ $id }}"
 class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-text-muted transition-all duration-200 ease-spring peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:text-sm peer-focus:top-3 peer-focus:-translate-y-0 peer-focus:text-xs peer-focus:text-fet {{ $leadingIcon ? 'peer-placeholder-shown:left-10 peer-focus:left-4' : '' }}"
 >
 {{ $label }}
 @if ($required)<span class="text-red-600">*</span>@endif
 </label>
 @endif

 @if ($trailingIcon)
 <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-text-muted">
 {!! $trailingIcon !!}
 </div>
 @endif

 @if ($error)
 <p role="alert" class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
 <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $error }}
 </p>
 @elseif ($helper)
 <p class="mt-1.5 text-xs text-text-muted">{{ $helper }}</p>
 @endif
</div>
