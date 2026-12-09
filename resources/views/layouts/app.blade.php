<!DOCTYPE html>
<html
 lang="{{ str_replace('_', '-', app()->getLocale()) }}"
 class="scroll-smooth"
>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>@yield('title', config('fet.name')) - {{ config('fet.short_name') }}</title>

 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @livewireStyles
 @stack('styles')
 <style>[x-cloak]{display:none!important}</style>
</head>
<body
 class="flex min-h-screen flex-col bg-gradient-to-br from-fet/5 via-white to-fet-accent/5 font-sans antialiased "
 :class="{ 'overflow-hidden': $store.navigation.mobileOpen }"
>
 <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[9999] focus:rounded-xl focus:bg-fet focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">Skip to content</a>

 <x-layout.progress-bar />

 {{-- Background decoration --}}
 <div class="pointer-events-none fixed inset-0 overflow-hidden">
 <div class="absolute inset-0 bg-dot-pattern opacity-40 "></div>
 <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-fet/10 blur-[120px] animate-float-slow"></div>
 <div class="absolute -bottom-32 -right-32 h-80 w-80 rounded-full bg-fet-accent/10 blur-[100px] animate-float-reverse" style="animation-delay: -2s"></div>
 <div class="absolute left-1/3 top-1/3 h-64 w-64 -translate-y-1/2 rounded-full bg-fet/5 blur-[80px] animate-float" style="animation-delay: -1s"></div>
 </div>

 @include('partials.header')

 <main id="main" class="relative z-10 flex-1">
 @isset($header)
 <div class="border-b border-gray-200/70 bg-white/80 backdrop-blur-xl ">
 <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
 {{ $header }}
 </div>
 </div>
 @endisset

 <div class="py-8">
 <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
 {{ $slot }}
 </div>
 </div>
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
 class="fixed bottom-8 right-8 z-50 flex h-12 w-12 items-center justify-center rounded-2xl bg-fet text-white shadow-elevated shadow-fet/20 transition-all duration-300 hover:bg-fet-dark hover:shadow-glow hover:-translate-y-1"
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
