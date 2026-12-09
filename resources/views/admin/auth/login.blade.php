@extends('admin.layouts.guest')

@section('title', 'Sign In')

@section('content')
 <div class="mb-6 text-center">
 <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-fet text-white shadow-sm shadow-fet/20">
 <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 <h1 class="mt-3 text-xl font-bold text-gray-900 ">Admin Sign In</h1>
 <p class="mt-1 text-sm text-gray-500 ">Enter your credentials to access the admin panel.</p>
 </div>

 <x-auth-session-status class="mb-4" :status="session('status')" />

 <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
 @csrf

 <div>
 <label for="email" class="block text-sm font-medium text-gray-700 ">Email</label>
 <input
 id="email"
 type="email"
 name="email"
 value="{{ old('email') }}"
 required
 autofocus
 autocomplete="email"
 placeholder="admin@fet.org.bd"
 class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 >
 @error('email')
 <p class="mt-1.5 text-xs text-red-600 ">{{ $message }}</p>
 @enderror
 </div>

 <div>
 <label for="password" class="block text-sm font-medium text-gray-700 ">Password</label>
 <input
 id="password"
 type="password"
 name="password"
 required
 autocomplete="current-password"
 placeholder="Enter your password"
 class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 >
 @error('password')
 <p class="mt-1.5 text-xs text-red-600 ">{{ $message }}</p>
 @enderror
 </div>

 <div class="flex items-center justify-between">
 <label class="flex cursor-pointer items-center gap-2">
 <input
 type="checkbox"
 name="remember"
 class="h-4 w-4 rounded border-gray-300 text-fet focus:ring-fet/20 "
 >
 <span class="text-sm text-gray-600 ">Remember me</span>
 </label>
 </div>

 <button
 type="submit"
 class="flex w-full items-center justify-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 active:scale-[0.98]"
 >
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
 </svg>
 Sign In
 </button>
 </form>
@endsection
