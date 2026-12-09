@extends('layouts.public')

@section('title', $page->meta_title ?: $page->title)
@section('description', $page->meta_description ?? '')
@if ($page->og_image)
    @section('og_image', Storage::url($page->og_image))
@endif

@section('content')
 <div class="bg-white py-16 ">
 <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
 <div class="mb-8">
 <p class="text-sm text-fet">
 Preview Mode
 </p>
 <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
 {{ $page->title }}
 </h1>
 @if ($page->published_at)
 <p class="mt-2 text-sm text-gray-500 ">
 {{ $page->published_at->format('F j, Y') }}
 </p>
 @endif
 </div>

 @if ($page->og_image)
 <div class="mb-8 overflow-hidden rounded-2xl">
 <img
 src="{{ Storage::url($page->og_image) }}"
 alt="{{ $page->title }}"
 class="h-80 w-full object-cover"
 >
 </div>
 @endif

 <div class="prose prose-lg max-w-none ">
 {!! $page->content !!}
 </div>
 </div>
 </div>
@endsection
