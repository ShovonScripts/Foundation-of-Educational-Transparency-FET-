@extends('layouts.public')

@section('title', 'Forgot Password')
@section('robots', 'noindex, nofollow')

@push('seo')
 <meta name="description" content="Request a password reset link for your {{ config('fet.name') }} account.">
@endpush

@section('content')
 {{-- ═══════════════════════════════════════════════════════════════
 AUTH HERO — Compact gradient.
 ═══════════════════════════════════════════════════════════════ --}}
 <div class="relative overflow-hidden bg-gradient-to-br from-fet/90 via-fet-dark/60 to-green-900/70">
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-[0.07]"></div>
 <div class="pointer-events-none absolute left-1/4 -top-32 h-96 w-96 rounded-full bg-fet-light/10 blur-[120px]"></div>
 <div class="pointer-events-none absolute -right-32 -bottom-32 h-64 w-64 rounded-full bg-fet-accent-light/8 blur-[100px]"></div>

 <div class="container-fet mx-auto px-4 md:px-6 lg:px-8 pt-24 md:pt-28 lg:pt-32 pb-10 md:pb-12 lg:pb-14">
 <div class="mx-auto max-w-3xl text-center">
 <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm text-white ring-4 ring-white/20 mb-5">
 <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
 </svg>
 </div>
 <h1 class="text-3xl md:text-4xl font-bold text-white">Forgot Password?</h1>
 <p class="mt-3 text-lg text-white/70 max-w-2xl mx-auto">
 No problem. Enter your email and we'll send you a reset link.
 </p>
 </div>
 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════════════
 FORGOT PASSWORD SECTION
 ═══════════════════════════════════════════════════════════════ --}}
 <x-sections.section background="surface" padding="sm">
 <x-sections.container narrow>
 <div class="mx-auto max-w-lg">
 <div class="rounded-3xl bg-white shadow-card ring-1 ring-black/5 p-8 md:p-10 transition-all duration-300">
 <x-auth-session-status class="mb-6" :status="session('status')" />

 <form method="POST" action="{{ route('password.email') }}" class="space-y-5"
 x-data="{ loading: false }"
 @submit.prevent="loading = true; $el.submit()">
 @csrf

 <div class="relative">
 <input
 id="email"
 type="email"
 name="email"
 value="{{ old('email') }}"
 required
 autofocus
 autocomplete="email"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-6 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/10 "
 >
 <label for="email" class="pointer-events-none absolute left-4 top-2 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-focus:text-fet">
 Email Address
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-fet/60 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
 </svg>
 </div>
 @error('email')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <x-ui.button type="submit" variant="gradient" size="lg" fullWidth ripple x-bind:disabled="loading">
 <span x-show="!loading" class="flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 Send Reset Link
 </span>
 <span x-show="loading" class="flex items-center gap-2" style="display: none;">
 <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
 </svg>
 Sending...
 </span>
 </x-ui.button>

 <p class="text-center text-sm text-text-muted pt-2">
 Remember your password?
 <a href="{{ route('login') }}" class="font-semibold text-fet transition-all duration-200 hover:text-fet-dark">
 Sign in
 </a>
 </p>
 </form>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

@endsection
