@props([
 'animation' => 'fade-up',
 'delay' => 0,
 'duration' => null,
])

<div
 x-intersect="$el.classList.add('visible')"
 class="animate animate-{{ $animation }}"
 style="--stagger-delay: {{ $delay }}ms; {{ $duration ? '--duration-reveal: ' . $duration . 'ms' : '' }}"
 {{ $attributes }}
>
 {{ $slot }}
</div>
