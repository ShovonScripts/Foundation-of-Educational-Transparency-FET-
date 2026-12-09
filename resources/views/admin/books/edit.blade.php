@extends('admin.layouts.app')

@section('title', 'Edit Book')
@section('breadcrumb', 'Books / Edit')

@section('content')
<div x-data="bookForm()" x-init="init()" class="mx-auto max-w-6xl">
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight text-gray-900 ">Edit Book</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update your book or publication.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.books.preview', $book) }}"
 class="btn-ghost btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 Preview
 </a>
 <a href="{{ route('admin.books.index') }}"
 class="btn-ghost btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Books
 </a>
 </div>
 </div>

 @if ($errors->any())
 <div class="mb-8 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <div class="mb-2 font-medium">Please fix the following errors:</div>
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" @submit="saving = true">
 @csrf
 @method('PUT')
 <div class="grid gap-8 lg:grid-cols-12">

 <div class="space-y-8 lg:col-span-7">
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-4 w-4 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 </div>
 <div>
 <h2 class="text-sm font-semibold text-gray-900 ">Basic Information</h2>
 <p class="text-xs text-gray-500 ">The essential details of your book.</p>
 </div>
 </div>
 </div>
 <div class="space-y-5 p-6">
 <div>
 <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Title</label>
 <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}"
 @input="generateSlug($event.target.value)"
 x-model="title"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Enter book title" required>
 <div class="mt-1 flex items-center justify-between">
 <p class="text-xs text-gray-400">Use a clear, descriptive title.</p>
 <p class="text-xs text-gray-400" x-text="title.length + '/255'"></p>
 </div>
 </div>

 <div>
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2 rounded-lg border border-gray-300 bg-gray-50 px-3 ">
 <span class="whitespace-nowrap text-sm text-gray-400">/books/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $book->slug) }}"
 x-model="slug" @input="slugManuallyEdited = true"
 class="block w-full border-0 bg-transparent px-0 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 "
 placeholder="book-slug" required>
 </div>
 <p class="mt-1 text-xs text-gray-400">Auto-generated from title. Edit to customise.</p>
 </div>

 <div>
 <label for="short_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Short Description</label>
 <textarea id="short_description" name="short_description" rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="A brief summary for listings and social shares...">{{ old('short_description', $book->short_description) }}</textarea>
 </div>
 </div>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-4 w-4 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
 </svg>
 </div>
 <div>
 <h2 class="text-sm font-semibold text-gray-900 ">Description</h2>
 <p class="text-xs text-gray-500 ">The full details of your book.</p>
 </div>
 </div>
 </div>
 <div class="p-6">
 <x-editor.editor name="description" :value="old('description', $book->description ?? '')" :showTitle="false" />
 </div>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-4 w-4 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
 </svg>
 </div>
 <div>
 <h2 class="text-sm font-semibold text-gray-900 ">Book Details</h2>
 <p class="text-xs text-gray-500 ">Bibliographic information.</p>
 </div>
 </div>
 </div>
 <div class="p-6">
 <div class="grid gap-5 sm:grid-cols-2">
 <div>
 <label for="author_name" class="mb-1.5 block text-sm font-medium text-gray-700 ">Author Name</label>
 <input type="text" id="author_name" name="author_name" value="{{ old('author_name', $book->author_name) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Author name">
 </div>
 <div>
 <label for="publisher" class="mb-1.5 block text-sm font-medium text-gray-700 ">Publisher</label>
 <input type="text" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Publisher name">
 </div>
 <div>
 <label for="isbn" class="mb-1.5 block text-sm font-medium text-gray-700 ">ISBN</label>
 <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="978-3-16-148410-0">
 </div>
 <div>
 <label for="publication_year" class="mb-1.5 block text-sm font-medium text-gray-700 ">Publication Year</label>
 <input type="number" id="publication_year" name="publication_year" value="{{ old('publication_year', $book->publication_year) }}" min="1000" max="{{ date('Y') + 5 }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="2024">
 </div>
 <div>
 <label for="page_count" class="mb-1.5 block text-sm font-medium text-gray-700 ">Page Count</label>
 <input type="number" id="page_count" name="page_count" value="{{ old('page_count', $book->page_count) }}" min="1"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="250">
 </div>
 </div>
 </div>
 </div>
 </div>

 <div class="space-y-6 lg:col-span-5">
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">Publishing</h3>
 </div>
 </div>
 <div class="space-y-4 p-5">
 <div>
 <label class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <div class="grid grid-cols-3 gap-2">
 @foreach ($statuses as $s)
 <label class="relative flex cursor-pointer items-center justify-center rounded-lg border px-3 py-2.5 text-sm font-medium transition-all"
 :class="selectedStatus === '{{ $s->value }}'
 ? 'border-fet bg-fet/10 text-fet ring-1 ring-fet/30'
 : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 :border-gray-600'">
 <input type="radio" name="status" value="{{ $s->value }}"
 x-model="selectedStatus" class="sr-only">
 <span>{{ $s->label() }}</span>
 </label>
 @endforeach
 </div>
 </div>

 <div class="flex items-center gap-3">
 <button type="button" @click="featured = !featured" :class="featured ? 'bg-fet border-fet' : 'bg-gray-200 '" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-fet/30" role="switch" :aria-checked="featured">
 <span :class="featured ? 'translate-x-4' : 'translate-x-0'" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out"></span>
 </button>
 <input type="hidden" name="featured" :value="featured ? '1' : '0'">
 <label class="text-sm text-gray-700 " @click="featured = !featured">Mark as featured</label>
 </div>

 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Publish Date</label>
 <input type="datetime-local" id="published_at" name="published_at"
 value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 </div>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">Category</h3>
 </div>
 </div>
 <div class="p-5">
 <select id="book_category_id" name="book_category_id"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">Select Category</option>
 @foreach ($categories as $cat)
 <option value="{{ $cat->id }}" @selected(old('book_category_id', $book->book_category_id) == $cat->id)>{{ $cat->name }}</option>
 @endforeach
 </select>
 </div>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">Links & Files</h3>
 </div>
 </div>
 <div class="space-y-4 p-5">
 <div>
 <label for="buy_link" class="mb-1.5 block text-sm font-medium text-gray-700 ">Buy Link</label>
 <input type="url" id="buy_link" name="buy_link" value="{{ old('buy_link', $book->buy_link) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://amazon.com/dp/...">
 <p class="mt-1 text-xs text-gray-400">External link where readers can purchase this book.</p>
 </div>
 <div>
 <label for="pdf_file" class="mb-1.5 block text-sm font-medium text-gray-700 ">PDF File</label>
 <input type="text" id="pdf_file" name="pdf_file" value="{{ old('pdf_file', $book->pdf_file) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="/storage/books/sample.pdf">
 <p class="mt-1 text-xs text-gray-400">File path for a downloadable sample or full PDF.</p>
 </div>
 </div>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">Cover Image</h3>
 </div>
 </div>
 <div class="p-5">
 <x-image-upload field-name="cover_image" label="Cover Image" :currentImage="$book->cover_image" />
 <p class="mt-1 text-xs text-gray-400">Shown on the book card and detail page.</p>
 </div>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm "
 x-data="{ open: {{ $book->meta_title || $book->meta_description ? 'true' : 'false' }} }">
 <button type="button" @click="open = !open"
 class="flex w-full items-center justify-between px-5 py-3.5 text-left transition-colors hover:bg-gray-50/50 :bg-gray-800/50">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
 </svg>
 </div>
 <span class="text-sm font-semibold text-gray-900 ">SEO</span>
 </div>
 <svg class="h-4 w-4 text-gray-400 transition-transform" :class="{'rotate-180': open}"
 fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>
 <div x-show="open" x-collapse class="border-t border-gray-100 px-5 pb-5 pt-4 space-y-4 ">
 <div>
 <label for="meta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Title</label>
 <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $book->meta_title) }}"
 x-model="metaTitle"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO title">
 <p class="mt-1 text-xs text-gray-400" x-text="(metaTitle || '').length + '/255'"></p>
 </div>
 <div>
 <label for="meta_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Description</label>
 <textarea id="meta_description" name="meta_description" rows="3"
 x-model="metaDescription"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO description">{{ old('meta_description', $book->meta_description) }}</textarea>
 <p class="mt-1 text-xs text-gray-400" x-text="(metaDescription || '').length + '/500'"></p>
 </div>
 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Keywords</label>
 <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $book->meta_keywords) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="keyword1, keyword2, keyword3">
 </div>
 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical URL</label>
 <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $book->canonical_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/canonical-url">
 </div>
 <div>
 <x-image-upload field-name="og_image" label="OG Image" remove-field="remove_og_image" :currentImage="$book->og_image" />
 <p class="mt-1 text-xs text-gray-400">For social sharing.</p>
 </div>
 <div x-show="metaTitle || metaDescription" class="rounded-lg border border-gray-200 bg-gray-50 p-4 ">
 <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Preview</p>
 <div class="overflow-hidden rounded-lg border border-gray-200 bg-white ">
 <div class="h-24 bg-gradient-to-br from-fet/20 to-fet/5"></div>
 <div class="p-3">
 <p class="truncate text-sm font-semibold text-gray-900 " x-text="metaTitle || 'Untitled'"></p>
 <p class="mt-1 line-clamp-2 text-xs text-gray-500" x-text="metaDescription || 'No description'"></p>
 <p class="mt-1 text-xs text-green-600">{{ url('/') }}/books/<span x-text="slug || 'book-slug'"></span></p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>

 <div class="sticky bottom-6 z-20 mt-8">
 <div class="flex items-center justify-end gap-4 rounded-2xl border border-gray-200 bg-white/90 px-6 py-4 shadow-lg backdrop-blur-xl ">
 <a href="{{ route('admin.books.index') }}" class="text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit" :disabled="saving"
 class="inline-flex items-center gap-2.5 rounded-xl bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <svg x-show="!saving" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 <span x-show="!saving">Update Book</span>
 <span x-show="saving">Updating...</span>
 </button>
 </div>
 </div>
 </form>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('bookForm', () => ({
 title: '{{ old('title', $book->title) }}',
 slug: '{{ old('slug', $book->slug) }}',
 metaTitle: '{{ old('meta_title', $book->meta_title ?? '') }}',
 metaDescription: '{{ old('meta_description', $book->meta_description ?? '') }}',
 selectedStatus: '{{ old('status', $book->status ?? 'draft') }}',
 featured: {{ old('featured', $book->featured ?? false) ? 'true' : 'false' }},
 saving: false,
 slugManuallyEdited: true,
 init() {
 this.$watch('title', (val) => {
 if (!this.slugManuallyEdited) this.slug = this.slugify(val);
 });
 },
 slugify(val) {
 return val.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '').substring(0, 255);
 },
 generateSlug(val) {
 if (!this.slugManuallyEdited) this.slug = this.slugify(val);
 },
 }));
});
</script>
@endpush
