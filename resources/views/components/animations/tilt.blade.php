@props([
 'maxTilt' => 3,
 'perspective' => 1000,
 'scale' => 1.01,
 'glare' => false,
])

<div
 x-data="{ tilt: { x: 0, y: 0 } }"
 x-on:mousemove="
 const rect = $el.getBoundingClientRect();
 const x = (event.clientX - rect.left) / rect.width;
 const y = (event.clientY - rect.top) / rect.height;
 tilt.x = (x - 0.5) * {{ $maxTilt }};
 tilt.y = (0.5 - y) * {{ $maxTilt }};
 $el.style.transform = `perspective({{ $perspective }}px) rotateX(${tilt.y}deg) rotateY(${tilt.x}deg) scale{{ $scale > 1 ? '(' . $scale . ')' : '(1)' }}`;
 "
 x-on:mouseleave="
 tilt.x = 0; tilt.y = 0;
 $el.style.transform = `perspective({{ $perspective }}px) rotateX(0deg) rotateY(0deg) scale(1)`;
 "
 {{ $attributes->merge(['class' => 'transition-transform duration-200 ease-out will-change-transform']) }}
 style="transform-style: preserve-3d;"
>
 @if ($glare)
 <div
 x-data="{ glare: 0 }"
 x-on:mousemove="glare = (event.clientX / window.innerWidth) * 100"
 class="pointer-events-none absolute inset-0 rounded-[inherit]"
 :style="`background: linear-gradient(135deg, rgba(255,255,255,${glare / 400}) 0%, transparent 50%);`"
 ></div>
 @endif
 {{ $slot }}
</div>
