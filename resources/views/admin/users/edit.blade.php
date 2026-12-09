@extends('admin.layouts.app')

@section('title', 'Edit User')
@section('breadcrumb', 'Users / Edit User')

@section('content')
<div class="mx-auto max-w-3xl">
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit User</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update user account details.</p>
 </div>
 <a href="{{ route('admin.users.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Users
 </a>
 </div>

 {{-- Validation Errors --}}
 @if ($errors->any())
 <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <div class="mb-2 font-medium">Please fix the following errors:</div>
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.users.update', $user) }}">
 @csrf
 @method('PUT')

 <div class="space-y-6">
 {{-- Account Information --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Account Information</h2>
 <div class="space-y-4">
 <div>
 <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 ">Full Name</label>
 <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="e.g. John Doe" required>
 </div>

 <div>
 <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 ">Email Address</label>
 <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="user@example.com" required>
 </div>

 <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
 <div>
 <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 ">New Password</label>
 <input type="password" id="password" name="password"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Leave blank to keep current">
 </div>
 <div>
 <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 ">Confirm Password</label>
 <input type="password" id="password_confirmation" name="password_confirmation"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Repeat new password">
 </div>
 </div>
 </div>
 </div>

 {{-- Role --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h2 class="mb-4 text-lg font-semibold text-gray-900 ">User Type</h2>
 <p class="mb-4 text-sm text-gray-500 ">Change the account type.</p>
 <div class="space-y-3">
 <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 transition-colors hover:bg-gray-50 :bg-gray-800">
 <input type="radio" name="role" value="user" {{ old('role', $user->role) === 'user' ? 'checked' : '' }}
 class="h-4 w-4 border-gray-300 text-fet focus:ring-fet/30">
 <div>
 <span class="text-sm font-medium text-gray-900 ">User</span>
 <p class="text-xs text-gray-500 ">Regular user account with basic access.</p>
 </div>
 </label>
 <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 transition-colors hover:bg-gray-50 :bg-gray-800">
 <input type="radio" name="role" value="admin" {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}
 class="h-4 w-4 border-gray-300 text-fet focus:ring-fet/30">
 <div>
 <span class="text-sm font-medium text-gray-900 ">Admin</span>
 <p class="text-xs text-gray-500 ">Administrator with full system access.</p>
 </div>
 </label>
 </div>
 </div>
 </div>

 {{-- Sticky Save Bar --}}
 <div class="sticky bottom-0 mt-6 rounded-xl border border-gray-200 bg-white/90 px-6 py-4 shadow-lg backdrop-blur ">
 <div class="flex items-center justify-end gap-4">
 <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Update User
 </button>
 </div>
 </div>
 </form>
</div>
@endsection
