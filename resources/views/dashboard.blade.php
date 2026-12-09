@extends('layouts.public')

@section('title', 'Dashboard')

@section('solid-header')

@section('content')
 <div class="container-fet px-4 pt-36 pb-24 sm:px-6 lg:px-8">
 <div class="mx-auto max-w-4xl">
 <div class="mb-8">
 <h1 class="text-3xl font-bold text-text-primary">Welcome, {{ Auth::user()->name }}!</h1>
 <p class="mt-2 text-text-secondary">You're logged in as <strong>{{ Auth::user()->email }}</strong></p>
 </div>

 <div class="grid gap-6 sm:grid-cols-2">
 <a href="{{ route('profile.edit') }}" class="group rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 transition-all duration-300 hover:shadow-elevated hover:-translate-y-1 ">
 <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-fet/10 text-fet transition-colors group-hover:bg-fet group-hover:text-white">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
 </svg>
 </div>
 <h3 class="text-lg font-semibold text-text-primary">Profile</h3>
 <p class="mt-1 text-sm text-text-secondary">Manage your account settings and preferences</p>
 </a>

 @canany(['pages.view', 'programs.view', 'events.view'])
 <a href="{{ route('admin.dashboard') }}" class="group rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 transition-all duration-300 hover:shadow-elevated hover:-translate-y-1 ">
 <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-fet/10 text-fet transition-colors group-hover:bg-fet group-hover:text-white">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
 </svg>
 </div>
 <h3 class="text-lg font-semibold text-text-primary">Admin Panel</h3>
 <p class="mt-1 text-sm text-text-secondary">Manage content, users, and site settings</p>
 </a>
 @endcanany

 <a href="{{ route('home') }}" class="group rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 transition-all duration-300 hover:shadow-elevated hover:-translate-y-1 ">
 <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-fet/10 text-fet transition-colors group-hover:bg-fet group-hover:text-white">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
 </svg>
 </div>
 <h3 class="text-lg font-semibold text-text-primary">Home</h3>
 <p class="mt-1 text-sm text-text-secondary">Browse the public site</p>
 </a>

 <form method="POST" action="{{ route('logout') }}" class="group rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 transition-all duration-300 hover:shadow-elevated hover:-translate-y-1 ">
 @csrf
 <button type="submit" class="w-full text-left">
 <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors group-hover:bg-red-600 group-hover:text-white">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
 </svg>
 </div>
 <h3 class="text-lg font-semibold text-text-primary">Log Out</h3>
 <p class="mt-1 text-sm text-text-secondary">Sign out of your account</p>
 </button>
 </form>
 </div>
 </div>
 </div>
@endsection
