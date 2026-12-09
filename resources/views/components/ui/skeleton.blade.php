@props([
 'variant' => 'text',
 'width' => null,
 'height' => null,
 'lines' => 1,
 'rounded' => true,
 'avatarSize' => null,
])

@php
$shapes = [
 'text' => 'h-4',
 'title' => 'h-6 w-3/4',
 'avatar' => 'h-12 w-12 rounded-full',
 'image' => 'aspect-video w-full',
 'button' => 'h-10 w-24',
 'card' => 'aspect-[3/4] w-full',
 'custom' => '',
];
$shape = $shapes[$variant] ?? $shapes['text'];
$round = $rounded ? 'rounded-lg' : '';
$w = $width ? "w-{$width}" : '';
$h = $height ? "h-{$height}" : '';
@endphp

@switch($variant)
 @case('avatar-with-text')
 <div {{ $attributes->merge(['class' => 'flex items-center gap-4']) }} role="status" aria-label="Loading">
 <div class="skeleton h-{{ $avatarSize ?? '12' }} w-{{ $avatarSize ?? '12' }} rounded-full shrink-0"></div>
 <div class="flex-1 space-y-2">
 <div class="skeleton h-4 w-3/4 rounded-lg"></div>
 <div class="skeleton h-3 w-1/2 rounded-lg"></div>
 </div>
 </div>
 @break
 @case('paragraph')
 <div {{ $attributes->merge(['class' => 'space-y-2']) }} role="status" aria-label="Loading">
 @for ($i = 0; $i < $lines; $i++)
 <div class="skeleton h-4 rounded-lg {{ $i === $lines - 1 ? 'w-2/3' : 'w-full' }}"></div>
 @endfor
 </div>
 @break
 @case('table-row')
 <div {{ $attributes->merge(['class' => 'flex gap-4']) }} role="status" aria-label="Loading">
 <div class="skeleton h-10 w-10 rounded-lg shrink-0"></div>
 <div class="flex-1 space-y-2">
 <div class="skeleton h-4 w-1/3 rounded-lg"></div>
 <div class="skeleton h-3 w-2/3 rounded-lg"></div>
 </div>
 <div class="skeleton h-8 w-20 rounded-lg shrink-0"></div>
 </div>
 @break
 @default
 <div {{ $attributes->merge(['class' => 'space-y-3']) }} role="status" aria-label="Loading">
 @for ($i = 0; $i < $lines; $i++)
 <div class="skeleton {{ $shape }} {{ $round }} {{ $w }} {{ $h }}"></div>
 @endfor
 </div>
@endswitch
