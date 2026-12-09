@extends('layouts.public')

@section('title', config('fet.security.maintenance_page_title', 'Under Maintenance'))

@push('seo')
 <meta name="robots" content="noindex">
@endpush

@section('content')
 @php
 $message = config('fet.security.maintenance_message', 'We are currently performing scheduled maintenance. We will be back shortly.');
 $retryAfter = method_exists($exception ?? null, 'getRetryAfter') ? $exception->getRetryAfter() : null;
 $estimatedTime = $retryAfter ? now()->addSeconds((int) $retryAfter)->format('g:i A T') : null;
 $siteName = config('fet.short_name', config('app.name'));
 @endphp

 <section class="relative flex min-h-[70vh] items-center justify-center px-4">
 <div class="mx-auto max-w-2xl text-center">
 <div class="mb-8 flex justify-center">
 <svg class="h-20 w-20 text-fet/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 </div>

 <h1 class="mb-4 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
 {{ config('fet.security.maintenance_page_title', 'Under Maintenance') }}
 </h1>

 <p class="mx-auto mb-8 max-w-lg text-lg leading-relaxed text-gray-600 ">
 {{ $message }}
 </p>

 @if($estimatedTime)
 <div class="mb-8 inline-flex items-center gap-2 rounded-full bg-fet/10 px-5 py-2 text-sm font-medium text-fet-dark ">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 Estimated completion: {{ $estimatedTime }}
 </div>
 @endif

 <div class="flex flex-wrap justify-center gap-4">
 <a href="{{ route('home') }}"
 class="inline-flex items-center gap-2 rounded-xl bg-fet px-6 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 Refresh
 </a>
 <a href="mailto:{{ config('fet.contact.email', config('mail.from.address')) }}"
 class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 Notify Me
 </a>
 </div>

 <p class="mt-12 text-sm text-gray-400 ">
 &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
 </p>
 </div>
 </section>
@endsection
