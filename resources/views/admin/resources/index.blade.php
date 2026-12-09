@extends('admin.layouts.app')

@section('title', 'Resources')
@section('breadcrumb', 'Resources')

@section('content')
<div x-data="resourceList()" x-init="init()">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Resources</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage downloadable documents and educational materials.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.resources.create') }}"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 New Resource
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
 <form method="GET" action="{{ route('admin.resources.index') }}" x-ref="filterForm"
 class="mb-6 space-y-4 rounded-xl border border-gray-200 bg-white p-4 ">
 <div class="flex flex-wrap items-center gap-3">
 <div class="relative min-w-[200px] flex-1">
 <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search resources..."
 @input.debounce.300ms="$refs.filterForm.submit()"
 class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>

 <select name="status" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Status</option>
 <option value="draft" @selected(request('status') === 'draft')>Draft</option>
 <option value="published" @selected(request('status') === 'published')>Published</option>
 <option value="archived" @selected(request('status') === 'archived')>Archived</option>
 </select>

 <select name="category" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Categories</option>
 @foreach ($categories as $id => $name)
 <option value="{{ $id }}" @selected(request('category') == $id)>{{ $name }}</option>
 @endforeach
 </select>

 <select name="file_type" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Types</option>
 @foreach ($fileTypes as $ft)
 <option value="{{ $ft }}" @selected(request('file_type') === $ft)>{{ strtoupper($ft) }}</option>
 @endforeach
 </select>

 <select name="sort" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="updated_at" @selected(request('sort') === 'updated_at')>Updated</option>
 <option value="published_at" @selected(request('sort') === 'published_at')>Published</option>
 <option value="title" @selected(request('sort') === 'title')>Title</option>
 <option value="download_count" @selected(request('sort') === 'download_count')>Downloads</option>
 </select>

 <button type="button" @click="dir = dir === 'desc' ? 'asc' : 'desc'; $refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 p-2.5 text-gray-600 hover:bg-gray-100 :bg-gray-700"
 title="Toggle order">
 <svg x-show="dir === 'desc'" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
 </svg>
 <svg x-show="dir === 'asc'" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
 </svg>
 </button>

 <div class="flex items-center gap-4 ml-auto">
 <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 ">
 <input type="checkbox" name="featured" value="1" @checked(request()->boolean('featured')) @change="$refs.filterForm.submit()"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 Featured
 </label>
 <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 ">
 <input type="checkbox" name="trashed" value="1" @checked(request()->boolean('trashed')) @change="$refs.filterForm.submit()"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 Trashed
 </label>
 </div>

 <input type="hidden" name="dir" x-model="dir">
 </div>
 </form>

 {{-- Bulk Actions --}}
 <div x-show="selected.length > 0" x-transition
 class="mb-4 flex flex-wrap items-center gap-3 rounded-lg bg-fet/5 px-4 py-3 text-sm ">
 <span class="text-gray-700 " x-text="selected.length + ' selected'"></span>
 <span class="text-gray-300 ">|</span>
 <form method="POST" action="{{ route('admin.resources.bulk-publish') }}" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
 <button type="submit" class="font-medium text-fet hover:text-fet-dark">Publish</button>
 </form>
 <form method="POST" action="{{ route('admin.resources.bulk-archive') }}" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
 <button type="submit" class="font-medium text-yellow-600 hover:text-yellow-700 ">Archive</button>
 </form>
 <form method="POST" action="{{ route('admin.resources.bulk-feature') }}" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
 <button type="submit" class="font-medium text-blue-600 hover:text-blue-700 ">Feature</button>
 </form>
 <form method="POST" action="{{ route('admin.resources.bulk-unfeature') }}" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
 <button type="submit" class="font-medium text-gray-600 hover:text-gray-700 ">Unfeature</button>
 </form>
 @if (request()->boolean('trashed'))
 <form method="POST" action="{{ route('admin.resources.bulk-restore') }}" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
 <button type="submit" class="font-medium text-green-600 hover:text-green-700 ">Restore</button>
 </form>
 <form method="POST" action="{{ route('admin.resources.bulk-delete') }}"
 x-data @submit.prevent="if(confirm('Permanently delete selected resources?')) $el.submit()" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
 <button type="submit" class="font-medium text-red-600 hover:text-red-700 ">Delete Permanently</button>
 </form>
 @else
 <form method="POST" action="{{ route('admin.resources.bulk-delete') }}" class="inline">
 @csrf <input type="hidden" name="ids" :value="JSON.stringify(selected)">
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
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Thumbnail</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Title</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Category</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">File Type</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Downloads</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Status</th>
 <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 ">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-200 ">
 @forelse ($resources as $item)
 <tr class="transition hover:bg-gray-50 :bg-gray-700/50">
 <td class="px-4 py-3">
 <input type="checkbox" value="{{ $item->id }}"
 x-model="selected" :checked="selected.includes('{{ $item->id }}')"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </td>
 <td class="px-4 py-3">
 @if ($item->thumbnail)
 <img src="{{ Storage::url($item->thumbnail) }}" alt=""
 class="h-10 w-14 flex-shrink-0 rounded object-cover ring-1 ring-gray-200 ">
 @elseif ($item->file_path)
 <div class="flex h-10 w-14 flex-shrink-0 items-center justify-center rounded bg-gray-100 text-gray-400 ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
 </svg>
 </div>
 @else
 <div class="flex h-10 w-14 flex-shrink-0 items-center justify-center rounded bg-gray-100 text-gray-400 ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
 </svg>
 </div>
 @endif
 </td>
 <td class="px-4 py-3">
 <div class="flex items-center gap-2">
 <p class="truncate text-sm font-medium text-gray-900 ">{{ $item->title }}</p>
 @if ($item->featured)
 <span class="shrink-0 rounded bg-yellow-100 px-1.5 py-0.5 text-[10px] font-medium text-yellow-800 ">Featured</span>
 @endif
 </div>
 @if ($item->short_description)
 <p class="truncate text-xs text-gray-500 ">{{ $item->short_description }}</p>
 @endif
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 ">
 {{ $item->category?->name ?? '—' }}
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 @if ($item->file_type)
 <span class="rounded bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700 ">
 {{ strtoupper($item->file_type) }}
 </span>
 @else
 <span class="text-xs text-gray-400">—</span>
 @endif
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 ">
 {{ number_format($item->download_count) }}
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 @php
 $badge = match ($item->status->value) {
 'published' => 'success',
 'draft' => 'warning',
 'archived' => 'danger',
 default => 'default',
 };
 @endphp
 <x-admin-badge :variant="$badge">{{ $item->status->label() }}</x-admin-badge>
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-right">
 <div class="flex items-center justify-end gap-1">
 <a href="{{ route('admin.resources.preview', $item) }}" target="_blank"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="Preview">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 </a>
 <a href="{{ route('admin.resources.edit', $item) }}"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="Edit">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 </a>
 @if ($item->trashed())
 <form method="POST" action="{{ route('admin.resources.restore', $item->id) }}" class="inline">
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
 <form method="POST" action="{{ route('admin.resources.duplicate', $item) }}" class="inline">
 @csrf
 <button type="submit"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="Duplicate">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
 </svg>
 </button>
 </form>
 <form method="POST" action="{{ route('admin.resources.destroy', $item) }}"
 x-data @submit.prevent="if(confirm('Move this resource to trash?')) $el.submit()" class="inline">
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
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
 </svg>
 <h3 class="mt-4 text-lg font-medium text-gray-900 ">No resources found</h3>
 <p class="mt-2 text-sm text-gray-500 ">
 @if(request()->anyFilled(['search', 'status', 'category', 'file_type']))
 Try adjusting your filters.
 @else
 Get started by adding your first resource.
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
 {{ $resources->links() }}
 </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('resourceList', () => ({
 selected: [],
 dir: '{{ request('dir', 'desc') }}',

 init() {},

 toggleAll(checked) {
 this.selected = checked
 ? @json($resources->pluck('id')->map(fn($id) => (string) $id))
 : [];
 },
 }));
});
</script>
@endpush
