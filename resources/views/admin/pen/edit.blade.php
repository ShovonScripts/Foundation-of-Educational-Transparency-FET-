@extends('admin.layouts.app')

@section('title', 'Edit Article')
@section('breadcrumb', 'PEN / Edit')

@section('content')
<div
 x-data="articleForm()"
 x-init="init()"
 class="mx-auto max-w-5xl"
>
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Article</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update your editorial or opinion piece.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.pen.preview', $penArticle) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 Preview
 </a>
 <a href="{{ route('admin.pen.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Articles
 </a>
 </div>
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

 <form method="POST" action="{{ route('admin.pen.update', $penArticle) }}" enctype="multipart/form-data" @submit="saving = true">
 @csrf
 @method('PUT')

 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Main Content --}}
 <div class="space-y-6 lg:col-span-2">
 {{-- Title --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Title</label>
 <input type="text" id="title" name="title" value="{{ old('title', $penArticle->title) }}"
 @input="generateSlug($event.target.value)"
 x-model="title"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Enter article title" required>
 <p class="mt-1 text-xs text-gray-400" x-text="title.length + '/255'"></p>
 </div>

 {{-- Slug --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2">
 <span class="text-sm text-gray-400">/pen/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $penArticle->slug) }}"
 x-model="slug"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="article-slug" required>
 </div>
 <p class="mt-1 text-xs text-gray-400">Auto-generated from title. Edit if needed.</p>
 </div>

 {{-- Excerpt --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="excerpt" class="mb-1.5 block text-sm font-medium text-gray-700 ">Summary</label>
 <textarea id="excerpt" name="excerpt" rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 ">{{ old('excerpt', $penArticle->excerpt) }}</textarea>
 </div>

 {{-- Content (FET Editor) --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 ">Full Content</label>
 <x-editor.editor name="content" :value="old('content', $article->content ?? '')" :showTitle="false" />
 </div>

 {{-- SEO --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 "
 x-data="{ open: {{ $penArticle->meta_title || $penArticle->meta_description ? 'true' : 'false' }} }">
 <button type="button" @click="open = !open"
 class="flex w-full items-center justify-between px-6 py-4 text-left">
 <span class="text-sm font-semibold text-gray-900 ">SEO Settings</span>
 <svg class="h-4 w-4 text-gray-400 transition-transform" :class="{'rotate-180': open}"
 fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>
 <div x-show="open" x-collapse class="border-t border-gray-200 px-6 pb-6 pt-4 space-y-4 ">
 <div>
 <label for="meta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Title</label>
 <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $penArticle->meta_title) }}"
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
 placeholder="SEO description">{{ old('meta_description', $penArticle->meta_description) }}</textarea>
 <p class="mt-1 text-xs text-gray-400" x-text="(metaDescription || '').length + '/500'"></p>
 </div>

 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Keywords</label>
 <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $penArticle->meta_keywords) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="keyword1, keyword2, keyword3">
 </div>

 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical URL</label>
 <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $penArticle->canonical_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/canonical-url">
 </div>

 {{-- OG Image --}}
 <div>
 <x-image-upload
 field-name="og_image"
 label="OG Image"
 :currentImage="$penArticle->og_image"
 remove-field="remove_og_image"
 />
 <p class="mt-1 text-xs text-gray-400">Open Graph image for social sharing.</p>
 </div>

 {{-- OpenGraph Preview --}}
 <div x-show="metaTitle || metaDescription" class="rounded-lg border border-gray-200 bg-gray-50 p-4 ">
 <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">OpenGraph Preview</p>
 <div class="overflow-hidden rounded-lg border border-gray-200 bg-white ">
 <div class="h-24 bg-gradient-to-br from-fet/20 to-fet/5"></div>
 <div class="p-3">
 <p class="truncate text-sm font-semibold text-gray-900 " x-text="metaTitle || 'Untitled'"></p>
 <p class="mt-1 line-clamp-2 text-xs text-gray-500" x-text="metaDescription || 'No description'"></p>
 <p class="mt-1 text-xs text-green-600">{{ url('/') }}/pen/<span x-text="slug || 'article-slug'"></span></p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>

 {{-- Sidebar --}}
 <div class="space-y-6">
 {{-- Publishing --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h3 class="mb-4 text-sm font-semibold text-gray-900 ">Publishing</h3>
 <div class="space-y-4">
 <div>
 <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <select id="status" name="status"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 @foreach ($statuses as $status)
 <option value="{{ $status->value }}" @selected(old('status', $penArticle->status->value) === $status->value)>
 {{ $status->label() }}
 </option>
 @endforeach
 </select>
 </div>

 <div class="flex items-center gap-3">
 <input type="checkbox" id="featured" name="featured" value="1" @checked(old('featured', $penArticle->featured))
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 <label for="featured" class="text-sm text-gray-700 ">Featured</label>
 </div>

 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at"
 value="{{ old('published_at', $penArticle->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 </div>
 </div>

 {{-- Category --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h3 class="mb-4 text-sm font-semibold text-gray-900 ">Category</h3>
 <select id="pen_category_id" name="pen_category_id"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">Select Category</option>
 @foreach ($categories as $cat)
 <option value="{{ $cat->id }}" @selected(old('pen_category_id', $penArticle->pen_category_id) == $cat->id)>{{ $cat->name }}</option>
 @endforeach
 </select>
 </div>

 {{-- Featured Image --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <x-image-upload
 field-name="featured_image"
 label="Featured Image"
 :currentImage="$penArticle->featured_image"
 remove-field="remove_featured_image"
 />
 <p class="mt-2 text-xs text-gray-400">Select a featured image from the Media Library.</p>
 </div>
 </div>
 </div>

 {{-- Footer --}}
 <div class="sticky bottom-6 z-20 mt-6">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <a href="{{ route('admin.pen.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit" :disabled="saving"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <svg x-show="!saving" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 <span x-show="!saving">Update Article</span>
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
 Alpine.data('articleForm', () => ({
 title: '{{ old('title', $penArticle->title) }}',
 slug: '{{ old('slug', $penArticle->slug) }}',
 metaTitle: '{{ old('meta_title', $penArticle->meta_title ?? '') }}',
 metaDescription: '{{ old('meta_description', $penArticle->meta_description ?? '') }}',
 saving: false,
 slugManuallyEdited: false,

 init() {
 this.$watch('title', (val) => {
 if (!this.slugManuallyEdited) {
 this.slug = this.slugify(val);
 }
 });
 },

 slugify(val) {
 return val.toLowerCase()
 .replace(/[^a-z0-9]+/g, '-')
 .replace(/(^-|-$)/g, '')
 .substring(0, 255);
 },

 generateSlug(val) {
 if (!this.slugManuallyEdited) {
 this.slug = this.slugify(val);
 }
 },
 }));
});
</script>
@endpush
