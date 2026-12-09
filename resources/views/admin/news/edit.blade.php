@extends('admin.layouts.app')

@section('title', 'Edit News Article')
@section('breadcrumb', 'FET News / Edit')

@section('content')
<div
 x-data="newsForm()"
 x-init="init()"
 class="mx-auto max-w-6xl"
>
 {{-- Header --}}
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit News Article</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update newspaper or media coverage about FET.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.news.preview', $fetNews) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 Preview
 </a>
 <a href="{{ route('admin.news.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back
 </a>
 </div>
 </div>

 {{-- Validation Errors --}}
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

 <form method="POST" action="{{ route('admin.news.update', $fetNews) }}" enctype="multipart/form-data" @submit="saving = true">
 @csrf
 @method('PUT')

 <div class="grid gap-8 lg:grid-cols-12">

 {{-- Main Column --}}
 <div class="space-y-8 lg:col-span-7">

 {{-- Title --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="px-8 py-6">
 <label for="title" class="sr-only">Headline</label>
 <input type="text" id="title" name="title"
 x-model="title"
 @input="generateSlug($event.target.value)"
 class="block w-full border-0 border-b border-gray-200 bg-transparent pb-3 pt-0 text-2xl font-bold text-gray-900 placeholder:text-gray-300 focus:border-fet focus:ring-0 :text-gray-600"
 placeholder="News headline..."
 required>
 <div class="mt-2 flex items-center justify-between">
 <div class="flex items-center gap-2 text-sm text-gray-400">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
 <span>/news/<span x-text="slug || 'news-slug'" class="text-gray-600 "></span></span>
 </div>
 <span class="text-xs text-gray-400" x-text="title.length + '/255'"></span>
 </div>
 </div>
 </div>

 {{-- Article Type Toggle --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="px-8 py-6">
 <label class="mb-3 block text-sm font-medium text-gray-700 ">Article Type</label>
 <div class="flex gap-3">
 <label class="relative flex cursor-pointer items-center">
  <input type="radio" name="is_external" value="0"
  x-model.number="isExternal"
  class="peer sr-only">
  <span class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition-colors peer-checked:border-fet peer-checked:bg-fet peer-checked:text-white :bg-fet :text-white">
  Full Article
  </span>
  </label>
  <label class="relative flex cursor-pointer items-center">
  <input type="radio" name="is_external" value="1"
  x-model.number="isExternal"
  class="peer sr-only">
 <span class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition-colors peer-checked:border-fet peer-checked:bg-fet peer-checked:text-white :bg-fet :text-white">
 External Link
 </span>
 </label>
 </div>
 <p class="mt-2 text-xs text-gray-400" x-show="!isExternal">Write the full article content using the rich text editor below.</p>
 <p class="mt-2 text-xs text-gray-400" x-show="isExternal">Provide an external URL and image — the card will link directly to the source.</p>
 </div>
 </div>

 {{-- Content --}}
 <div x-show="!isExternal" x-transition>
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-3.5 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">Content</h3>
 </div>
 </div>
 <div class="p-6">
 <x-editor.editor name="content" :value="old('content', $fetNews->content ?? '')" :showTitle="false" :showStats="true" />
 </div>
 </div>

 {{-- Summary --}}
 <div class="mt-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="px-8 py-6">
 <label for="excerpt" class="mb-2 block text-sm font-medium text-gray-700 ">Summary</label>
 <textarea id="excerpt" name="excerpt" rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 ">{{ old('excerpt', $fetNews->excerpt) }}</textarea>
 </div>
 </div>
 </div>

 {{-- SEO --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm "
 x-data="{ open: {{ $fetNews->meta_title || $fetNews->meta_description ? 'true' : 'false' }} }">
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
 <div class="grid gap-5 sm:grid-cols-2">
 <div>
 <label for="meta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Title</label>
 <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $fetNews->meta_title) }}"
 x-model="metaTitle"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO title">
 <p class="mt-1 text-xs text-gray-400" x-text="(metaTitle || '').length + '/255'"></p>
 </div>
 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Keywords</label>
 <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $fetNews->meta_keywords) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="keyword1, keyword2, keyword3">
 </div>
 </div>
 <div>
 <label for="meta_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Description</label>
 <textarea id="meta_description" name="meta_description" rows="3"
 x-model="metaDescription"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO description">{{ old('meta_description', $fetNews->meta_description) }}</textarea>
 <p class="mt-1 text-xs text-gray-400" x-text="(metaDescription || '').length + '/500'"></p>
 </div>
 <div class="grid gap-5 sm:grid-cols-2">
 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical URL</label>
 <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $fetNews->canonical_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/canonical-url">
 </div>
 <div>
 <x-image-upload
 field-name="og_image"
 label="OG Image"
 :currentImage="$fetNews->og_image"
 remove-field="remove_og_image"
 />
 <p class="mt-1 text-xs text-gray-400">For social sharing.</p>
 </div>
 </div>
 <div x-show="metaTitle || metaDescription" class="rounded-lg border border-gray-200 bg-gray-50 p-4 ">
 <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Preview</p>
 <div class="overflow-hidden rounded-lg border border-gray-200 bg-white ">
 <div class="h-24 bg-gradient-to-br from-fet/20 to-fet/5"></div>
 <div class="p-3">
 <p class="truncate text-sm font-semibold text-gray-900 " x-text="metaTitle || 'Untitled'"></p>
 <p class="mt-1 line-clamp-2 text-xs text-gray-500" x-text="metaDescription || 'No description'"></p>
 <p class="mt-1 text-xs text-fet">{{ url('/') }}/news/<span x-text="slug || 'news-slug'"></span></p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>

 {{-- Sidebar --}}
 <div class="space-y-6 lg:col-span-5">

 {{-- Publish --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <h3 class="text-sm font-semibold text-gray-900 ">Publish</h3>
 </div>
 <div class="px-6 py-4 space-y-5">
 <div>
 <label class="mb-2 block text-sm font-medium text-gray-700 ">Status</label>
 <div class="flex gap-2">
 @foreach ($statuses as $status)
 <label class="relative flex cursor-pointer items-center">
 <input type="radio" name="status" value="{{ $status->value }}"
 x-model="selectedStatus"
 class="peer sr-only">
 <span class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors peer-checked:border-fet peer-checked:bg-fet peer-checked:text-white :bg-fet :text-white">
 {{ $status->label() }}
 </span>
 </label>
 @endforeach
 </div>
 </div>

 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at"
 value="{{ old('published_at', $fetNews->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>

 <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm transition-colors hover:bg-gray-100 :bg-gray-700/50">
 <input type="checkbox" name="featured" value="1" @checked(old('featured', $fetNews->featured))
 class="h-4 w-4 rounded border-gray-300 text-fet focus:ring-fet/30 ">
 <div>
 <span class="font-medium text-gray-700 ">Featured Article</span>
 <p class="text-xs text-gray-400">Show this article in featured sections.</p>
 </div>
 </label>
 </div>
 <div class="border-t border-gray-100 px-6 py-4 ">
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.news.index') }}"
 class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-center text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 Cancel
 </a>
 <button type="submit" :disabled="saving"
 class="flex-1 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <span x-show="!saving">Update Article</span>
 <span x-show="saving" class="flex items-center justify-center gap-2">
 <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 Updating...
 </span>
 </button>
 </div>
 </div>
 </div>

 {{-- Permalink --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="px-6 py-4">
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Permalink</label>
 <div class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus-within:border-fet focus-within:ring-2 focus-within:ring-fet/20 ">
 <span class="shrink-0 text-gray-400">/news/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $fetNews->slug) }}"
 x-model="slug"
 @input="slugManuallyEdited = true"
 class="min-w-0 flex-1 border-0 bg-transparent p-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 "
 placeholder="news-slug">
 </div>
 </div>
 </div>

 {{-- News Source --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">News Source</h3>
 </div>
 </div>
 <div class="px-6 py-4 space-y-4">
 <div>
 <label for="news_source" class="mb-1.5 block text-sm font-medium text-gray-700 ">Newspaper Name</label>
 <input type="text" id="news_source" name="news_source" value="{{ old('news_source', $fetNews->news_source) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="e.g. The Daily Star">
 </div>
 <div>
 <label for="source_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">External News URL</label>
 <input type="url" id="source_url" name="source_url" value="{{ old('source_url', $fetNews->source_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://www.thedailystar.net/...">
 <p class="mt-1 text-xs text-gray-400">Link to the original article.</p>
 </div>
 </div>
 </div>

 {{-- Featured Image --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-fet/10">
 <svg class="h-3.5 w-3.5 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">Featured Image</h3>
 </div>
 </div>
 <div class="px-6 py-4">
 <x-image-upload
 field-name="featured_image"
 label="Select Image"
 :currentImage="$fetNews->featured_image"
 remove-field="remove_featured_image"
 />
 <p class="mt-2 text-xs text-gray-400">Upload an image or paste an external image URL.</p>
 </div>
 </div>
 </div>
 </div>
 </form>
</div>
@endsection

@push('styles')
<style>
[x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('newsForm', () => ({
 title: '{{ old('title', $fetNews->title) }}',
 slug: '{{ old('slug', $fetNews->slug) }}',
 selectedStatus: '{{ old('status', $fetNews->status->value) }}',
 metaTitle: '{{ old('meta_title', $fetNews->meta_title ?? '') }}',
 metaDescription: '{{ old('meta_description', $fetNews->meta_description ?? '') }}',
 isExternal: {{ old('is_external', $fetNews->is_external) ? 1 : 0 }},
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
