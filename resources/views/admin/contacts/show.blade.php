@extends('admin.layouts.app')

@section('title', 'Message from ' . $contact->name)
@section('breadcrumb', 'Contact Inbox')

@section('content')
<div x-data="{}">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <a href="{{ route('admin.contacts.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 :text-gray-200">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Inbox
 </a>
 <h1 class="text-2xl font-bold text-gray-900 ">Message from {{ $contact->name }}</h1>
 <p class="mt-1 text-sm text-gray-500 ">Received {{ $contact->created_at->format('F j, Y \\a\\t g:i A') }}</p>
 </div>
 <div class="flex items-center gap-2">
 @if($contact->status->value === 'unread' || $contact->status->value === 'read')
 <form method="POST" action="{{ route('admin.contacts.mark-replied', $contact) }}" class="inline">
 @csrf
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
 </svg>
 Mark Replied
 </button>
 </form>
 @endif
 @if($contact->status->value !== 'unread' && $contact->status->value !== 'replied')
 <form method="POST" action="{{ route('admin.contacts.mark-unread', $contact) }}" class="inline">
 @csrf
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300/40 :bg-gray-700">
 Mark Unread
 </button>
 </form>
 @endif
 <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
 x-data @submit.prevent="if(confirm('Delete this message?')) $el.submit()" class="inline">
 @csrf @method('DELETE')
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 shadow-sm transition-all hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300/40 :bg-red-900/20">
 Delete
 </button>
 </form>
 </div>
 </div>

 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Message body --}}
 <div class="lg:col-span-2">
 <div class="rounded-xl border border-gray-200 bg-white ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <div class="flex items-center justify-between">
 <h2 class="text-lg font-semibold text-gray-900 ">{{ $contact->subject ?? '(No subject)' }}</h2>
 <span class="text-xs text-gray-400">{{ $contact->created_at->format('g:i A') }}</span>
 </div>
 </div>
 <div class="px-6 py-5">
 <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">
 {{ $contact->message }}
 </div>
 </div>
 </div>

 {{-- Reply section --}}
 <div class="mt-6 rounded-xl border border-gray-200 bg-white ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Reply</h2>
 </div>
 <div class="px-6 py-5">
 <p class="mb-4 text-sm text-gray-500 ">Reply to this message via your email client.</p>
 <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject ?? 'Contact Message' }}&body=Dear {{ $contact->name }},%0D%0A%0D%0A"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 Reply via Email
 </a>
 </div>
 </div>
 </div>

 {{-- Contact info sidebar --}}
 <div class="space-y-6">
 <div class="rounded-xl border border-gray-200 bg-white ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Contact Details</h2>
 </div>
 <div class="space-y-4 px-6 py-5">
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Name</label>
 <p class="mt-1 text-sm font-medium text-gray-900 ">{{ $contact->name }}</p>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Email</label>
 <p class="mt-1 text-sm text-gray-900 ">
 <a href="mailto:{{ $contact->email }}" class="text-fet hover:underline">{{ $contact->email }}</a>
 </p>
 </div>
 @if($contact->phone)
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Phone</label>
 <p class="mt-1 text-sm text-gray-900 ">
 <a href="tel:{{ $contact->phone }}" class="hover:text-fet">{{ $contact->phone }}</a>
 </p>
 </div>
 @endif
 </div>
 </div>

 <div class="rounded-xl border border-gray-200 bg-white ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Status History</h2>
 </div>
 <div class="space-y-4 px-6 py-5">
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Current Status</label>
 <div class="mt-1">
 @switch($contact->status->value)
 @case('unread')
 <x-admin-badge variant="warning">Unread</x-admin-badge>
 @break
 @case('read')
 <x-admin-badge variant="info">Read</x-admin-badge>
 @break
 @case('replied')
 <x-admin-badge variant="success">Replied</x-admin-badge>
 @break
 @case('archived')
 <x-admin-badge variant="default">Archived</x-admin-badge>
 @break
 @endswitch
 </div>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Submitted</label>
 <p class="mt-1 text-sm text-gray-900 ">{{ $contact->created_at->format('M j, Y \\a\\t g:i A') }}</p>
 </div>
 @if($contact->read_at)
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Read At</label>
 <p class="mt-1 text-sm text-gray-900 ">{{ $contact->read_at->format('M j, Y \\a\\t g:i A') }}</p>
 </div>
 @endif
 @if($contact->replied_at)
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Replied At</label>
 <p class="mt-1 text-sm text-gray-900 ">{{ $contact->replied_at->format('M j, Y \\a\\t g:i A') }}</p>
 </div>
 @endif
 </div>
 </div>
 </div>
 </div>
</div>
@endsection
