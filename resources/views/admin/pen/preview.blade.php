@extends('layouts.public')

@section('title', $penArticle->getMetaTitle())
@section('meta_description', $penArticle->meta_description)
@section('meta_keywords', $penArticle->meta_keywords)
@if ($penArticle->og_image)
 @section('og_image', Storage::url($penArticle->og_image))
@endif

@section('content')
 <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.pen.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to PEN Admin
 </a>
 </div>

 {{-- Category & Featured Badge --}}
 <div class="mb-6 flex flex-wrap items-center gap-3">
 @if ($penArticle->category)
 <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800 ">
 {{ $penArticle->category->name }}
 </span>
 @endif
 @if ($penArticle->featured)
 <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">Featured</span>
 @endif
 <span class="text-xs text-gray-400" x-data x-init="
 (function(el) {
 const text = {{ json_encode(strip_tags($penArticle->content ?? '')) }};
 const words = text.trim() ? text.split(/\s+/).length : 0;
 const minutes = Math.max(1, Math.ceil(words / 200));
 el.textContent = minutes + ' min read';
 })(this.$el);
 "></span>
 </div>

 {{-- Title --}}
 <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl leading-tight">
 {{ $penArticle->title }}
 </h1>

 {{-- Excerpt --}}
 @if ($penArticle->excerpt)
 <p class="mt-6 text-lg leading-relaxed text-gray-600 italic border-l-4 border-fet pl-4">
 {{ $penArticle->excerpt }}
 </p>
 @endif

 {{-- Author & Date --}}
 <div class="mt-8 flex items-center gap-4 border-b border-gray-200 pb-6">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($penArticle->author?->name ?? 'U', 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900">{{ $penArticle->author?->name ?? 'Unknown Author' }}</p>
 <div class="flex items-center gap-2 text-xs text-gray-500">
 @if ($penArticle->published_at)
 <span>{{ $penArticle->published_at->format('F j, Y') }}</span>
 @else
 <span>Not published</span>
 @endif
 <span>&middot;</span>
 <span>{{ number_format($penArticle->view_count) }} views</span>
 </div>
 </div>
 </div>

 {{-- Hero Image --}}
 @if ($penArticle->featured_image)
 <div class="mt-8 overflow-hidden rounded-2xl">
 <img src="{{ Storage::url($penArticle->featured_image) }}" alt="{{ $penArticle->title }}"
 class="w-full max-h-96 object-cover">
 </div>
 @endif

 {{-- Content --}}
 <div class="mt-10 prose prose-lg max-w-none prose-headings:font-bold prose-a:text-fet prose-img:rounded-xl">
 {!! $penArticle->content !!}
 </div>

 {{-- Share Buttons (UI only) --}}
 <div class="mt-12 border-t border-gray-200 pt-8">
 <div class="flex items-center gap-4">
 <span class="text-sm font-medium text-gray-600">Share this article</span>
 <button type="button" x-data @click="alert('Share link copied!')"
 class="rounded-lg bg-gray-100 p-2 text-gray-600 transition hover:bg-fet hover:text-white ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
 </svg>
 </button>
 <button type="button" x-data @click="alert('Link copied!')"
 class="rounded-lg bg-gray-100 p-2 text-gray-600 transition hover:bg-fet hover:text-white ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 </button>
 <button type="button" x-data @click="alert('Tweet composed!')"
 class="rounded-lg bg-gray-100 p-2 text-gray-600 transition hover:bg-fet hover:text-white ">
 <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
 <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
 </svg>
 </button>
 </div>
 </div>

 {{-- Author Bio --}}
 <div class="mt-8 rounded-2xl bg-gray-50 p-8 ">
 <div class="flex items-center gap-4">
 <div class="flex h-14 w-14 items-center justify-center rounded-full bg-fet/10 text-xl font-bold text-fet">
 {{ strtoupper(substr($penArticle->author?->name ?? 'U', 0, 1)) }}
 </div>
 <div>
 <p class="text-base font-semibold text-gray-900 ">{{ $penArticle->author?->name ?? 'Unknown Author' }}</p>
 <p class="text-sm text-gray-500">Published on PEN — Positive Education for Nation</p>
 </div>
 </div>
 </div>
 </article>
@endsection
