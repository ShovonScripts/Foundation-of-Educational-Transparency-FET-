@extends('admin.layouts.app')

@section('title', 'Preview Book')
@section('breadcrumb', 'Books / Preview')

@section('content')
<div class="mx-auto max-w-4xl">
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h2 class="text-2xl font-bold tracking-tight text-gray-900 ">Preview</h2>
 <p class="mt-1 text-sm text-gray-500 ">Review how this book will look on the site.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.books.edit', $book) }}"
 class="btn-ghost btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 Edit
 </a>
 <a href="{{ route('admin.books.index') }}"
 class="btn-ghost btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Books
 </a>
 </div>
 </div>

 <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 @if ($book->cover_image)
 <div class="flex items-center justify-center bg-gray-50 p-8 ">
 <img src="{{ str_starts_with($book->cover_image, 'http') ? $book->cover_image : Storage::url($book->cover_image) }}" alt="{{ $book->title }}"
 class="max-h-96 rounded-lg object-contain shadow-md">
 </div>
 @endif

 <div class="p-8 lg:p-12">
 <div class="mb-6">
 <div class="mb-3 flex items-center gap-2">
 @if ($book->category)
 <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ">
 {{ $book->category->name }}
 </span>
 @endif
 @if ($book->featured)
 <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 ">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
 <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
 </svg>
 Featured
 </span>
 @endif
 <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 ">
 {{ $book->status->label() }}
 </span>
 </div>

 <h1 class="text-3xl font-bold tracking-tight text-gray-900 ">{{ $book->title }}</h1>

 @if ($book->author_name || $book->publisher || $book->publication_year)
 <p class="mt-3 text-sm text-gray-500">
 @if ($book->author_name)By <span class="font-medium text-gray-700 ">{{ $book->author_name }}</span>@endif
 @if ($book->publisher)@if($book->author_name) &middot; @endifPublished by {{ $book->publisher }}@endif
 @if ($book->publication_year)@if($book->author_name || $book->publisher) &middot; @endif{{ $book->publication_year }}@endif
 </p>
 @endif
 </div>

 <div class="mb-8 flex flex-wrap items-center gap-4 text-sm text-gray-500 ">
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 @if ($book->published_at)
 {{ $book->published_at->format('M d, Y') }}
 @else
 Not published
 @endif
 </span>
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 {{ number_format($book->view_count) }} views
 </span>
 @if ($book->page_count)
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
 </svg>
 {{ $book->page_count }} pages
 </span>
 @endif
 </div>

 @if ($book->isbn || $book->page_count || $book->buy_link || $book->pdf_file)
 <div class="mb-8 flex flex-wrap gap-4">
 @if ($book->isbn)
 <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 ">
 <span class="text-xs text-gray-500 block">ISBN</span>
 <span class="text-sm font-medium text-gray-900 ">{{ $book->isbn }}</span>
 </div>
 @endif
 @if ($book->page_count)
 <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 ">
 <span class="text-xs text-gray-500 block">Pages</span>
 <span class="text-sm font-medium text-gray-900 ">{{ $book->page_count }}</span>
 </div>
 @endif
 </div>
 @endif

 @if ($book->buy_link || $book->pdf_file)
 <div class="mb-8 flex flex-wrap gap-3">
 @if ($book->buy_link)
 <a href="{{ $book->buy_link }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 Buy This Book
 </a>
 @endif
 @if ($book->pdf_file)
 <a href="{{ Storage::url($book->pdf_file) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
 </svg>
 Download PDF
 </a>
 @endif
 </div>
 @endif

 @if ($book->short_description)
 <div class="mb-8 border-l-4 border-fet pl-4">
 <p class="text-lg italic leading-relaxed text-gray-600 ">{{ $book->short_description }}</p>
 </div>
 @endif

 @if ($book->description)
 <div class="prose prose-gray max-w-none 
 prose-headings:font-bold prose-a:text-fet prose-a:no-underline hover:prose-a:underline
 prose-code:rounded prose-code:bg-gray-100 prose-code:px-1.5 prose-code:py-0.5 prose-code:text-sm :bg-gray-800
 prose-img:rounded-xl">
 {!! $book->description !!}
 </div>
 @endif
 </div>
 </article>

 <div class="mt-8 flex items-center justify-center">
 <a href="{{ route('admin.books.edit', $book) }}"
 class="inline-flex items-center gap-2 rounded-xl bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 Edit Book
 </a>
 </div>
</div>
@endsection
