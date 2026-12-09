@extends('admin.layouts.app')

@section('title', 'Subscriber: ' . $newsletter->email)
@section('breadcrumb', 'Newsletter')

@section('content')
<div x-data="{}">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <a href="{{ route('admin.newsletter.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 :text-gray-200">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Subscribers
 </a>
 <h1 class="text-2xl font-bold text-gray-900 ">{{ $newsletter->email }}</h1>
 <p class="mt-1 text-sm text-gray-500 ">Subscriber details and status history.</p>
 </div>
 <div class="flex items-center gap-2">
 @if ($newsletter->status->value === 'unsubscribed')
 <form method="POST" action="{{ route('admin.newsletter.subscribe', $newsletter) }}" class="inline">
 @csrf
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 Subscribe
 </button>
 </form>
 @endif
 @if ($newsletter->status->value === 'subscribed')
 <form method="POST" action="{{ route('admin.newsletter.unsubscribe', $newsletter) }}" class="inline">
 @csrf
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-amber-300 bg-white px-4 py-2.5 text-sm font-semibold text-amber-700 shadow-sm transition-all hover:bg-amber-50 focus:outline-none focus:ring-2 focus:ring-amber-300/40 :bg-amber-900/20">
 Unsubscribe
 </button>
 </form>
 @endif
 <form method="POST" action="{{ route('admin.newsletter.destroy', $newsletter) }}"
 x-data @submit.prevent="if(confirm('Delete this subscriber?')) $el.submit()" class="inline">
 @csrf @method('DELETE')
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 shadow-sm transition-all hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300/40 :bg-red-900/20">
 Delete
 </button>
 </form>
 </div>
 </div>

 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Main details --}}
 <div class="lg:col-span-2">
 <div class="rounded-xl border border-gray-200 bg-white ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Subscriber Information</h2>
 </div>
 <div class="space-y-5 px-6 py-5">
 <div class="grid gap-5 sm:grid-cols-2">
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Email</label>
 <p class="mt-1 text-sm font-medium text-gray-900 ">
 <a href="mailto:{{ $newsletter->email }}" class="text-fet hover:underline">{{ $newsletter->email }}</a>
 </p>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Name</label>
 <p class="mt-1 text-sm text-gray-900 ">{{ $newsletter->name ?? '—' }}</p>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Current Status</label>
 <div class="mt-1">
 @if ($newsletter->status->value === 'subscribed')
 <x-admin-badge variant="success">Subscribed</x-admin-badge>
 @else
 <x-admin-badge variant="default">Unsubscribed</x-admin-badge>
 @endif
 </div>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">IP Address</label>
 <p class="mt-1 text-sm font-mono text-gray-900 ">{{ $newsletter->subscriber_ip ?? '—' }}</p>
 </div>
 </div>
 </div>
 </div>
 </div>

 {{-- Timelines sidebar --}}
 <div class="space-y-6">
 <div class="rounded-xl border border-gray-200 bg-white ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Timeline</h2>
 </div>
 <div class="space-y-4 px-6 py-5">
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Subscribed At</label>
 <p class="mt-1 text-sm text-gray-900 ">
 {{ $newsletter->subscribed_at ? $newsletter->subscribed_at->format('F j, Y \\a\\t g:i A') : '—' }}
 </p>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Unsubscribed At</label>
 <p class="mt-1 text-sm text-gray-900 ">
 {{ $newsletter->unsubscribed_at ? $newsletter->unsubscribed_at->format('F j, Y \\a\\t g:i A') : '—' }}
 </p>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Created At</label>
 <p class="mt-1 text-sm text-gray-900 ">{{ $newsletter->created_at->format('F j, Y \\a\\t g:i A') }}</p>
 </div>
 <div>
 <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Updated At</label>
 <p class="mt-1 text-sm text-gray-900 ">{{ $newsletter->updated_at->format('F j, Y \\a\\t g:i A') }}</p>
 </div>
 </div>
 </div>
 </div>
 </div>
</div>
@endsection
