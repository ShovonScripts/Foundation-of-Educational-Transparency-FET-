@extends('admin.layouts.app')

@section('title', 'Contact Inbox')
@section('breadcrumb', 'Contact Inbox')

@section('content')
<div x-data="contactList()" x-init="init()">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Contact Inbox</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage messages submitted from the website contact form.</p>
 </div>
 </div>

 {{-- Flash Message --}}
 @if (session('success'))
 <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
 class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700 ">
 <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>{{ session('success') }}</span>
 <button @click="show = false" class="ml-auto">&times;</button>
 </div>
 @endif
 @if (session('error'))
 <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
 class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700 ">
 <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>{{ session('error') }}</span>
 <button @click="show = false" class="ml-auto">&times;</button>
 </div>
 @endif

 {{-- Search & Filters --}}
 <form method="GET" action="{{ route('admin.contacts.index') }}" x-ref="filterForm"
 class="mb-6 space-y-4 rounded-xl border border-gray-200 bg-white p-4 ">
 <div class="flex flex-wrap items-center gap-3">
 <div class="relative min-w-[200px] flex-1">
 <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, subject, or message..."
 @input.debounce.300ms="$refs.filterForm.submit()"
 class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>

 <select name="status" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Status</option>
 <option value="unread" @selected(request('status') === 'unread')>Unread</option>
 <option value="read" @selected(request('status') === 'read')>Read</option>
 <option value="replied" @selected(request('status') === 'replied')>Replied</option>
 <option value="archived" @selected(request('status') === 'archived')>Archived</option>
 </select>

 <input type="date" name="date_from" value="{{ request('date_from') }}"
 @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">

 <input type="date" name="date_to" value="{{ request('date_to') }}"
 @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">

 @if(request()->anyFilled(['search', 'status', 'date_from', 'date_to']))
 <a href="{{ route('admin.contacts.index') }}"
 class="rounded-lg px-3 py-2.5 text-sm text-gray-500 hover:text-gray-700 :text-gray-200">
 Clear
 </a>
 @endif
 </div>
 </form>

 {{-- Bulk Actions --}}
 <div x-show="selected.length > 0" x-transition
 class="mb-4 flex flex-wrap items-center gap-3 rounded-lg bg-fet/5 px-4 py-3 text-sm ">
 <span class="text-gray-700 " x-text="selected.length + ' selected'"></span>
 <span class="text-gray-300 ">|</span>
 <form method="POST" action="{{ route('admin.contacts.bulk-mark-read') }}" class="inline"
 @submit.prevent="submitBulkAction('{{ route('admin.contacts.bulk-mark-read') }}', 'POST')">
 @csrf
 <button type="submit" class="font-medium text-blue-600 hover:text-blue-700 ">Mark Read</button>
 </form>
 <form method="POST" action="{{ route('admin.contacts.bulk-mark-unread') }}" class="inline"
 @submit.prevent="submitBulkAction('{{ route('admin.contacts.bulk-mark-unread') }}', 'POST')">
 @csrf
 <button type="submit" class="font-medium text-gray-600 hover:text-gray-700 ">Mark Unread</button>
 </form>
 <form method="POST" action="{{ route('admin.contacts.bulk-mark-replied') }}" class="inline"
 @submit.prevent="submitBulkAction('{{ route('admin.contacts.bulk-mark-replied') }}', 'POST')">
 @csrf
 <button type="submit" class="font-medium text-emerald-600 hover:text-emerald-700 ">Mark Replied</button>
 </form>
 <form method="POST" action="{{ route('admin.contacts.bulk-archive') }}" class="inline"
 @submit.prevent="submitBulkAction('{{ route('admin.contacts.bulk-archive') }}', 'POST')">
 @csrf
 <button type="submit" class="font-medium text-amber-600 hover:text-amber-700 ">Archive</button>
 </form>
 <form method="POST" action="{{ route('admin.contacts.bulk-delete') }}" class="inline"
 @submit.prevent="submitBulkAction('{{ route('admin.contacts.bulk-delete') }}', 'POST')">
 @csrf
 <button type="submit" class="font-medium text-red-600 hover:text-red-700 ">Delete</button>
 </form>
 </div>

 {{-- Table --}}
 <div class="overflow-hidden rounded-xl border border-gray-200 bg-white ">
 <div class="overflow-x-auto">
 <table class="min-w-full divide-y divide-gray-200 ">
 <thead class="bg-gray-50 ">
 <tr>
 <th scope="col" class="w-10 px-4 py-3">
 <input type="checkbox" @click="toggleAll($event.target.checked)"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Name</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Email</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Phone</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Subject</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Status</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Date</th>
 <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 ">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-200 ">
 @forelse ($messages as $message)
 @php $isUnread = $message->status->value === 'unread'; @endphp
 <tr class="transition hover:bg-gray-50 :bg-gray-700/50 {{ $isUnread ? 'bg-blue-50/50 font-semibold' : '' }}">
 <td class="px-4 py-3">
 <input type="checkbox" value="{{ $message->id }}"
 x-model="selected"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </td>
 <td class="px-4 py-3">
 <a href="{{ route('admin.contacts.show', $message) }}" class="text-sm {{ $isUnread ? 'font-semibold text-gray-900 ' : 'font-medium text-gray-900 ' }} hover:text-fet">
 {{ $message->name }}
 </a>
 </td>
 <td class="px-4 py-3 text-sm text-gray-500 ">
 <a href="mailto:{{ $message->email }}" class="hover:text-fet">{{ $message->email }}</a>
 </td>
 <td class="px-4 py-3 text-sm text-gray-500 ">
 {{ $message->phone ?? '-' }}
 </td>
 <td class="px-4 py-3">
 <span class="text-sm {{ $isUnread ? 'font-semibold text-gray-900 ' : 'text-gray-500 ' }} max-w-[200px] truncate block">
 {{ $message->subject ?? '(No subject)' }}
 </span>
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 @switch($message->status->value)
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
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500 ">
 {{ $message->created_at->format('M j, Y') }}
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-right">
 <div class="flex items-center justify-end gap-1">
 <a href="{{ route('admin.contacts.show', $message) }}"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="View">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 </a>
 @if($isUnread)
 <form method="POST" action="{{ route('admin.contacts.mark-read', $message) }}" class="inline">
 @csrf
 <button type="submit" class="rounded-lg p-1.5 text-blue-600 transition hover:bg-blue-50 hover:text-blue-600 :bg-blue-900/20" title="Mark as Read">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19a9 9 0 019-9 9 9 0 019 9M3 19a9 9 0 019-9"/>
 </svg>
 </button>
 </form>
 @endif
 @if($message->status->value !== 'unread' && $message->status->value !== 'replied')
 <form method="POST" action="{{ route('admin.contacts.mark-unread', $message) }}" class="inline">
 @csrf
 <button type="submit" class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700" title="Mark as Unread">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19a9 9 0 019-9 9 9 0 019 9"/>
 </svg>
 </button>
 </form>
 @endif
 @if($message->status->value !== 'replied')
 <form method="POST" action="{{ route('admin.contacts.mark-replied', $message) }}" class="inline">
 @csrf
 <button type="submit" class="rounded-lg p-1.5 text-emerald-600 transition hover:bg-emerald-50 hover:text-emerald-600 :bg-emerald-900/20" title="Mark as Replied">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
 </svg>
 </button>
 </form>
 @endif
 <form method="POST" action="{{ route('admin.contacts.destroy', $message) }}"
 x-data @submit.prevent="if(confirm('Delete this message?')) $el.submit()" class="inline">
 @csrf @method('DELETE')
 <button type="submit" class="rounded-lg p-1.5 text-red-600 transition hover:bg-red-50 hover:text-red-600 :bg-red-900/20" title="Delete">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 </button>
 </form>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="8" class="px-4 py-12 text-center">
 <svg class="mx-auto h-12 w-12 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 <h3 class="mt-4 text-lg font-medium text-gray-900 ">No messages found</h3>
 <p class="mt-2 text-sm text-gray-500 ">
 @if(request()->anyFilled(['search', 'status', 'date_from', 'date_to']))
 Try adjusting your filters.
 @else
 No contact messages have been submitted yet.
 @endif
 </p>
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>

 {{-- Pagination --}}
 <div class="mt-6">
 {{ $messages->links() }}
 </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('contactList', () => ({
 selected: [],

 init() {},

 toggleAll(checked) {
 this.selected = checked
 ? @json($messages->pluck('id')->map(fn($id) => (string) $id))
 : [];
 },

 submitBulkAction(url, method) {
 if (this.selected.length === 0) return;
 const form = document.createElement('form');
 form.method = 'POST';
 form.action = url;
 const csrf = document.createElement('input');
 csrf.type = 'hidden';
 csrf.name = '_token';
 csrf.value = '{{ csrf_token() }}';
 form.appendChild(csrf);
 if (method !== 'POST') {
 const methodInput = document.createElement('input');
 methodInput.type = 'hidden';
 methodInput.name = '_method';
 methodInput.value = method;
 form.appendChild(methodInput);
 }
 this.selected.forEach(id => {
 const input = document.createElement('input');
 input.type = 'hidden';
 input.name = 'ids[]';
 input.value = id;
 form.appendChild(input);
 });
 document.body.appendChild(form);
 form.submit();
 },
 }));
});
</script>
@endpush
