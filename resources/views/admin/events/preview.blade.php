@extends('layouts.public')

@section('title', $event->getMetaTitle())
@section('meta_description', $event->meta_description ?? '')
@section('meta_keywords', $event->meta_keywords ?? '')
@if ($event->og_image)
 @section('og_image', Storage::url($event->og_image))
@endif

@section('content')
 <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
 <div class="mb-8">
 <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Events Admin
 </a>
 </div>

 <header class="mb-10">
 <div class="mb-4 flex flex-wrap items-center gap-3">
 @if ($event->featured)
 <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">Featured</span>
 @endif
 @php
 $isUpcoming = $event->start_date >= now();
 $isPast = $event->end_date && $event->end_date < now();
 @endphp
 @if ($isUpcoming)
 <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">Upcoming</span>
 @elseif ($isPast)
 <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">Past</span>
 @endif
 <span class="text-xs text-gray-500">
 @if ($event->published_at)
 Published {{ $event->published_at->format('M j, Y') }}
 @else
 Not published
 @endif
 </span>
 </div>

 <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $event->title }}</h1>

 @if ($event->short_description)
 <p class="mt-4 text-lg leading-relaxed text-gray-600">{{ $event->short_description }}</p>
 @endif

 <div class="mt-4 flex items-center gap-3 text-sm text-gray-500">
 <span>By {{ $event->author?->name ?? 'Unknown' }}</span>
 <span>&middot;</span>
 <span>{{ number_format($event->view_count) }} views</span>
 </div>

 <div class="mt-6 grid gap-4 rounded-2xl bg-gray-50 p-6 sm:grid-cols-2">
 <div class="flex items-start gap-3">
 <svg class="mt-0.5 h-5 w-5 shrink-0 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 <div>
 <p class="text-sm font-semibold text-gray-900 ">{{ $event->start_date->format('F j, Y') }}</p>
 <p class="text-xs text-gray-500 ">
 {{ $event->start_date->format('g:i A') }}
 @if ($event->end_date)
 – {{ $event->end_date->format('g:i A') }}
 @endif
 </p>
 </div>
 </div>

 @if ($event->venue || $event->address)
 <div class="flex items-start gap-3">
 <svg class="mt-0.5 h-5 w-5 shrink-0 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 <div>
 @if ($event->venue)
 <p class="text-sm font-semibold text-gray-900 ">{{ $event->venue }}</p>
 @endif
 @if ($event->address)
 <p class="text-xs text-gray-500 ">{{ $event->address }}</p>
 @endif
 </div>
 </div>
 @endif
 </div>
 </header>

 @if ($event->thumbnail)
 <div class="mb-10 overflow-hidden rounded-2xl">
 <img src="{{ Storage::url($event->thumbnail) }}" alt="{{ $event->title }}"
 class="w-full object-cover">
 </div>
 @endif

 <article class="prose prose-lg max-w-none prose-headings:font-bold prose-a:text-fet prose-img:rounded-xl">
 {!! $event->description !!}
 </article>

 @if ($event->galleries->isNotEmpty())
 <div class="mt-12">
 <h2 class="mb-6 text-2xl font-bold text-gray-900 ">Gallery</h2>
 <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
 @foreach ($event->galleries as $gallery)
 <div class="overflow-hidden rounded-xl">
 <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->caption ?? '' }}"
 class="h-48 w-full object-cover transition hover:scale-105">
 @if ($gallery->caption)
 <p class="mt-2 text-sm text-gray-500 ">{{ $gallery->caption }}</p>
 @endif
 </div>
 @endforeach
 </div>
 </div>
 @endif

 <div class="mt-12 border-t border-gray-200 pt-8">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($event->author?->name ?? 'U', 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900">{{ $event->author?->name ?? 'Unknown' }}</p>
 <p class="text-xs text-gray-500">Author</p>
 </div>
 </div>
 </div>
 </div>
@endsection
