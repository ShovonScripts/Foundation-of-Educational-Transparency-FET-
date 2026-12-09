@extends('admin.layouts.app')

@section('title', $user->name . ' - User Profile')
@section('breadcrumb', 'Users / ' . $user->name)

@section('content')
<div class="mx-auto max-w-3xl">
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">User Profile</h1>
 <p class="mt-1 text-sm text-gray-500 ">View user account details.</p>
 </div>
 <a href="{{ route('admin.users.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Users
 </a>
 </div>

 {{-- Profile Card --}}
 <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 ">
 {{-- Header --}}
 <div class="bg-gradient-to-r from-fet to-fet-dark px-8 py-10 text-center">
 <div class="mx-auto flex flex-col items-center">
 <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-white/30 bg-white/10 text-4xl font-bold text-white shadow-xl">
 {{ strtoupper(substr($user->name, 0, 1)) }}
 </div>
 <h1 class="mt-4 text-2xl font-bold text-white">{{ $user->name }}</h1>
 <p class="text-sm text-white/70">{{ $user->email }}</p>
 @if ($user->id === auth()->id())
 <span class="mt-2 inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-xs font-medium text-white">
 Current User
 </span>
 @endif
 </div>
 </div>

 {{-- Details --}}
 <div class="px-8 py-8 sm:px-12">
 <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Name</h3>
 <p class="mt-2 text-sm font-medium text-gray-900 ">{{ $user->name }}</p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Email</h3>
 <p class="mt-2 text-sm font-medium text-gray-900 ">
 <a href="mailto:{{ $user->email }}" class="text-fet hover:text-fet-dark">{{ $user->email }}</a>
 </p>
 </div>
 @if ($user->role !== 'admin')
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Email Verified</h3>
 <p class="mt-2">
 @if ($user->email_verified_at)
 <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700 ">
 <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
 Verified {{ $user->email_verified_at->format('M j, Y') }}
 </span>
 @else
 <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700 ">
 <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
 Not Verified
 </span>
 @endif
 </p>
 </div>
 @endif
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Member Since</h3>
 <p class="mt-2 text-sm font-medium text-gray-900 ">{{ $user->created_at->format('F j, Y') }}</p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 sm:col-span-2">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Role</h3>
 <div class="mt-2">
 <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $user->role === 'admin' ? 'bg-fet/10 text-fet ' : 'bg-gray-100 text-gray-600 ' }}">
 {{ ucfirst($user->role) }}
 </span>
 </div>
 </div>
 </div>

 <div class="mt-6 flex justify-end gap-3">
 @if ($user->role !== 'admin' && !$user->email_verified_at)
 <form method="POST" action="{{ route('admin.users.verify', $user) }}">
 @csrf
 <button type="submit"
 class="inline-flex items-center gap-2 rounded-lg border border-emerald-300 bg-white px-5 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition-all hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-400/40 :bg-emerald-900/20">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 Verify Email
 </button>
 </form>
 @endif
 <a href="{{ route('admin.users.edit', $user) }}"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 Edit User
 </a>
 </div>
 </div>
 </div>
</div>
@endsection
