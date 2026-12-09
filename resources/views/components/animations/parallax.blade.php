@props([
 'speed' => 0.15,
 'direction' => 'up',
 'fade' => false,
])

@php
$dir = match($direction) {
 'up' => 1,
 'down' => -1,
 default => 1,
};
@endphp

<div
 x-data="{ offset: 0, opacity: 1 }"
 x-init="
 window.addEventListener('scroll', () => {
 const rect = $el.getBoundingClientRect();
 const scrolled = window.innerHeight - rect.top;
 const progress = Math.min(Math.max(scrolled / (window.innerHeight + rect.height), 0), 1);
 if (scrolled > 0 && rect.top < window.innerHeight) {
 offset = scrolled * {{ $speed }} * {{ $dir }};
 $el.style.transform = `translateY(${offset}px)`;
 @if($fade)
 opacity = progress;
 $el.style.opacity = opacity;
 @endif
 }
 }, { passive: true })
 "
 {{ $attributes->merge(['class' => 'will-change-transform']) }}
 style="transform: translateY(0);"
>
 {{ $slot }}
</div>
