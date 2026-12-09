@extends('admin.layouts.app')

@section('title', 'Edit Album')
@section('breadcrumb', 'Gallery / Edit')

@section('content')
<div
 x-data="galleryForm()"
 x-init="init()"
 class="mx-auto max-w-5xl"
>
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Album</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update photo album details and images.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.gallery.preview', $galleryAlbum) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 Preview
 </a>
 <a href="{{ route('admin.gallery.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Gallery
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

 <form method="POST" action="{{ route('admin.gallery.update', $galleryAlbum) }}" @submit="saving = true" enctype="multipart/form-data">
 @csrf
 @method('PUT')

 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Main Content --}}
 <div class="space-y-6 lg:col-span-2">
 {{-- Title --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Title</label>
 <input type="text" id="title" name="title" value="{{ old('title', $galleryAlbum->title) }}"
 @input="generateSlug($event.target.value)"
 x-model="title"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Album title" required>
 <p class="mt-1 text-xs text-gray-400" x-text="title.length + '/255'"></p>
 </div>

 {{-- Slug --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2">
 <span class="text-sm text-gray-400">/gallery/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $galleryAlbum->slug) }}"
 x-model="slug"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="album-slug" required>
 </div>
 <p class="mt-1 text-xs text-gray-400">Auto-generated from title. Edit if needed.</p>
 </div>

 {{-- Description --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Description</label>
 <textarea id="description" name="description" rows="12"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 ">{{ old('description', $galleryAlbum->description) }}</textarea>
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
 <option value="{{ $status->value }}" @selected(old('status', $galleryAlbum->status->value) === $status->value)>
 {{ $status->label() }}
 </option>
 @endforeach
 </select>
 </div>

 <div class="flex items-center gap-3">
 <input type="checkbox" id="featured" name="featured" value="1" @checked(old('featured', $galleryAlbum->featured))
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 <label for="featured" class="text-sm text-gray-700 ">Featured</label>
 </div>

 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at"
 value="{{ old('published_at', $galleryAlbum->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 </div>
 </div>

 {{-- Album Cover --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <x-image-upload
 field-name="cover_image"
 label="Album Cover"
 :currentImage="$galleryAlbum->cover_image"
 remove-field="remove_cover_image"
 />
 <p class="mt-2 text-xs text-gray-400">Select a cover image from the Media Library.</p>
 </div>

 {{-- Gallery Images --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h3 class="mb-4 text-sm font-semibold text-gray-900 ">Gallery Images</h3>
 <div x-data="galleryManager({
 initialItems: @json($galleryItems)
 })">
 <template x-if="items.length > 0">
 <div class="grid grid-cols-2 gap-3 mb-3">
 <template x-for="(item, index) in items" :key="index">
 <div class="relative">
 <img :src="item.thumbnail_url || (window.storageUrl ?? '/storage/') + item.path"
  alt="Image preview"
 class="h-24 w-full rounded-lg object-cover ring-1 ring-gray-200 ">
 <button type="button" @click="removeItem(index)"
 class="absolute right-1 top-1 rounded-full bg-white/90 p-1 text-gray-600 shadow-sm hover:bg-red-50 hover:text-red-600 ">
 <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>
 <input type="text" x-model="item.caption" :name="'gallery_captions[' + index + ']'"
 placeholder="Caption..."
 class="mt-1 w-full rounded border border-gray-300 px-2 py-1 text-xs ">
 <input type="text" x-model="item.alt_text" :name="'gallery_alt_texts[' + index + ']'"
 placeholder="Alt text..."
 class="mt-1 w-full rounded border border-gray-300 px-2 py-1 text-xs ">
 </div>
 </template>
 </div>
 </template>

 <input type="file" name="gallery_images[]" accept="image/*" multiple
 class="block w-full text-base text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-fet/10 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-fet hover:file:bg-fet/20 :bg-fet/20 :text-fet-light">
 </div>
 </div>
 </div>
 </div>

 {{-- Footer --}}
 <div class="sticky bottom-6 z-20 mt-6">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <a href="{{ route('admin.gallery.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit" :disabled="saving"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <svg x-show="!saving" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 <span x-show="!saving">Update Album</span>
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
 Alpine.data('galleryForm', () => ({
 title: '{{ old('title', $galleryAlbum->title) }}',
 slug: '{{ old('slug', $galleryAlbum->slug) }}',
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

 Alpine.data('galleryManager', (config) => ({
 items: config.initialItems || [],

 removeItem(index) {
 this.items.splice(index, 1);
 },
 }));
});
</script>
@endpush
