@extends('admin.layouts.app')

@section('title', 'Testimonials')
@section('breadcrumb', 'Testimonials')

@section('content')
<div x-data="testimonialList()" x-init="init()">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Testimonials</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage testimonials from community members and partners.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.testimonials.create') }}"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 Add Testimonial
 </a>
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

 {{-- Search & Filters --}}
 <form method="GET" action="{{ route('admin.testimonials.index') }}" x-ref="filterForm"
 class="mb-6 space-y-4 rounded-xl border border-gray-200 bg-white p-4 ">
 <div class="flex flex-wrap items-center gap-3">
 <div class="relative min-w-[200px] flex-1">
 <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, designation, organization or quote..."
 @input.debounce.300ms="$refs.filterForm.submit()"
 class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>

 <select name="status" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Status</option>
 <option value="published" @selected(request('status') === 'published')>Published</option>
 <option value="draft" @selected(request('status') === 'draft')>Draft</option>
 </select>

 <select name="featured" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Featured</option>
 <option value="1" @selected(request()->boolean('featured'))>Featured</option>
 </select>

 <div class="flex items-center gap-4 ml-auto">
 <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 ">
 <input type="checkbox" name="trashed" value="1" @checked(request()->boolean('trashed')) @change="$refs.filterForm.submit()"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 Trashed
 </label>
 </div>
 </div>
 </form>

 {{-- Bulk Actions --}}
 <div x-show="selected.length > 0" x-transition
 class="mb-4 flex flex-wrap items-center gap-3 rounded-lg bg-fet/5 px-4 py-3 text-sm ">
 <span class="text-gray-700 " x-text="selected.length + ' selected'"></span>
 <span class="text-gray-300 ">|</span>
 @if (request()->boolean('trashed'))
 <form method="POST" action="{{ route('admin.testimonials.bulk-restore') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-green-600 hover:text-green-700 ">Restore</button>
 </form>
 <form method="POST" action="{{ route('admin.testimonials.bulk-delete') }}" class="inline" @submit.prevent="confirmThenSubmit($event, 'Permanently delete selected testimonials?')">
 @csrf
 <button type="submit" class="font-medium text-red-600 hover:text-red-700 ">Delete Permanently</button>
 </form>
 @else
 <form method="POST" action="{{ route('admin.testimonials.bulk-publish') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-emerald-600 hover:text-emerald-700 ">Publish</button>
 </form>
 <form method="POST" action="{{ route('admin.testimonials.bulk-archive') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-amber-600 hover:text-amber-700 ">Set to Draft</button>
 </form>
 <form method="POST" action="{{ route('admin.testimonials.bulk-delete') }}" class="inline" @submit.prevent="confirmThenSubmit($event, 'Move selected testimonials to trash?')">
 @csrf
 <button type="submit" class="font-medium text-red-600 hover:text-red-700 ">Delete</button>
 </form>
 @endif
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
 <th scope="col" class="w-12 px-4 py-3"></th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Name</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Designation</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Status</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Featured</th>
 <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 ">Updated</th>
 <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 ">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-200 ">
 @forelse ($testimonials as $item)
 <tr class="transition hover:bg-gray-50 :bg-gray-700/50">
 <td class="px-4 py-3">
 <input type="checkbox" value="{{ $item->id }}"
 x-model="selected"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </td>
 <td class="px-4 py-3">
 @if ($item->photo)
 <img src="{{ str_starts_with($item->photo, 'http') ? $item->photo : Storage::url($item->photo) }}" alt="{{ $item->name }}"
 class="h-10 w-10 rounded-full object-cover">
 @else
 <div class="flex h-10 w-10 items-center justify-center rounded-full bg-fet/10 text-sm font-bold text-fet">
 {{ strtoupper(substr($item->name, 0, 1)) }}
 </div>
 @endif
 </td>
 <td class="px-4 py-3">
 <div class="text-sm font-medium text-gray-900 ">{{ $item->name }}</div>
 @if ($item->organization)
 <div class="text-xs text-gray-500 ">{{ $item->organization }}</div>
 @endif
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 ">
 {{ $item->designation ?? '-' }}
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 @if ($item->status->value === 'published')
 <x-admin-badge variant="success">Published</x-admin-badge>
 @else
 <x-admin-badge variant="warning">Draft</x-admin-badge>
 @endif
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 @if ($item->featured)
 <x-admin-badge variant="info">Featured</x-admin-badge>
 @else
 <span class="text-sm text-gray-400 ">—</span>
 @endif
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-gray-500 ">
 {{ $item->updated_at->format('M j, Y') }}
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-right">
 <div class="flex items-center justify-end gap-1">
 <a href="{{ route('admin.testimonials.preview', $item) }}"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="Preview">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 </a>
 <a href="{{ route('admin.testimonials.edit', $item) }}"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="Edit">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 </a>
 @if ($item->trashed())
 <form method="POST" action="{{ route('admin.testimonials.restore', $item->id) }}" class="inline">
 @csrf
 <button type="submit"
 class="rounded-lg p-1.5 text-green-600 transition hover:bg-green-50 hover:text-green-600 :bg-green-900/20"
 title="Restore">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 </button>
 </form>
 @else
 <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}"
 x-data @submit.prevent="if(confirm('Move this testimonial to trash?')) $el.submit()" class="inline">
 @csrf @method('DELETE')
 <button type="submit"
 class="rounded-lg p-1.5 text-red-600 transition hover:bg-red-50 hover:text-red-600 :bg-red-900/20"
 title="Delete">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 </button>
 </form>
 @endif
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="8" class="px-4 py-12 text-center">
 <svg class="mx-auto h-12 w-12 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
 </svg>
 <h3 class="mt-4 text-lg font-medium text-gray-900 ">No testimonials found</h3>
 <p class="mt-2 text-sm text-gray-500 ">
 @if(request()->anyFilled(['search', 'status']))
 Try adjusting your filters.
 @else
 Get started by adding your first testimonial.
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
 {{ $testimonials->links() }}
 </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('testimonialList', () => ({
 selected: [],

 init() {},

 toggleAll(checked) {
 this.selected = checked
 ? @json($testimonials->pluck('id')->map(fn($id) => (int) $id))
 : [];
 },

 submitBulkAction(event) {
 const form = event.target;
 form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
 this.selected.forEach(id => {
 const input = document.createElement('input');
 input.type = 'hidden';
 input.name = 'ids[]';
 input.value = id;
 form.appendChild(input);
 });
 form.submit();
 },

 confirmThenSubmit(event, message) {
 if (!confirm(message)) return;
 this.submitBulkAction(event);
 },
 }));
});
</script>
@endpush
