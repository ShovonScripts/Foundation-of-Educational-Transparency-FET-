@props([
 'quote' => null,
 'author' => null,
 'position' => null,
 'image' => null,
 'rating' => null,
 'glass' => false,
])

@php
 $imageUrl = $image;
 if ($image && !str_starts_with($image, 'http') && !str_starts_with($image, 'data:')) {
 $imageUrl = Storage::url($image);
 }
@endphp

<div {{ $attributes->merge(['class' => ($glass ? 'card-glass' : 'card-base') . ' p-6 md:p-8']) }}>
 @if ($rating)
 <div class="flex items-center gap-0.5 mb-4">
 @for ($i = 0; $i < 5; $i++)
 <svg class="h-4 w-4 {{ $i < $rating ? 'text-yellow-500' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
 <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
 </svg>
 @endfor
 </div>
 @endif

 <svg class="h-6 w-6 text-fet/20 mb-2" fill="currentColor" viewBox="0 0 24 24">
 <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
 </svg>

 @if ($quote)
 <blockquote class="text-sm leading-relaxed text-text-secondary italic">
 "{{ $quote }}"
 </blockquote>
 @endif

 <div class="mt-6 flex items-center gap-3">
 @if ($imageUrl)
 <img src="{{ $imageUrl }}" alt="{{ $author }}" class="h-10 w-10 rounded-full object-cover" loading="lazy">
 @else
 <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-fet/10 to-fet/20 text-sm font-bold text-fet">
 {{ $author ? substr($author, 0, 1) : '?' }}
 </div>
 @endif
 <div>
 @if ($author)
 <p class="text-sm font-semibold text-text-primary">{{ $author }}</p>
 @endif
 @if ($position)
 <p class="text-xs text-text-muted">{{ $position }}</p>
 @endif
 </div>
 </div>
</div>
