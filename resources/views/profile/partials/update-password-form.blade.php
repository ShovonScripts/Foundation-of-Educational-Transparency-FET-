<div class="card-glass overflow-hidden">
 <div class="px-6 py-5 border-b border-border-light/40">
 <div class="flex items-center gap-4">
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-base font-semibold text-text-primary">Update Password</h3>
 <p class="text-xs text-text-muted">Keep your account secure with a strong password.</p>
 </div>
 </div>
 </div>

 <div class="p-6">
 <form method="post" action="{{ route('password.update') }}" class="space-y-5">
 @csrf
 @method('put')

 <div class="relative">
 <input
 id="update_password_current_password"
 name="current_password"
 type="password"
 autocomplete="current-password"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-5 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/10 "
 >
 <label for="update_password_current_password" class="pointer-events-none absolute left-4 top-0.5 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-focus:top-0.5 peer-focus:text-xs peer-focus:text-fet">
 Current Password
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-fet/50 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 @error('current_password', 'updatePassword')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <div class="relative">
 <input
 id="update_password_password"
 name="password"
 type="password"
 autocomplete="new-password"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-5 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/10 "
 >
 <label for="update_password_password" class="pointer-events-none absolute left-4 top-0.5 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-focus:top-0.5 peer-focus:text-xs peer-focus:text-fet">
 New Password
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-fet/50 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 @error('password', 'updatePassword')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <div class="relative">
 <input
 id="update_password_password_confirmation"
 name="password_confirmation"
 type="password"
 autocomplete="new-password"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-5 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/10 "
 >
 <label for="update_password_password_confirmation" class="pointer-events-none absolute left-4 top-0.5 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-focus:top-0.5 peer-focus:text-xs peer-focus:text-fet">
 Confirm Password
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-fet/50 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 @error('password_confirmation', 'updatePassword')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <div class="flex items-center gap-4 border-t border-border-light/40 pt-5">
 <x-ui.button type="submit" variant="gradient" ripple>
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save Password
 </x-ui.button>

 @if (session('status') === 'password-updated')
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
