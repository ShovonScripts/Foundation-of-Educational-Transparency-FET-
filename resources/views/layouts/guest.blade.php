<!DOCTYPE html>
<html
 lang="{{ str_replace('_', '-', app()->getLocale()) }}"
 class="scroll-smooth"
>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>{{ $title ?? config('fet.short_name') }} - {{ config('fet.short_name') }}</title>

 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @livewireStyles
 @stack('styles')
 <style>[x-cloak]{display:none!important}</style>
</head>
<body class="flex min-h-screen flex-col bg-surface-secondary/40 font-sans antialiased "
 :class="{ 'overflow-hidden': $store.navigation.mobileOpen }"
>
 <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[9999] focus:rounded-xl focus:bg-fet focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">Skip to content</a>

 <x-layout.progress-bar />

 {{-- Background glow --}}
 <div class="pointer-events-none fixed inset-0 overflow-hidden">
 <div class="absolute inset-0 bg-dot-pattern opacity-30 "></div>
 <div class="absolute -left-48 -top-48 h-[500px] w-[500px] rounded-full bg-fet/8 blur-[150px]"></div>
 <div class="absolute -bottom-48 -right-48 h-[400px] w-[400px] rounded-full bg-fet-accent/8 blur-[120px]"></div>
 </div>

 @include('partials.header')

 <main id="main" class="relative z-10 flex flex-1 items-center justify-center px-4 py-28 sm:px-6 lg:px-8">
 <div class="w-full max-w-md">
 <div class="rounded-2xl bg-white shadow-card ring-1 ring-black/5 transition-all duration-300 ">
 {{ $slot }}
 </div>
 <div class="mt-8 text-center">
 <p class="text-xs text-text-muted/50 ">
 &copy; {{ date('Y') }} {{ config('fet.short_name') }}. All rights reserved.
 </p>
 </div>
 </div>
 </main>

 @include('partials.footer')

 @livewireScripts
 @stack('scripts')
</body>
</html>
