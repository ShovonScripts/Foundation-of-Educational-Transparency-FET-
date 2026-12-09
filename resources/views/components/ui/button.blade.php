@props([
 'variant' => 'primary',
 'size' => 'md',
 'href' => null,
 'type' => 'button',
 'loading' => false,
 'disabled' => false,
 'icon' => null,
 'iconPosition' => 'left',
 'ripple' => true,
 'pill' => false,
 'fullWidth' => false,
])

@php
$variantClass = match($variant) {
 'primary' => 'btn-primary',
 'accent' => 'btn-accent',
 'outline' => 'btn-outline',
 'ghost' => 'btn-ghost',
 'white' => 'btn-white',
 'white-outline' => 'btn-white-outline',
 'soft' => 'btn-soft',
 'gradient' => 'btn-gradient',
 'gradient-accent' => 'btn-gradient-accent',
 'youtube' => 'btn-youtube',
 default => 'btn-primary',
};
$sizeClass = match($size) {
 'sm' => 'btn-sm',
 'md' => 'btn-md',
 'lg' => 'btn-lg',
 default => 'btn-md',
};
$classes = $variantClass . ' ' . $sizeClass;
if ($ripple) $classes .= ' ripple';
if ($loading) $classes .= ' pointer-events-none opacity-80';
if ($pill) $classes .= ' btn-pill';
if ($fullWidth) $classes .= ' w-full';
@endphp

@if ($href)
 <a
 href="{{ $href }}"
 {{ $attributes->merge(['class' => $classes]) }}
 {{ $disabled ? 'aria-disabled="true" tabindex="-1"' : '' }}
 >
 @if ($icon && $iconPosition === 'left')
 <span class="shrink-0">{!! $icon !!}</span>
 @endif
 @if ($loading)
 <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
 </svg>
 @endif
 {{ $slot }}
 @if ($icon && $iconPosition === 'right')
 <span class="shrink-0">{!! $icon !!}</span>
 @endif
 </a>
@else
 <button
 type="{{ $type }}"
 {{ $attributes->merge(['class' => $classes]) }}
 {{ $disabled ? 'disabled' : '' }}
 >
 @if ($icon && $iconPosition === 'left')
 <span class="shrink-0">{!! $icon !!}</span>
 @endif
 @if ($loading)
 <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
 </svg>
 @endif
 {{ $slot }}
 @if ($icon && $iconPosition === 'right')
 <span class="shrink-0">{!! $icon !!}</span>
 @endif
 </button>
@endif
