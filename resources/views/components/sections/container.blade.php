@props([
 'narrow' => false,
 'wide' => false,
])

@php
$class = $narrow ? 'container-narrow' : ($wide ? 'container-wide' : 'container-fet');
@endphp

<div {{ $attributes->merge(['class' => $class . ' px-4 md:px-6 lg:px-8']) }}>
 {{ $slot }}
</div>
