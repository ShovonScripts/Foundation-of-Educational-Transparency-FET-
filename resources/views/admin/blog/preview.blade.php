@extends('layouts.public')

@section('title', $blog->getMetaTitle())
@section('meta_description', $blog->meta_description ?? '')
@section('meta_keywords', $blog->meta_keywords ?? '')
@if ($blog->og_image)
 @section('og_image', Storage::url($blog->og_image))
@endif

@section('content')
 <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Blog Admin
 </a>
 </div>

 {{-- Header --}}
 <header class="mb-10">
 <div class="mb-4 flex items-center gap-3">
 @if ($blog->category)
 <span class="rounded-full bg-fet/10 px-3 py-1 text-xs font-medium text-fet">{{ $blog->category->name }}</span>
 @endif
 @if ($blog->featured)
 <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">Featured</span>
 @endif
 <span class="text-xs text-gray-500">
 @if ($blog->published_at)
 {{ $blog->published_at->format('F j, Y') }}
 @else
 Not published
 @endif
 </span>
 </div>

 <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $blog->title }}</h1>

 @if ($blog->excerpt)
 <p class="mt-4 text-lg leading-relaxed text-gray-600">{{ $blog->excerpt }}</p>
 @endif

 <div class="mt-4 flex items-center gap-3 text-sm text-gray-500">
 <span>By {{ $blog->author?->name ?? 'Unknown' }}</span>
 <span>&middot;</span>
 <span>{{ number_format($blog->view_count) }} views</span>
 </div>

 @if ($blog->tags->isNotEmpty())
 <div class="mt-4 flex flex-wrap gap-2">
 @foreach ($blog->tags as $tag)
 <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">{{ $tag->name }}</span>
 @endforeach
 </div>
 @endif
 </header>

 {{-- Featured Image --}}
 @if ($blog->featured_image)
 <div class="mb-10 overflow-hidden rounded-2xl">
 <img src="{{ Storage::url($blog->featured_image) }}" alt="{{ $blog->title }}"
 class="w-full object-cover">
 </div>
 @endif

 {{-- Content --}}
 <article class="prose prose-lg max-w-none prose-headings:font-bold prose-a:text-fet prose-img:rounded-xl">
 {!! $blog->content !!}
 </article>

 {{-- Footer --}}
 <div class="mt-12 border-t border-gray-200 pt-8">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($blog->author?->name ?? 'U', 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900">{{ $blog->author?->name ?? 'Unknown' }}</p>
 <p class="text-xs text-gray-500">Author</p>
 </div>
 </div>
 </div>
 </div>
@endsection
