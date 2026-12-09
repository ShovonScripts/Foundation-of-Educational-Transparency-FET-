@extends('admin.layouts.app')

@section('title', 'Books')
@section('breadcrumb', 'Books')

@section('content')
<div x-data="bookList()" x-init="init()" class="mx-auto max-w-7xl">
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight text-gray-900 ">Books</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage your books and publications.</p>
 </div>
 <a href="{{ route('admin.books.create') }}"
 class="btn inline-flex items-center gap-2.5 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 Create Book
 </a>
 </div>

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

 <form method="GET" action="{{ route('admin.books.index') }}" x-ref="filterForm"
 class="mb-6 space-y-4 rounded-2xl border border-gray-200 bg-white p-4 ">
 <div class="flex flex-wrap items-center gap-3">
 <div class="relative min-w-[200px] flex-1">
 <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search books..."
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

 <select name="book_category_id" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Categories</option>
 @foreach ($categories as $cat)
 <option value="{{ $cat->id }}" @selected(request('book_category_id') == $cat->id)>{{ $cat->name }}</option>
 @endforeach
 </select>

 <select name="sort" @change="$refs.filterForm.submit()"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="updated_at" @selected(request('sort') === 'updated_at')>Updated</option>
 <option value="published_at" @selected(request('sort') === 'published_at')>Published</option>
 <option value="title" @selected(request('sort') === 'title')>Title</option>
 <option value="view_count" @selected(request('sort') === 'view_count')>Views</option>
 <option value="publication_year" @selected(request('sort') === 'publication_year')>Year</option>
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

 <div x-show="selected.length > 0" x-transition
 class="mb-4 flex flex-wrap items-center gap-3 rounded-xl bg-fet/5 px-4 py-3 text-sm ">
 <span class="text-gray-700 " x-text="selected.length + ' selected'"></span>
 <span class="text-gray-300 ">|</span>
 <form method="POST" action="{{ route('admin.books.bulk-publish') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-fet hover:text-fet-dark">Publish</button>
 </form>
 <form method="POST" action="{{ route('admin.books.bulk-archive') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-yellow-600 hover:text-yellow-700 ">Archive</button>
 </form>
 <form method="POST" action="{{ route('admin.books.bulk-feature') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-blue-600 hover:text-blue-700 ">Feature</button>
 </form>
 <form method="POST" action="{{ route('admin.books.bulk-unfeature') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-gray-600 hover:text-gray-700 ">Unfeature</button>
 </form>
 @if (request()->boolean('trashed'))
 <form method="POST" action="{{ route('admin.books.bulk-restore') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-green-600 hover:text-green-700 ">Restore</button>
 </form>
 <form method="POST" action="{{ route('admin.books.bulk-delete') }}" class="inline" @submit.prevent="confirmThenSubmit($event, 'Permanently delete selected books?')">
 @csrf
 <button type="submit" class="font-medium text-red-600 hover:text-red-700 ">Delete Permanently</button>
 </form>
 @else
 <form method="POST" action="{{ route('admin.books.bulk-delete') }}" class="inline" @submit.prevent="submitBulkAction($event)">
 @csrf
 <button type="submit" class="font-medium text-red-600 hover:text-red-700 ">Delete</button>
 </form>
 @endif
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white ">
 <div class="overflow-x-auto">
 <table class="min-w-full divide-y divide-gray-200 ">
 <thead>
 <tr class="bg-gray-50/80 ">
 <th scope="col" class="w-10 px-4 py-3.5">
 <input type="checkbox" @click="toggleAll($event.target.checked)"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </th>
 <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Book</th>
 <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Category</th>
 <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Author</th>
 <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Status</th>
 <th scope="col" class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 ">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100 ">
 @forelse ($books as $item)
 <tr class="group transition-colors hover:bg-gray-50/50 :bg-gray-800/30">
 <td class="px-4 py-3">
 <input type="checkbox" value="{{ $item->id }}"
 x-model="selected" :checked="selected.includes('{{ $item->id }}')"
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 </td>
 <td class="px-4 py-3">
 <div class="flex items-center gap-3">
 @if ($item->cover_image)
 <img src="{{ str_starts_with($item->cover_image, 'http') ? $item->cover_image : Storage::url($item->cover_image) }}" alt=""
 class="h-14 w-10 flex-shrink-0 rounded object-cover ring-1 ring-gray-200 ">
 @else
 <div class="flex h-14 w-10 flex-shrink-0 items-center justify-center rounded bg-gray-100 text-gray-400 ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
 </svg>
 </div>
 @endif
 <div>
 <a href="{{ route('admin.books.preview', $item) }}" class="font-medium text-gray-900 transition-colors hover:text-fet :text-fet">
 {{ $item->title }}
 </a>
 @if ($item->publisher || $item->publication_year)
 <p class="mt-0.5 text-xs text-gray-500">
 {{ $item->publisher ?? '' }}@if($item->publisher && $item->publication_year) &middot; @endif{{ $item->publication_year ?? '' }}
 </p>
 @endif
 </div>
 </div>
 </td>
 <td class="px-4 py-3">
 @if ($item->category)
 <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ">
 {{ $item->category->name }}
 </span>
 @else
 <span class="text-xs text-gray-400">—</span>
 @endif
 </td>
 <td class="px-4 py-3 text-sm text-gray-600 ">
 {{ $item->author_name ?: '—' }}
 </td>
 <td class="px-4 py-3">
 <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium
 @switch($item->status->value)
 @case('published') bg-green-50 text-green-700 @break
 @case('draft') bg-gray-100 text-gray-600 @break
 @case('archived') bg-red-50 text-red-600 @break
 @default bg-gray-100 text-gray-600 @endswitch">
 <span class="h-1.5 w-1.5 rounded-full
 @switch($item->status->value)
 @case('published') bg-green-500 @break
 @case('draft') bg-gray-400 @break
 @case('archived') bg-red-500 @break
 @default bg-gray-400 @endswitch">
 </span>
 {{ $item->status->label() }}
 </span>
 @if ($item->featured)
 <span class="ml-1.5 inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ">
 Featured
 </span>
 @endif
 </td>
 <td class="px-4 py-3 text-right">
 <div class="flex items-center justify-end gap-1">
 <a href="{{ route('admin.books.preview', $item) }}"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 :bg-gray-800 :text-gray-300"
 title="Preview">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 </a>
 <a href="{{ route('admin.books.edit', $item) }}"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 :bg-gray-800 :text-gray-300"
 title="Edit">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 </a>
 @if ($item->trashed())
 <form method="POST" action="{{ route('admin.books.restore', $item->id) }}" class="inline">
 @csrf
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-green-50 hover:text-green-600 :bg-green-900/20 :text-green-600"
 title="Restore">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 </button>
 </form>
 @else
 <form method="POST" action="{{ route('admin.books.duplicate', $item) }}" class="inline">
 @csrf
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 :bg-gray-800 :text-gray-300"
 title="Duplicate">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
 </svg>
 </button>
 </form>
 <form method="POST" action="{{ route('admin.books.destroy', $item) }}"
 x-data @submit.prevent="if(confirm('Move this book to trash?')) $el.submit()" class="inline">
 @csrf @method('DELETE')
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600 :bg-red-900/20 :text-red-600"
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
 <td colspan="6" class="px-6 py-16 text-center">
 <div class="mx-auto flex max-w-sm flex-col items-center">
 <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 ">
 <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">No books found</h3>
 <p class="mt-1 text-sm text-gray-500 ">
 @if(request()->anyFilled(['search', 'status', 'book_category_id']))
 Try adjusting your filters.
 @else
 Get started by creating your first book.
 @endif
 </p>
 @unless(request()->anyFilled(['search', 'status', 'book_category_id']))
 <a href="{{ route('admin.books.create') }}"
 class="btn mt-4 inline-flex items-center gap-2 rounded-xl bg-fet px-4 py-2 text-sm font-semibold text-white hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 Create Book
 </a>
 @endunless
 </div>
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 @if ($books->hasPages())
 <div class="border-t border-gray-100 px-6 py-4 ">
 {{ $books->links() }}
 </div>
 @endif
 </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('bookList', () => ({
 selected: [],
 dir: '{{ request('dir', 'desc') }}',
 init() {},
 toggleAll(checked) {
 this.selected = checked
 ? @json($books->pluck('id')->map(fn($id) => (string) $id))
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
