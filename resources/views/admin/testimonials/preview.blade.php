@extends('layouts.public')

@section('title', $testimonial->name . ' - Testimonial')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Testimonials
 </a>
 </div>

 {{-- Testimonial Card --}}
 <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 ">
 {{-- Header Section --}}
 <div class="bg-gradient-to-r from-fet to-fet-dark px-8 py-12 text-center sm:px-12">
 <div class="mx-auto flex flex-col items-center">
 <div class="flex-shrink-0">
 @if ($testimonial->photo)
 <img src="{{ str_starts_with($testimonial->photo, 'http') ? $testimonial->photo : Storage::url($testimonial->photo) }}" alt="{{ $testimonial->name }}"
 class="h-24 w-24 rounded-full border-4 border-white/30 object-cover shadow-xl sm:h-28 sm:w-28">
 @else
 <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-white/30 bg-white/10 text-3xl font-bold text-white sm:h-28 sm:w-28">
 {{ strtoupper(substr($testimonial->name, 0, 1)) }}
 </div>
 @endif
 </div>
 <div class="mt-4">
 <h1 class="text-2xl font-bold text-white sm:text-3xl">{{ $testimonial->name }}</h1>
 @if ($testimonial->designation || $testimonial->organization)
 <p class="mt-1 text-base text-white/80">
 {{ $testimonial->designation }}
 @if ($testimonial->designation && $testimonial->organization)
 ,
 @endif
 {{ $testimonial->organization }}
 </p>
 @endif
 </div>
 </div>
 </div>

 {{-- Quote Section --}}
 <div class="px-8 py-10 sm:px-12">
 <div class="text-center">
 <svg class="mx-auto h-8 w-8 text-fet/20" fill="currentColor" viewBox="0 0 24 24">
 <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
 </svg>
 <blockquote class="mt-4 text-lg leading-relaxed text-gray-700 italic">
 "{{ $testimonial->quote }}"
 </blockquote>
 </div>

 {{-- Meta Info --}}
 <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-3">
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Status</h3>
 <p class="mt-2">
 @if ($testimonial->status->value === 'published')
 <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700 ">
 <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
 Published
 </span>
 @else
 <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700 ">
 <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
 Draft
 </span>
 @endif
 </p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Featured</h3>
 <p class="mt-2">
 @if ($testimonial->featured)
 <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 ">
 <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
 Featured
 </span>
 @else
 <span class="text-sm text-gray-500 ">No</span>
 @endif
 </p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Sort Order</h3>
 <p class="mt-2 text-sm font-medium text-gray-900 ">{{ $testimonial->sort_order }}</p>
 </div>
 </div>
 </div>
 </div>
</div>
@endsection
