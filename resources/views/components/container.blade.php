@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'container-fet px-4 md:px-6 lg:px-8 ' . $class]) }}>
 {{ $slot }}
</div>
