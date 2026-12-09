@extends('admin.layouts.app')

@section('title', 'Edit Resource Category')
@section('breadcrumb', 'Resource Categories / Edit')

@section('content')
<div x-data="categoryForm()" class="mx-auto max-w-2xl">
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Resource Category</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update resource category details.</p>
 </div>
 <a href="{{ route('admin.resource-categories.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Categories
 </a>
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

 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <form method="POST" action="{{ route('admin.resource-categories.update', $category) }}">
 @csrf
 @method('PUT')

 <div class="space-y-4">
 <div>
 <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 ">Name</label>
 <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
 @input="generateSlug($event.target.value)"
 x-model="name"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="e.g. Annual Reports" required>
 </div>

 <div>
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2">
 <span class="text-sm text-gray-400">/resources/categories/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}"
 x-model="slug"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="annual-reports" required>
 </div>
 <p class="mt-1 text-xs text-gray-400">Auto-generated from name. Edit if needed.</p>
 </div>

 <div>
 <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Description</label>
 <textarea id="description" name="description" rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 ">{{ old('description', $category->description) }}</textarea>
 </div>

 <div>
 <label for="icon" class="mb-1.5 block text-sm font-medium text-gray-700 ">Icon</label>
 <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="e.g. document, report">
 <p class="mt-1 text-xs text-gray-400">Optional icon identifier for the category.</p>
 </div>

 <div>
 <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <select id="status" name="status"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="active" @selected(old('status', $category->status->value) === 'active')>Active</option>
 <option value="inactive" @selected(old('status', $category->status->value) === 'inactive')>Inactive</option>
 </select>
 </div>
 </div>

 <div class="mt-6 flex items-center justify-end gap-4 border-t border-gray-200 pt-4 ">
 <a href="{{ route('admin.resource-categories.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Update Category
 </button>
 </div>
 </form>
 </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('categoryForm', () => ({
 name: '{{ old('name', $category->name) }}',
 slug: '{{ old('slug', $category->slug) }}',
 slugManuallyEdited: false,

 init() {
 this.$watch('name', (val) => {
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
