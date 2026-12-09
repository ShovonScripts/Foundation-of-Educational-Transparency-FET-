@props([
 'title' => null,
 'subtitle' => null,
 'align' => 'center',
 'badge' => null,
])

@php
$alignments = [
 'center' => 'text-center items-center',
 'left' => 'text-left items-start',
 'right' => 'text-right items-end',
];
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col mb-12 md:mb-16 ' . ($alignments[$align] ?? $alignments['center'])]) }}>
 @if ($badge)
 <span class="badge-green mb-4 @if ($align === 'center') mx-auto @endif">{{ $badge }}</span>
 @endif

 @if ($title)
 <h2 class="section-title">{{ $title }}</h2>
 @endif

 @if ($subtitle)
 <p class="section-subtitle @if ($align === 'center') mx-auto @endif">{{ $subtitle }}</p>
 @endif

 {{ $slot }}
</div>
