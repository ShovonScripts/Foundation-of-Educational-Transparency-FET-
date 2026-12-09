@extends('admin.layouts.app')

@section('title', 'Edit Page')
@section('breadcrumb', 'Pages / Edit')

@section('content')
 <div
 x-data="pageForm()"
 x-init="init()"
 class="mx-auto max-w-5xl"
 >
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Page</h1>
 <p class="mt-1 text-sm text-gray-500 ">{{ $page->title }}</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.pages.preview', $page) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 Preview
 </a>
 <a href="{{ route('admin.pages.index') }}"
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
 <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <div class="mb-2 font-medium">Please fix the following errors:</div>
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" @submit="saving = true">
 @csrf
 @method('PUT')

 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Main Content --}}
 <div class="space-y-6 lg:col-span-2">
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Title</label>
 <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}"
 @input="generateSlug($event.target.value)"
 x-model="title"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Enter page title" required>
 <p class="mt-1 text-xs text-gray-400" x-text="title.length + '/255'"></p>
 </div>

 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 ">Content</label>
 <x-editor.editor name="content" :value="old('content', $page->content ?? '')" />
 <p class="mt-2 text-xs text-gray-400">Full rich text editor with heading, bold, italic, lists, tables, links, images and more.</p>
 </div>
 </div>

 {{-- Sidebar --}}
 <div class="space-y-6">
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h3 class="mb-4 text-sm font-semibold text-gray-900 ">Publishing</h3>
 <div class="space-y-4">
 <div>
 <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <select id="status" name="status"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 @foreach ($statuses as $status)
 <option value="{{ $status->value }}" @selected(old('status', $page->status) === $status->value)>
 {{ $status->label() }}
 </option>
 @endforeach
 </select>
 </div>

 <div>
 <label for="template" class="mb-1.5 block text-sm font-medium text-gray-700 ">Template</label>
 <select id="template" name="template"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 @foreach ($templates as $value => $label)
 <option value="{{ $value }}" @selected(old('template', $page->template) === $value)>{{ $label }}</option>
 @endforeach
 </select>
 </div>

 <div>
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2">
 <span class="text-sm text-gray-400">/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $page->slug) }}"
 x-model="slug"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="page-slug" required>
 </div>
 <p class="mt-1 text-xs text-gray-400">Auto-generated from title. Edit if needed.</p>
 </div>

 <div class="flex items-center gap-3">
 <input type="checkbox" id="featured" name="featured" value="1" @checked(old('featured', $page->featured))
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 <label for="featured" class="text-sm text-gray-700 ">Featured</label>
 </div>

 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at"
 value="{{ old('published_at', $page->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 </div>
 </div>

 {{-- Featured Image --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h3 class="mb-4 text-sm font-semibold text-gray-900 ">Featured Image</h3>
 <div class="space-y-3">
 <div x-show="!preview && '{{ $page->og_image }}' === ''"
 class="flex h-40 cursor-pointer items-center justify-center rounded-lg border-2 border-dashed border-gray-300 transition-colors hover:border-fet :border-fet"
 @click="$refs.ogImage.click()">
 <div class="text-center">
 <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 <p class="mt-2 text-sm text-gray-500">Click to upload image</p>
 <p class="text-xs text-gray-400">PNG, JPG, WebP. Max 4MB</p>
 </div>
 </div>
 <template x-if="preview">
 <div class="relative">
 <img :src="preview" alt="Page image preview" class="h-40 w-full rounded-lg object-cover ring-1 ring-gray-200 ">
 <button type="button" @click="removeImage()"
 class="absolute right-2 top-2 rounded-full bg-white/90 p-1.5 text-gray-600 shadow-sm hover:bg-red-50 hover:text-red-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>
 </div>
 </template>
 @if ($page->og_image)
 <div x-show="!preview" class="relative">
 <img src="{{ Storage::url($page->og_image) }}"
  alt="Social share image preview"
 class="h-40 w-full rounded-lg object-cover ring-1 ring-gray-200 ">
 <label class="absolute right-2 top-2 flex cursor-pointer items-center gap-1 rounded-full bg-white/90 px-2.5 py-1.5 text-xs font-medium text-red-600 shadow-sm hover:bg-red-50 ">
 <input type="checkbox" name="remove_og_image" value="1" class="sr-only">
 <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 Remove
 </label>
 </div>
 @endif
 <input type="file" id="og_image" name="og_image" accept="image/png,image/jpg,image/jpeg,image/webp"
 @change="previewImage($event)" x-ref="ogImage" class="hidden">
 </div>
 </div>

 {{-- SEO --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 "
 x-data="{ open: false }">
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
 <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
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
 placeholder="SEO description">{{ old('meta_description', $page->meta_description) }}</textarea>
 <p class="mt-1 text-xs text-gray-400" x-text="(metaDescription || '').length + '/500'"></p>
 </div>
 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Keywords</label>
 <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="keyword1, keyword2, keyword3">
 </div>
 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical URL</label>
 <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/canonical-url">
 </div>
 <div x-show="metaTitle || metaDescription" class="rounded-lg border border-gray-200 bg-gray-50 p-4 ">
 <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">OpenGraph Preview</p>
 <div class="overflow-hidden rounded-lg border border-gray-200 bg-white ">
 <div class="h-24 bg-gradient-to-br from-fet/20 to-fet/5"></div>
 <div class="p-3">
 <p class="truncate text-sm font-semibold text-gray-900 " x-text="metaTitle || 'Untitled'"></p>
 <p class="mt-1 line-clamp-2 text-xs text-gray-500" x-text="metaDescription || 'No description'"></p>
 <p class="mt-1 text-xs text-green-600">{{ url('/') }}/<span x-text="slug || 'page-slug'"></span></p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>

 {{-- Footer --}}
 <div class="sticky bottom-6 z-20 mt-6">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <a href="{{ route('admin.pages.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit" :disabled="saving"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <svg x-show="!saving" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 <span x-show="!saving">Update Page</span>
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
 Alpine.data('pageForm', () => ({
 title: '{{ old('title', $page->title) }}',
 slug: '{{ old('slug', $page->slug) }}',
 metaTitle: '{{ old('meta_title', $page->meta_title ?? '') }}',
 metaDescription: '{{ old('meta_description', $page->meta_description ?? '') }}',
 preview: null,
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

 previewImage(event) {
 const file = event.target.files[0];
 if (!file) return;
 const reader = new FileReader();
 reader.onload = (e) => { this.preview = e.target.result; };
 reader.readAsDataURL(file);
 },

 removeImage() {
 this.preview = null;
 this.$refs.ogImage.value = '';
 }
 }));
});
</script>
@endpush
