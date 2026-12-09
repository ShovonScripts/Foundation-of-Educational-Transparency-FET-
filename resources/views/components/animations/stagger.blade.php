@props([
 'animation' => 'fade-up',
 'step' => 100,
 'threshold' => 0.1,
])

<div
 x-intersect:enter="$el.querySelectorAll('.animate-stagger-item').forEach((el, i) => { setTimeout(() => el.classList.add('visible'), i * {{ $step }}) })"
 {{ $attributes->merge(['class' => 'stagger-container']) }}
>
 {{ $slot }}
</div>
