@extends('layouts.public')

@section('title', 'Create Account')
@section('robots', 'noindex, nofollow')

@push('seo')
 <meta name="description" content="Create an account to join the {{ config('fet.name') }} community and contribute to educational transparency in Bangladesh.">
@endpush

@section('content')
 <x-sections.hero
 variant="utility"
 :title="config('fet.register.hero_title') ?? 'Create an Account'"
 :subtitle="config('fet.register.hero_subtitle') ?? 'Join our community and start contributing to educational transparency in Bangladesh.'"
 :images="config('fet.register.hero_images')"
 />

 {{-- ═══════════════════════════════════════════════════════════════
 REGISTER SECTION — Two column: card + benefits
 ═══════════════════════════════════════════════════════════════ --}}
 <x-sections.section background="surface" padding="sm">
 <x-sections.container>
 <div class="grid gap-8 lg:grid-cols-5 lg:gap-12 items-start">

 {{-- LEFT: Register Card --}}
 <div class="lg:col-span-3">
 <div class="rounded-3xl bg-white shadow-card ring-1 ring-black/5 p-8 md:p-10 transition-all duration-300">
 <form method="POST" action="{{ route('register') }}" class="space-y-5"
 x-data="{ loading: false }"
 @submit.prevent="loading = true; $el.submit()">
 @csrf

 {{-- Full Name --}}
 <div class="relative" x-data="{ valid: null }">
 <input
 id="name"
 type="text"
 name="name"
 value="{{ old('name') }}"
 required
 autofocus
 autocomplete="name"
 placeholder=" "
 @blur="valid = $el.value.trim().length > 0"
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-6 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet-accent focus:outline-none focus:ring-2 focus:ring-fet-accent/10 "
 >
 <label for="name" class="pointer-events-none absolute left-4 top-2 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-focus:text-fet-accent">
 Full Name
 </label>
 <div class="absolute inset-y-0 right-0 flex items-center pr-4">
 <svg x-show="valid === null" class="h-4 w-4 text-text-muted/40 peer-focus:text-fet-accent-dark/70 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
 </svg>
 <svg x-show="valid === true" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <svg x-show="valid === false" class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 </div>
 @error('name')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 {{-- Email --}}
 <div class="relative" x-data="{ valid: null }">
 <input
 id="email"
 type="email"
 name="email"
 value="{{ old('email') }}"
 required
 autocomplete="email"
 placeholder=" "
 @blur="valid = $el.validity.valid && $el.value.trim().length > 0"
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-6 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet-accent focus:outline-none focus:ring-2 focus:ring-fet-accent/10 "
 >
 <label for="email" class="pointer-events-none absolute left-4 top-2 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-focus:text-fet-accent">
 Email Address
 </label>
 <div class="absolute inset-y-0 right-0 flex items-center pr-4">
 <svg x-show="valid === null" class="h-4 w-4 text-text-muted/40 peer-focus:text-fet-accent-dark/70 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
 </svg>
 <svg x-show="valid === true" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <svg x-show="valid === false" class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 </div>
 @error('email')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 {{-- Password + Confirm --}}
 <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
 <div class="relative" x-data="{ show: false, strength: 0, label: '' }">
 <input
 id="password"
 :type="show ? 'text' : 'password'"
 name="password"
 required
 autocomplete="new-password"
 placeholder=" "
 @input="
 let val = $el.value;
 let s = 0;
 if (val.length > 0) s += 1;
 if (val.length >= 6) s += 1;
 if (val.length >= 10) s += 1;
 if (/[A-Z]/.test(val)) s += 1;
 if (/[0-9]/.test(val)) s += 1;
 if (/[^A-Za-z0-9]/.test(val)) s += 1;
 strength = s;
 if (s <= 2) label = 'Weak';
 else if (s <= 4) label = 'Fair';
 else label = 'Strong';
 "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-6 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet-accent focus:outline-none focus:ring-2 focus:ring-fet-accent/10 "
 >
 <label for="password" class="pointer-events-none absolute left-4 top-2 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-focus:text-fet-accent">
 Password
 </label>
 <button type="button" @click="show = !show" aria-label="Show or hide password" class="absolute inset-y-0 right-0 flex items-center pr-4 text-text-muted/40 hover:text-text-muted transition-colors duration-200">
 <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 <svg x-show="show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
 </svg>
 </button>
 {{-- Strength bar --}}
 <div x-show="strength > 0" class="mt-2 space-y-1" style="display: none;">
 <div class="flex gap-1">
 <template x-for="i in 6" :key="i">
 <div class="h-1 flex-1 rounded-full transition-all duration-300" :class="i <= strength ? (
 strength <= 2 ? 'bg-red-400' :
 strength <= 4 ? 'bg-amber-400' :
 'bg-emerald-400'
 ) : 'bg-border-light'"></div>
 </template>
 </div>
 <p class="text-xs font-medium text-text-muted" x-text="label"></p>
 </div>
 @error('password')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <div class="relative" x-data="{ show: false, valid: null }">
 <input
 id="password_confirmation"
 :type="show ? 'text' : 'password'"
 name="password_confirmation"
 required
 autocomplete="new-password"
 placeholder=" "
 @blur="valid = $el.value.trim().length > 0"
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-6 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet-accent focus:outline-none focus:ring-2 focus:ring-fet-accent/10 "
 >
 <label for="password_confirmation" class="pointer-events-none absolute left-4 top-2 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-focus:text-fet-accent">
 Confirm Password
 </label>
 <button type="button" @click="show = !show" aria-label="Show or hide password" class="absolute inset-y-0 right-0 flex items-center pr-4 text-text-muted/40 hover:text-text-muted transition-colors duration-200">
 <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 <svg x-show="show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
 </svg>
 </button>
 </div>
 </div>

 {{-- Submit --}}
 <x-ui.button type="submit" variant="gradient-accent" size="lg" fullWidth ripple x-bind:disabled="loading">
 <span x-show="!loading" class="flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
 </svg>
 Create Account
 </span>
 <span x-show="loading" class="flex items-center gap-2" style="display: none;">
 <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
 </svg>
 Creating account...
 </span>
 </x-ui.button>

 {{-- Social Login (placeholder) --}}
 @if(config('fet.social_login.google_enabled', false) || config('fet.social_login.microsoft_enabled', false))
 <div class="relative my-6">
 <div class="absolute inset-0 flex items-center">
 <div class="w-full border-t border-border-light"></div>
 </div>
 <div class="relative flex justify-center text-xs uppercase">
 <span class="bg-white px-3 text-text-muted">Or continue with</span>
 </div>
 </div>

 <div class="grid gap-3">
 @if(config('fet.social_login.google_enabled', false))
 <a href="{{ route('auth.google') }}" class="flex items-center justify-center gap-3 rounded-xl border border-border-light bg-white px-4 py-3 text-sm font-medium text-text-primary shadow-sm transition-all duration-200 hover:bg-gray-50 hover:border-gray-300">
 <svg class="h-5 w-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
 Continue with Google
 </a>
 @endif
 @if(config('fet.social_login.microsoft_enabled', false))
 <a href="{{ route('auth.microsoft') }}" class="flex items-center justify-center gap-3 rounded-xl border border-border-light bg-white px-4 py-3 text-sm font-medium text-text-primary shadow-sm transition-all duration-200 hover:bg-gray-50 hover:border-gray-300">
 <svg class="h-5 w-5" viewBox="0 0 23 23"><rect width="11" height="11" fill="#f35325"/><rect x="12" width="11" height="11" fill="#81bc06"/><rect y="12" width="11" height="11" fill="#05a6f0"/><rect x="12" y="12" width="11" height="11" fill="#ffba08"/></svg>
 Continue with Microsoft
 </a>
 @endif
 </div>
 @endif

 {{-- Login link --}}
 <p class="text-center text-sm text-text-muted pt-2">
 Already have an account?
 <a href="{{ route('login') }}" class="font-semibold text-fet transition-all duration-200 hover:text-fet-dark">
 Sign in
 </a>
 </p>
 </form>
 </div>

 {{-- Trust Section --}}
 <div class="mt-8 rounded-2xl bg-white/70 backdrop-blur-sm border border-border-light/50 px-6 py-5">
 <p class="text-center text-sm font-medium text-text-primary mb-4">Trusted by teachers, students and guardians</p>
 <div class="grid grid-cols-3 gap-4 text-center">
 <div>
 <p class="text-lg font-bold text-fet">500+</p>
 <p class="text-xs text-text-muted">Teachers</p>
 </div>
 <div>
 <p class="text-lg font-bold text-fet-accent">2,000+</p>
 <p class="text-xs text-text-muted">Students</p>
 </div>
 <div>
 <p class="text-lg font-bold text-fet">1,000+</p>
 <p class="text-xs text-text-muted">Guardians</p>
 </div>
 </div>
 </div>
 </div>

 {{-- RIGHT: Benefits --}}
 <div class="lg:col-span-2 lg:sticky lg:top-28 space-y-5">
 <div class="rounded-2xl bg-white/80 backdrop-blur-sm border border-border-light/50 p-6">
 <h3 class="text-base font-semibold text-text-primary mb-4 flex items-center gap-2">
 <svg class="h-5 w-5 text-fet-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
 </svg>
 What You'll Get
 </h3>
 <ul class="space-y-3">
 <li class="flex items-start gap-3">
 <div class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fet-accent/10 text-fet-accent">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
 </div>
 <span class="text-sm text-text-secondary">Publish your thoughts and ideas</span>
 </li>
 <li class="flex items-start gap-3">
 <div class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fet-accent/10 text-fet-accent">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
 </div>
 <span class="text-sm text-text-secondary">Engage with the education community</span>
 </li>
 <li class="flex items-start gap-3">
 <div class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fet-accent/10 text-fet-accent">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
 </div>
 <span class="text-sm text-text-secondary">Receive personalized updates</span>
 </li>
 <li class="flex items-start gap-3">
 <div class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fet-accent/10 text-fet-accent">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
 </div>
 <span class="text-sm text-text-secondary">Connect with like-minded educators</span>
 </li>
 <li class="flex items-start gap-3">
 <div class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fet-accent/10 text-fet-accent">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
 </div>
 <span class="text-sm text-text-secondary">Stay informed about transparency initiatives</span>
 </li>
 </ul>
 </div>

 <div class="rounded-2xl bg-gradient-to-br from-fet-accent/5 to-fet/5 border border-fet-accent/10 p-6">
 <div class="flex items-start gap-3">
 <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-fet-accent/10 text-fet-accent">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 <div>
 <h4 class="text-sm font-semibold text-text-primary">Free & Open</h4>
 <p class="mt-1 text-xs text-text-muted">Registration is completely free. Join a growing community dedicated to educational transparency.</p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

@endsection
