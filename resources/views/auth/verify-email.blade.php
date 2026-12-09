@extends('layouts.public')

@section('title', 'Verify Email')
@section('robots', 'noindex, nofollow')

@push('seo')
 <meta name="description" content="Verify your email address to activate your {{ config('fet.name') }} account.">
@endpush

@section('content')
 {{-- ═══════════════════════════════════════════════════════════════
 AUTH HERO — Compact gradient, accent variant.
 ═══════════════════════════════════════════════════════════════ --}}
 <div class="relative overflow-hidden bg-gradient-to-br from-fet-accent/90 via-fet-accent-dark/60 to-orange-900/70">
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-[0.07]"></div>
 <div class="pointer-events-none absolute left-1/4 -top-32 h-96 w-96 rounded-full bg-fet-accent-light/10 blur-[120px]"></div>
 <div class="pointer-events-none absolute -right-32 -bottom-32 h-64 w-64 rounded-full bg-fet-ligh/8 blur-[100px]"></div>

 <div class="container-fet mx-auto px-4 md:px-6 lg:px-8 pt-24 md:pt-28 lg:pt-32 pb-10 md:pb-12 lg:pb-14">
 <div class="mx-auto max-w-3xl text-center">
 <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm text-white ring-4 ring-white/20 mb-5">
 <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 </div>
 <h1 class="text-3xl md:text-4xl font-bold text-white">Verify Your Email</h1>
 <p class="mt-3 text-lg text-white/70 max-w-2xl mx-auto">
 Thanks for signing up! Please verify your email address to get started.
 </p>
 </div>
 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════════════
 VERIFY EMAIL SECTION
 ═══════════════════════════════════════════════════════════════ --}}
 <x-sections.section background="surface" padding="sm">
 <x-sections.container narrow>
 <div class="mx-auto max-w-lg">
 <div class="rounded-3xl bg-white shadow-card ring-1 ring-black/5 p-8 md:p-10 transition-all duration-300 space-y-6">
 @if (session('status') == 'verification-link-sent')
 <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
 <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>A new verification link has been sent to your email address.</span>
 </div>
 @endif

 <div class="rounded-2xl bg-fet/5 border border-fet/10 px-5 py-4 text-sm text-text-secondary">
 <div class="flex items-start gap-3">
 <svg class="mt-0.5 h-4 w-4 flex-shrink-0 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>If you didn't receive the email, click the button below to request another.</span>
 </div>
 </div>

 <div class="flex items-center justify-between gap-4">
 <form method="POST" action="{{ route('verification.send') }}" class="flex-1"
 x-data="{ loading: false }"
 @submit.prevent="loading = true; $el.submit()">
 @csrf
 <x-ui.button type="submit" variant="gradient" fullWidth ripple size="lg" x-bind:disabled="loading">
 <span x-show="!loading" class="flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 Resend Verification
 </span>
 <span x-show="loading" class="flex items-center gap-2" style="display: none;">
 <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
 </svg>
 Sending...
 </span>
 </x-ui.button>
 </form>

 <form method="POST" action="{{ route('logout') }}">
 @csrf
 <x-ui.button type="submit" variant="ghost" size="lg" ripple>
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
 </svg>
 Log Out
 </x-ui.button>
 </form>
 </div>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

@endsection
