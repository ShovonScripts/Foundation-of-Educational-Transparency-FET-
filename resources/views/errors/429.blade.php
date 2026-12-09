@extends('layouts.public')

@section('title', 'Too Many Requests')

@push('seo')
 <meta name="robots" content="noindex">
@endpush

@section('content')
 <x-sections.hero
 title="429"
 subtitle="You have made too many requests. Please wait a moment and try again."
 variant="utility"
 >
 <div class="flex flex-wrap justify-center gap-4">
 <a href="{{ route('home') }}"
 class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-semibold text-fet shadow-lg transition-all hover:bg-gray-100">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Home
 </a>
 <a href="{{ route('contact') }}"
 class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur-sm transition-all hover:bg-white/20">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 Contact Us
 </a>
 </div>
 </x-sections.hero>
@endsection
