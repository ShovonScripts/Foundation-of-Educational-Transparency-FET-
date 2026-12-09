@extends('admin.layouts.app')

@section('title', 'Edit Blog Post')
@section('breadcrumb', 'Blog / Edit')

@section('content')
<div
 x-data="blogForm()"
 x-init="init()"
 class="mx-auto max-w-7xl"
>
 {{-- Header --}}
 <div class="mb-8 flex items-center justify-between">
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Blog Post</h1>
 <a href="{{ route('admin.blog.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back
 </a>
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

 <form method="POST" action="{{ route('admin.blog.update', $blog) }}" enctype="multipart/form-data" novalidate @submit="beforeSubmit">
 @csrf
 @method('PUT')

 <div class="grid gap-8 xl:grid-cols-3">
 {{-- Main Column --}}
 <div class="space-y-8 xl:col-span-2">
 {{-- Title --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="px-8 py-6">
 <label for="title" class="sr-only">Post Title</label>
 <input type="text" id="title" name="title"
 x-model="title"
 @input="generateSlug($event.target.value)"
 class="block w-full border-0 border-b border-gray-200 bg-transparent px-0 pb-3 pt-0 text-2xl font-bold text-gray-900 placeholder:text-gray-300 focus:border-fet focus:ring-0 :text-gray-600"
 placeholder="Post title..."
 required>
 <div class="mt-2 flex items-center justify-between">
 <div class="flex items-center gap-2 text-sm text-gray-400">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
 <span>/blog/<span x-text="slug || 'slug'" class="text-gray-600 "></span></span>
 </div>
 <span class="text-xs text-gray-400" x-text="title.length + '/255'"></span>
 </div>
 </div>
 </section>

 {{-- Content Editor --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-3 ">
 <span class="text-sm font-semibold text-gray-700 ">Content</span>
 </div>
 <x-editor.editor
 name="content"
 :value="old('content', $post->content ?? '')"
 :showTitle="false"
 :showStats="true" />
 </section>

 {{-- Excerpt --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="px-8 py-6">
 <label for="excerpt" class="mb-2 block text-sm font-medium text-gray-700 ">Excerpt</label>
 <textarea id="excerpt" name="excerpt" rows="3" x-model="excerpt"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Brief summary for listings and social shares..."></textarea>
 </div>
 </section>

 {{-- SEO --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 "
 x-data="{ seoOpen: false }">
 <button type="button" @click="seoOpen = !seoOpen"
 class="flex w-full items-center justify-between px-8 py-4 text-left">
 <span class="flex items-center gap-2 text-sm font-medium text-gray-700 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
 Search Engine Optimization
 </span>
 <svg class="h-4 w-4 text-gray-400 transition-transform" :class="{'rotate-180': seoOpen}"
 fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>
 <div x-show="seoOpen" x-collapse>
 <div class="border-t border-gray-200 px-8 pb-6 pt-4 space-y-5 ">
 <div class="grid gap-5 sm:grid-cols-2">
 <div>
 <label for="meta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Title</label>
 <input type="text" id="meta_title" name="meta_title"
 x-model="metaTitle"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO title">
 <p class="mt-1 text-xs text-gray-400" x-text="(metaTitle || '').length + '/255'"></p>
 </div>
 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Keywords</label>
 <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="keyword1, keyword2, keyword3">
 </div>
 </div>
 <div>
 <label for="meta_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Description</label>
 <textarea id="meta_description" name="meta_description" rows="3"
 x-model="metaDescription"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO description"></textarea>
 <p class="mt-1 text-xs text-gray-400" x-text="(metaDescription || '').length + '/500'"></p>
 </div>
 <div class="grid gap-5 sm:grid-cols-2">
 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical URL</label>
 <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $blog->canonical_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/canonical-url">
 </div>
 <div>
 <x-image-upload
 field-name="og_image"
 label="OG Image"
 :current-image="$blog->og_image"
 remove-field="remove_og_image"
 />
 </div>
 </div>
 <div x-show="metaTitle || metaDescription" class="rounded-lg border border-gray-200 bg-gray-50 p-4 ">
 <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Preview</p>
 <div class="overflow-hidden rounded-lg border border-gray-200 bg-white ">
 <div class="h-24 bg-gradient-to-br from-fet/20 to-fet/5"></div>
 <div class="p-3">
 <p class="truncate text-sm font-semibold text-gray-900 " x-text="metaTitle || 'Untitled'"></p>
 <p class="mt-1 line-clamp-2 text-xs text-gray-500" x-text="metaDescription || 'No description'"></p>
 <p class="mt-1 text-xs text-fet">{{ url('/') }}/blog/<span x-text="slug || 'post-slug'"></span></p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </section>
 </div>

 {{-- Sidebar --}}
 <div class="space-y-6">
 {{-- Publish Card --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h3 class="text-sm font-semibold text-gray-900 ">Publish</h3>
 </div>
 <div class="px-6 py-4 space-y-5">
 <div>
 <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <select id="status" name="status"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 @foreach ($statuses as $status)
 <option value="{{ $status->value }}" @selected(old('status', $blog->status->value) === $status->value)>
 {{ $status->label() }}
 </option>
 @endforeach
 </select>
 </div>
 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 <div class="flex items-center gap-3">
 <input type="checkbox" id="featured" name="featured" value="1"
 @checked(old('featured', $blog->featured))
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 <span class="text-sm text-gray-700 ">Mark as featured</span>
 </div>
 <div class="rounded-lg bg-gray-50 p-3 ">
 <label class="text-xs font-medium text-gray-500 ">View Count</label>
 <p class="mt-1 text-sm font-semibold text-gray-900 ">{{ number_format($blog->view_count) }}</p>
 </div>
 </div>
 <div class="border-t border-gray-200 px-6 py-4 ">
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.blog.index') }}"
 class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-center text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 Cancel
 </a>
 <button type="submit" :disabled="saving"
 class="flex-1 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <span x-show="!saving">Update</span>
 <span x-show="saving" class="flex items-center justify-center gap-2">
 <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 Saving...
 </span>
 </button>
 </div>
 </div>
 </section>

 {{-- Slug --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="px-6 py-4">
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Permalink</label>
 <div class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus-within:border-fet focus-within:ring-2 focus-within:ring-fet/20 ">
 <span class="shrink-0 text-gray-400">/blog/</span>
 <input type="text" id="slug" name="slug"
 x-model="slug"
 class="min-w-0 flex-1 border-0 bg-transparent p-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 "
 placeholder="post-slug">
 </div>
 </div>
 </section>

 {{-- Category --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="px-6 py-4">
 <label for="blog_category_id" class="mb-1.5 block text-sm font-medium text-gray-700 ">Category</label>
 <select id="blog_category_id" name="blog_category_id"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">Uncategorized</option>
 @foreach ($categories as $cat)
 <option value="{{ $cat->id }}" @selected(old('blog_category_id', $blog->blog_category_id) == $cat->id)>{{ $cat->name }}</option>
 @endforeach
 </select>
 </div>
 </section>

 {{-- Tags --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="px-6 py-4">
 <label class="mb-2 block text-sm font-medium text-gray-700 ">Tags</label>
 <div x-data="tagManager({
 existingTags: @json($tags->pluck('name')),
 initialTags: @json($blog->tags->pluck('name'))
 })">
 <div class="relative">
 <input type="text" x-model="input" @keydown.enter.prevent="addTag()" @keydown.backspace="removeLastTag()"
 @input="filterSuggestions" @focus="showSuggestions = true" @blur="hideSuggestions"
 placeholder="Add tags..."
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <div x-show="showSuggestions && suggestions.length > 0"
 x-transition
 class="absolute left-0 right-0 top-full z-10 mt-1 max-h-40 overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg "
 style="display: none;">
 <template x-for="suggestion in suggestions" :key="suggestion">
 <button type="button" @click="selectSuggestion(suggestion)"
 class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 :bg-gray-700">
 <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 <span x-text="suggestion"></span>
 </button>
 </template>
 </div>
 </div>
 <div class="mt-3 flex flex-wrap gap-2">
 <template x-for="(tag, index) in selectedTags" :key="index">
 <span class="inline-flex items-center gap-1.5 rounded-full bg-fet/10 px-3 py-1 text-xs font-medium text-fet">
 <span x-text="tag"></span>
 <button type="button" @click="removeTag(index)" class="text-fet/60 hover:text-fet">&times;</button>
 </span>
 </template>
 <span x-show="selectedTags.length === 0" class="text-xs text-gray-400">No tags added yet</span>
 </div>
 <template x-for="(tag, index) in selectedTags" :key="index">
 <input type="hidden" name="tags[]" :value="tag">
 </template>
 </div>
 </div>
 </section>

 {{-- Featured Image --}}
 <section class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="px-6 py-4">
 <label class="mb-2 block text-sm font-medium text-gray-700 ">Featured Image</label>
 <x-image-upload
 field-name="featured_image"
 label="Select Image"
 :current-image="$blog->featured_image"
 remove-field="remove_featured_image"
 />
 </div>
 </section>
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
 Alpine.data('blogForm', () => ({
 title: '{{ old('title', $blog->title) }}',
 slug: '{{ old('slug', $blog->slug) }}',
 excerpt: '{{ old('excerpt', $blog->excerpt) }}',
 metaTitle: '{{ old('meta_title', $blog->meta_title) }}',
 metaDescription: '{{ old('meta_description', $blog->meta_description) }}',
 saving: false,
 slugManuallyEdited: true,

 init() {
 this.$watch('title', (val) => {
 this.generateSlug(val);
 });
 },

 beforeSubmit() {
 this.saving = true;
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

 Alpine.data('tagManager', (config) => ({
 input: '',
 selectedTags: config.initialTags || [],
 existingTags: config.existingTags || [],
 showSuggestions: false,
 hideTimeout: null,

 get suggestions() {
 if (!this.input.trim()) return [];
 const q = this.input.toLowerCase();
 return this.existingTags.filter(t =>
 t.toLowerCase().includes(q) &&
 !this.selectedTags.includes(t)
 );
 },

 addTag() {
 const tag = this.input.trim();
 if (tag && !this.selectedTags.includes(tag)) {
 this.selectedTags.push(tag);
 }
 this.input = '';
 },

 removeTag(index) {
 this.selectedTags.splice(index, 1);
 },

 removeLastTag() {
 if (!this.input && this.selectedTags.length > 0) {
 this.selectedTags.pop();
 }
 },

 filterSuggestions() {
 if (this.hideTimeout) clearTimeout(this.hideTimeout);
 this.showSuggestions = true;
 if (this.input.endsWith(',')) {
 this.input = this.input.slice(0, -1);
 this.addTag();
 }
 },

 selectSuggestion(tag) {
 if (!this.selectedTags.includes(tag)) {
 this.selectedTags.push(tag);
 }
 this.input = '';
 this.showSuggestions = false;
 },

 hideSuggestions() {
 this.hideTimeout = setTimeout(() => {
 this.showSuggestions = false;
 }, 200);
 },
 }));
});
</script>
@endpush
