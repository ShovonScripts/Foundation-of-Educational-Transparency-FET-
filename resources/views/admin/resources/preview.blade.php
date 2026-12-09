@extends('layouts.public')

@section('title', $resource->getMetaTitle())
@section('meta_description', $resource->meta_description)
@section('meta_keywords', $resource->meta_keywords)
@if ($resource->og_image)
 @section('og_image', Storage::url($resource->og_image))
@endif

@section('content')
 <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.resources.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Resources Admin
 </a>
 </div>

 {{-- Header --}}
 <header class="mb-10">
 <div class="mb-4 flex flex-wrap items-center gap-3">
 @if ($resource->category)
 <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800 ">
 {{ $resource->category->name }}
 </span>
 @endif
 @if ($resource->featured)
 <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">Featured</span>
 @endif
 @if ($resource->published_at)
 <span class="text-xs text-gray-500">Published {{ $resource->published_at->format('F j, Y') }}</span>
 @endif
 <span class="text-xs text-gray-400">{{ number_format($resource->download_count) }} downloads</span>
 </div>

 <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl leading-tight">
 {{ $resource->title }}
 </h1>

 @if ($resource->short_description)
 <p class="mt-4 text-lg leading-relaxed text-gray-600 border-l-4 border-fet pl-4">
 {{ $resource->short_description }}
 </p>
 @endif
 </header>

 {{-- Cover Image --}}
 @if ($resource->thumbnail)
 <div class="mb-10 overflow-hidden rounded-2xl">
 <img src="{{ Storage::url($resource->thumbnail) }}" alt="{{ $resource->title }}"
 class="w-full max-h-96 object-cover">
 </div>
 @endif

 {{-- File Info Card --}}
 @if ($resource->file_path)
 <div class="mb-10 rounded-2xl bg-gray-50 p-8 ">
 <div class="flex flex-col items-center gap-6 sm:flex-row">
 <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-10 w-10 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
 </svg>
 </div>
 <div class="flex-1 text-center sm:text-left">
 <p class="text-lg font-semibold text-gray-900 ">{{ basename($resource->file_path) }}</p>
 <div class="mt-2 flex flex-wrap justify-center gap-4 sm:justify-start">
 @if ($resource->file_type)
 <span class="text-sm text-gray-500">
 <span class="font-medium">Type:</span> {{ strtoupper($resource->file_type) }}
 </span>
 @endif
 @if ($resource->file_size)
 <span class="text-sm text-gray-500">
 <span class="font-medium">Size:</span> {{ number_format($resource->file_size / 1024, 1) }} KB
 </span>
 @endif
 </div>
 </div>
 <a href="{{ Storage::url($resource->file_path) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-xl bg-fet px-8 py-4 text-base font-semibold text-white shadow-lg transition-all hover:bg-fet-dark hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
 </svg>
 Download
 </a>
 </div>
 </div>
 @endif

 {{-- Description --}}
 @if ($resource->description)
 <article class="prose prose-lg max-w-none prose-headings:font-bold prose-a:text-fet prose-img:rounded-xl">
 {!! $resource->description !!}
 </article>
 @endif

 {{-- Footer --}}
 <div class="mt-12 border-t border-gray-200 pt-8 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($resource->author?->name ?? 'F', 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900 ">{{ $resource->author?->name ?? 'FET' }}</p>
 <p class="text-xs text-gray-500 ">Resource Author</p>
 </div>
 </div>
 </div>
 </div>
@endsection
