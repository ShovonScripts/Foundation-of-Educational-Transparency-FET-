<div class="card-glass overflow-hidden">
 <div class="px-6 py-5 border-b border-border-light/40">
 <div class="flex items-center gap-4">
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-base font-semibold text-text-primary">Profile Information</h3>
 <p class="text-xs text-text-muted">Update your name and email address.</p>
 </div>
 </div>
 </div>

 <div class="p-6">
 <form id="send-verification" method="post" action="{{ route('verification.send') }}">
 @csrf
 </form>

 <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
 @csrf
 @method('patch')

 <div class="relative">
 <input
 id="name"
 name="name"
 type="text"
 value="{{ old('name', $user->name) }}"
 required
 autofocus
 autocomplete="name"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-5 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/10 "
 >
 <label for="name" class="pointer-events-none absolute left-4 top-0.5 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-focus:top-0.5 peer-focus:text-xs peer-focus:text-fet">
 Name
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-fet/50 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
 </svg>
 </div>
 @error('name')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <div class="relative">
 <input
 id="email"
 name="email"
 type="email"
 value="{{ old('email', $user->email) }}"
 required
 autocomplete="email"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-5 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/10 "
 >
 <label for="email" class="pointer-events-none absolute left-4 top-0.5 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-focus:top-0.5 peer-focus:text-xs peer-focus:text-fet">
 Email
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-fet/50 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
 </svg>
 </div>
 @error('email')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror

 @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
 <div class="mt-4">
 <div class="flex items-center gap-3 rounded-xl bg-amber-50/80 border border-amber-200/60 px-4 py-3 text-sm text-amber-700 backdrop-blur-sm">
 <svg class="h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 <span class="flex-1">Your email address is unverified.</span>
 <button form="send-verification" class="font-semibold text-amber-700 underline hover:text-amber-800 :text-amber-300 transition-colors shrink-0">
 Resend verification
 </button>
 </div>

 @if (session('status') === 'verification-link-sent')
 <p class="mt-2 flex items-center gap-1.5 text-sm font-medium text-emerald-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 A new verification link has been sent to your email address.
 </p>
 @endif
 </div>
 @endif
 </div>

 <div class="flex items-center gap-4 border-t border-border-light/40 pt-5">
 <x-ui.button type="submit" variant="gradient" ripple>
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save Changes
 </x-ui.button>

 @if (session('status') === 'profile-updated')
 <span
 x-data="{ show: true }"
 x-show="show"
 x-transition
 x-init="setTimeout(() => show = false, 2000)"
 class="flex items-center gap-1.5 text-sm text-emerald-600 "
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
 </svg>
 Saved.
 </span>
 @endif
 </div>
 </form>
 </div>
</div>
