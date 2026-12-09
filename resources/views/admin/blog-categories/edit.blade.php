@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('breadcrumb', 'Blog / Categories / Edit')

@section('content')
<div class="mx-auto max-w-2xl">
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Category</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update category details.</p>
 </div>
 <a href="{{ route('admin.blog-categories.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back
 </a>
 </div>

 @if ($errors->any())
 <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.blog-categories.update', $category) }}" class="space-y-6">
 @csrf @method('PUT')

 <div x-data="{ name: '{{ old('name', $category->name) }}', slug: '{{ old('slug', $category->slug) }}', manualSlug: true }">
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <div class="space-y-4">
 <div>
 <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 ">Name</label>
 <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
 @input="if (!manualSlug) slug = $event.target.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')" x-model="name"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Category name" required>
 </div>
 <div>
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}"
 @focus="manualSlug = true" x-model="slug"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="category-slug" required>
 </div>
 <div>
 <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Description</label>
 <textarea id="description" name="description" rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Brief description">{{ old('description', $category->description) }}</textarea>
 </div>
 <div>
 <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <select id="status" name="status"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="active" @selected(old('status', $category->status->value) === 'active')>Active</option>
 <option value="inactive" @selected(old('status', $category->status->value) === 'inactive')>Inactive</option>
 </select>
 </div>
 </div>
 </div>
 </div>

 <div class="sticky bottom-6 z-20">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <a href="{{ route('admin.blog-categories.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Update Category
 </button>
 </div>
 </div>
 </form>
</div>
@endsection
