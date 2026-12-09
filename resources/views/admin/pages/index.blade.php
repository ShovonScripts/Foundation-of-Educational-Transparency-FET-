@extends('admin.layouts.app')

@section('title', 'Pages')
@section('breadcrumb', 'Pages')

@section('content')
 <div x-data="pageList()" x-init="init()">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Pages</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage website pages and content.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.pages.create') }}"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 New Page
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

 {{-- Search & Filter --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <form method="GET" action="{{ route('admin.pages.index') }}" class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
 <div class="relative flex-1">
 <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input
 type="text"
 name="search"
 value="{{ request('search') }}"
 placeholder="Search pages..."
 @input.debounce.300ms="submitSearch()"
 x-ref="searchInput"
 class="block w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500"
 >
 </div>

 <select name="status" @change="$event.target.form.submit()"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 sm:w-44">
 <option value="">All Status</option>
 <option value="draft" @selected(request('status') === 'draft')>Draft</option>
 <option value="published" @selected(request('status') === 'published')>Published</option>
 <option value="archived" @selected(request('status') === 'archived')>Archived</option>
 </select>

 <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 ">
 <input type="checkbox" name="trashed" value="1" @checked(request()->boolean('trashed')) @change="$event.target.form.submit()"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 Trashed
 </label>
 </form>

 <div class="text-sm text-gray-500 ">
 {{ $pages->total() }} {{ Str::plural('page', $pages->total()) }}
 </div>
 </div>

 {{-- Bulk Actions --}}
 <div x-show="selected.length > 0" x-transition
 class="mb-4 flex items-center gap-3 rounded-lg bg-fet/5 px-4 py-3 text-sm">
 <span class="text-gray-700 " x-text="selected.length + ' selected'"></span>
 <span class="text-gray-300 ">|</span>

 @if (request()->boolean('trashed'))
 <button type="button" @click="bulkAction('restore')"
 class="font-medium text-fet hover:text-fet-dark">Restore</button>
 <button type="button" @click="bulkAction('delete')"
 class="font-medium text-red-600 hover:text-red-800">Delete Permanently</button>
 @else
 <button type="button" @click="bulkAction('publish')"
 class="font-medium text-emerald-600 hover:text-emerald-800">Publish</button>
 <button type="button" @click="bulkAction('archive')"
 class="font-medium text-amber-600 hover:text-amber-800">Archive</button>
 <button type="button" @click="bulkAction('delete')"
 class="font-medium text-red-600 hover:text-red-800">Delete</button>
 @endif
 </div>

 {{-- Bulk Form --}}
 <form method="POST" action="" x-ref="bulkForm" class="hidden">
 @csrf
 <template x-for="(id, index) in selected" :key="id">
 <input type="hidden" :name="'ids[' + index + ']'" :value="id">
 </template>
 </form>

 {{-- Table --}}
 <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 @if ($pages->count())
 <div class="overflow-x-auto">
 <table class="min-w-full divide-y divide-gray-200 ">
 <thead class="bg-gray-50 ">
 <tr>
 <th scope="col" class="w-12 px-4 py-3 text-left">
 <input type="checkbox" @change="toggleAll($event)"
 :checked="selected.length === {{ $pages->count() }}"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Title</th>
 <th scope="col" class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Template</th>
 <th scope="col" class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Status</th>
 <th scope="col" class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 lg:table-cell">Updated</th>
 <th scope="col" class="w-24 px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 ">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-200 ">
 @foreach ($pages as $page)
 <tr class="transition-colors hover:bg-gray-50 :bg-gray-800/30"
 :class="{'bg-fet/5 ': selected.includes({{ $page->id }})}">
 <td class="px-4 py-3">
 <input type="checkbox" value="{{ $page->id }}"
 @change="toggle({{ $page->id }})"
 :checked="selected.includes({{ $page->id }})"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </td>
 <td class="px-4 py-3">
 <div class="flex items-center gap-3">
 @if ($page->og_image)
 <img src="{{ Storage::url($page->og_image) }}" alt=""
 class="h-10 w-10 flex-shrink-0 rounded-lg object-cover ring-1 ring-gray-200 ">
 @else
 <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-400 ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
 </svg>
 </div>
 @endif
 <div class="min-w-0">
 <a href="{{ route('admin.pages.edit', $page) }}" class="text-sm font-medium text-gray-900 hover:text-fet :text-fet">
 {{ $page->title }}
 </a>
 <p class="truncate text-xs text-gray-500 ">/{{ $page->slug }}</p>
 </div>
 </div>
 </td>
 <td class="hidden px-4 py-3 text-sm text-gray-500 md:table-cell">
 {{ ucfirst($page->template) }}
 </td>
 <td class="hidden px-4 py-3 sm:table-cell">
 @php $statusValue = $page->status instanceof \App\Enums\ContentStatus ? $page->status->value : $page->status; @endphp
 <x-admin-badge
 :variant="$statusValue === 'published' ? 'success' : ($statusValue === 'draft' ? 'warning' : 'default')"
 >
 {{ ucfirst($statusValue) }}
 </x-admin-badge>
 </td>
 <td class="hidden whitespace-nowrap px-4 py-3 text-sm text-gray-500 lg:table-cell">
 {{ $page->updated_at->format('M j, Y') }}
 </td>
 <td class="px-4 py-3 text-right">
 <div class="flex items-center justify-end gap-1">
 <a href="{{ route('admin.pages.edit', $page) }}"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 :bg-gray-800 :text-gray-300"
 title="Edit">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 </a>

 @if ($page->trashed())
 <form method="POST" action="{{ route('admin.pages.restore', $page) }}" class="inline">
 @csrf
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-emerald-50 hover:text-emerald-600 :bg-emerald-900/20"
 title="Restore">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 </button>
 </form>
 @else
 <a href="{{ route('admin.pages.preview', $page) }}" target="_blank"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 :bg-gray-800 :text-gray-300"
 title="Preview">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 </a>

 <form method="POST" action="{{ route('admin.pages.duplicate', $page) }}" class="inline">
 @csrf
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 :bg-gray-800 :text-gray-300"
 title="Duplicate">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
 </svg>
 </button>
 </form>
 @endif

 <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline"
 x-data @submit.prevent="if(confirm('{{ $page->trashed() ? 'Delete permanently?' : 'Move to trash?' }}')) $el.submit()">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600 :bg-red-900/20"
 title="{{ $page->trashed() ? 'Delete permanently' : 'Trash' }}">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 </button>
 </form>
 </div>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>

 <div class="border-t border-gray-200 px-4 py-3 ">
 {{ $pages->links() }}
 </div>
 @else
 <x-admin-empty-state
 title="No pages found"
 description="{{ request('search') ? 'Try a different search term.' : 'Get started by creating your first page.' }}"
 >
 @if (!request('search'))
 <a href="{{ route('admin.pages.create') }}"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 Create Page
 </a>
 @endif
 </x-admin-empty-state>
 @endif
 </div>
 </div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('pageList', () => ({
 selected: [],

 init() {},

 toggle(id) {
 const idx = this.selected.indexOf(id);
 if (idx === -1) {
 this.selected.push(id);
 } else {
 this.selected.splice(idx, 1);
 }
 },

 toggleAll(event) {
 const ids = {{ $pages->pluck('id')->toJson() }};
 this.selected = event.target.checked ? ids : [];
 },

 submitSearch() {
 this.$refs.searchInput.form.submit();
 },

 bulkAction(action) {
 if (this.selected.length === 0) return;

 const messages = {
 delete: 'Delete ' + this.selected.length + ' pages?',
 restore: 'Restore ' + this.selected.length + ' pages?',
 publish: 'Publish ' + this.selected.length + ' pages?',
 archive: 'Archive ' + this.selected.length + ' pages?',
 };

 if (!confirm(messages[action])) return;

 const form = this.$refs.bulkForm;
 form.action = '{{ url("admin/pages/bulk") }}/' + action;
 form.submit();
 }
 }));
});
</script>
@endpush
