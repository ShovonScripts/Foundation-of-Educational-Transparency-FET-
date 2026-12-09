@props([
 'title' => '',
 'description' => '',
 'icon' => null,
 'hero' => null,
 'href' => '#',
])

<a
 href="{{ $href }}"
 class="group block rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 transition-all duration-300 hover:shadow-elevated hover:-translate-y-0.5 "
>
 <div class="flex items-start gap-4">
 @if ($icon)
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet transition-colors group-hover:bg-fet group-hover:text-white :bg-fet :text-white">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
 </svg>
 </div>
 @endif
 <div class="min-w-0 flex-1">
 <h3 class="text-base font-semibold text-gray-900 group-hover:text-fet :text-fet-light">{{ $title }}</h3>
 @if ($description)
 <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $description }}</p>
 @endif
 @if ($hero)
 <p class="mt-2 text-xs text-gray-400 truncate">
 <span class="font-medium text-gray-500 ">Current:</span> {{ $hero }}
 </p>
 @endif
 </div>
 <svg class="mt-1 h-5 w-5 shrink-0 text-gray-300 transition-colors group-hover:text-fet :text-fet-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
 </svg>
 </div>
</a>
