@extends('admin.layouts.app')

@section('title', 'Preview: ' . $fetNews->title)
@section('breadcrumb', 'FET News / Preview')

@section('content')
<div class="mx-auto max-w-4xl">
 {{-- Header --}}
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h2 class="text-2xl font-bold text-gray-900 ">Preview News Article</h2>
 <p class="mt-1 text-sm text-gray-500 ">This is how the article will appear to visitors.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.news.edit', $fetNews) }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 Edit
 </a>
 <a href="{{ route('admin.news.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to News
 </a>
 </div>
 </div>

 {{-- Article Preview --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 {{-- Meta Bar --}}
 <div class="border-b border-gray-100 bg-gray-50/50 px-8 py-4 ">
 <div class="flex flex-wrap items-center gap-3">
 @if ($fetNews->news_source)
 <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800 ">
 {{ $fetNews->news_source }}
 </span>
 @endif
 @if ($fetNews->featured)
 <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800 ">Featured</span>
 @endif
 @if ($fetNews->published_at)
 <span class="text-xs text-gray-500">{{ $fetNews->published_at->format('F j, Y') }}</span>
 @endif
 <span class="text-xs text-gray-400">{{ number_format($fetNews->view_count) }} views</span>
 </div>
 </div>

 {{-- Featured Image --}}
 @if ($fetNews->featured_image)
 <div class="overflow-hidden">
  <img src="{{ str_starts_with($fetNews->featured_image, 'http') ? $fetNews->featured_image : Storage::url($fetNews->featured_image) }}" alt="{{ $fetNews->title }}"
  class="w-full max-h-96 object-cover" referrerpolicy="no-referrer">
 </div>
 @endif

 {{-- Content --}}
 <div class="px-8 py-8">
 <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl ">
 {{ $fetNews->title }}
 </h1>

 @if ($fetNews->excerpt)
 <p class="mt-6 text-lg leading-relaxed text-gray-600 italic border-l-4 border-fet pl-4 ">
 {{ $fetNews->excerpt }}
 </p>
 @endif

 @if ($fetNews->content)
 <div class="mt-10 prose prose-lg max-w-none prose-headings:font-bold prose-a:text-fet prose-img:rounded-xl ">
 {!! $fetNews->content !!}
 </div>
 @endif

 @if ($fetNews->source_url)
 <div class="mt-10 flex justify-center">
 <a href="{{ $fetNews->source_url }}" target="_blank"
 class="inline-flex items-center gap-3 rounded-xl bg-fet px-8 py-4 text-base font-semibold text-white shadow-lg transition-all hover:bg-fet-dark hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
 </svg>
 Read Original Article
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
 </svg>
 </a>
 </div>
 @endif
 </div>

 {{-- Footer --}}
 <div class="border-t border-gray-100 px-8 py-6 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($fetNews->author?->name ?? 'F', 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900 ">{{ $fetNews->author?->name ?? 'FET' }}</p>
 <p class="text-xs text-gray-500">Author</p>
 </div>
 </div>
 </div>
 </div>
</div>
@endsection
