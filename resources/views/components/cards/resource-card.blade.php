@props([
 'title' => null,
 'description' => null,
 'href' => null,
 'type' => null,
 'fileSize' => null,
 'icon' => null,
 'downloadCount' => null,
])

@php
$typeIcons = [
 'pdf' => '<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>',
 'doc' => '<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
 'video' => '<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>',
 'link' => '<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>',
];
$typeColors = [
 'pdf' => 'bg-red-100 text-red-600',
 'doc' => 'bg-blue-100 text-blue-600',
 'video' => 'bg-purple-100 text-purple-600',
 'link' => 'bg-fet/10 text-fet',
];
@endphp

<a
 href="{{ $href }}"
 aria-label="{{ $title ?? 'Resource' }}"
 {{ $attributes->merge(['class' => 'group card-hover flex items-start gap-4 p-5']) }}
>
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $typeColors[$type] ?? 'bg-gray-100 text-text-muted' }} transition-all duration-300 group-hover:scale-105">
 {!! $typeIcons[$type] ?? $typeIcons['link'] !!}
 </div>

 <div class="min-w-0 flex-1">
 @if ($title)
 <h3 class="text-sm font-semibold text-text-primary transition-colors group-hover:text-fet">{{ $title }}</h3>
 @endif

 @if ($description)
 <p class="mt-1 line-clamp-1 text-xs text-text-secondary">{{ $description }}</p>
 @endif

 <div class="mt-2 flex items-center gap-3 text-xs text-text-muted">
 @if ($type)
 <span class="badge badge-gray">{{ strtoupper($type) }}</span>
 @endif
 @if ($fileSize)
 <span>{{ $fileSize }}</span>
 @endif
 @if ($downloadCount)
 <span class="flex items-center gap-1">
 <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
 {{ $downloadCount }}
 </span>
 @endif
 </div>
 </div>

 <svg class="mt-3 h-4 w-4 shrink-0 text-text-muted transition-all duration-300 group-hover:translate-x-1 group-hover:text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
 </svg>
</a>
