<!DOCTYPE html>
<html
 lang="{{ str_replace('_', '-', app()->getLocale()) }}"
 class="scroll-smooth"
>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <meta name="robots" content="@yield('robots', config('fet.seo.robots_meta', 'index,follow'))">

 <title>@yield('title', config('fet.name')) - {{ config('fet.short_name') }}</title>

 <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @livewireStyles
 @stack('styles')

 <script nonce="{{ $cspNonce }}">window.storageUrl = '{{ Storage::disk('public')->url('') }}';</script>

 <link rel="alternate" type="application/rss+xml" title="{{ config('fet.name') }}" href="{{ route('rss') }}">

 @stack('seo')

 {{-- Default Organization Structured Data --}}
 <script type="application/ld+json" nonce="{{ $cspNonce }}">
 {
 "@@context": "https://schema.org",
 "@type": "NGO",
 "name": "{{ config('fet.name') }}",
 "alternateName": "{{ config('fet.short_name') }}",
 "description": "{{ config('fet.description') }}",
 "url": "{{ config('app.url') }}",
 "logo": "{{ config('fet.logo') ? \Illuminate\Support\Facades\Storage::url(config('fet.logo')) : '' }}",
 "sameAs": [
 @if(config('fet.social.facebook'))"{{ config('fet.social.facebook') }}",@endif
 @if(config('fet.social.linkedin'))"{{ config('fet.social.linkedin') }}",@endif
 @if(config('fet.social.youtube'))"{{ config('fet.social.youtube') }}",@endif
 @if(config('fet.social.instagram'))"{{ config('fet.social.instagram') }}"@endif
 ],
 "address": { "@type": "PostalAddress", "addressLocality": "Dhaka", "addressCountry": "BD" }
 }
 </script>
</head>
<body
 class="flex min-h-screen flex-col overflow-x-hidden bg-white font-sans antialiased"
 :class="{ 'overflow-hidden': $store.navigation.mobileOpen }"
>
 <x-layout.progress-bar />

 {{-- Toast Container --}}
 <div
 x-data
 class="fixed top-24 right-4 z-[9999] flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-3 pointer-events-none"
 aria-live="polite"
 >
 <template x-for="item in $store.toast.items" :key="item.id">
 <div
 x-show="item"
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 translate-x-8 scale-95"
 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
 x-transition:leave-end="opacity-0 translate-x-8 scale-95"
 class="pointer-events-auto flex items-center gap-3 rounded-2xl px-5 py-4 shadow-dropdown border text-sm font-medium backdrop-blur-xl"
 :class="{
 'bg-fet/10 text-fet-dark border-fet/20': item.type === 'success',
 'bg-red-50 text-red-800 border-red-200': item.type === 'error',
 'bg-fet-accent/10 text-fet-accent-dark border-fet-accent/20': item.type === 'warning',
 'bg-blue-50 text-blue-800 border-blue-200': item.type === 'info',
 }"
 x-text="item.message"
 @click="$store.toast.remove(item.id)"
 ></div>
 </template>
 </div>

 <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[9999] focus:rounded-xl focus:bg-fet focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">Skip to content</a>

 @include('partials.header')

 @include('partials.mobile-menu')

 <main id="main" class="flex-1">
 @yield('content')
 </main>

 @include('partials.footer')

 {{-- Back to Top --}}
 <button
 x-data="{ visible: false }"
 x-on:scroll.window="visible = window.scrollY > 500"
 x-show="visible"
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 translate-y-4"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 translate-y-4"
 @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
 class="fixed bottom-5 right-5 sm:bottom-8 sm:right-8 z-50 flex h-12 w-12 items-center justify-center rounded-2xl bg-fet text-white shadow-elevated shadow-fet/20 transition-all duration-300 hover:bg-fet-dark hover:shadow-glow hover:-translate-y-1"
 aria-label="Back to top"
 style="display: none;"
 >
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
 </svg>
 </button>

 @livewireScripts
 @stack('scripts')
</body>
</html>
