@extends('admin.layouts.app')

@section('title', 'Edit Resource')
@section('breadcrumb', 'Resources / Edit')

@section('content')
<div
 x-data="resourceForm()"
 x-init="init()"
 class="mx-auto max-w-7xl"
>
 {{-- Header --}}
 <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Resource</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update document details and metadata.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.resources.preview', $resource) }}" target="_blank"
 class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-all hover:bg-gray-50 hover:shadow :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 Preview
 </a>
 <a href="{{ route('admin.resources.index') }}"
 class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-all hover:bg-gray-50 hover:shadow :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Resources
 </a>
 </div>
 </div>

 {{-- Validation Errors --}}
 @if ($errors->any())
 <div class="mb-8 rounded-xl border border-red-200 bg-red-50 px-6 py-4 text-sm text-red-700 ">
 <div class="mb-2 flex items-center gap-2 font-semibold">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 Please fix the following errors:
 </div>
 <ul class="ml-6 list-disc space-y-1">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.resources.update', $resource) }}" @submit="saving = true" enctype="multipart/form-data">
 @csrf
 @method('PUT')

 <div class="grid gap-8 xl:grid-cols-3">
 {{-- Main Content --}}
 <div class="space-y-8 xl:col-span-2">
 {{-- Basic Info Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4 ">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 </div>
 <div>
 <h2 class="text-sm font-semibold text-gray-900 ">Basic Information</h2>
 <p class="text-xs text-gray-500 ">Title and description for your resource.</p>
 </div>
 </div>
 <div class="space-y-5 p-6">
 {{-- Title --}}
 <div>
 <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 ">
 Title <span class="text-red-600">*</span>
 </label>
 <input type="text" id="title" name="title" value="{{ old('title', $resource->title) }}"
 @input="generateSlug($event.target.value)"
 x-model="title"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="e.g. Annual Education Report 2026" required>
 <div class="mt-1.5 flex items-center justify-between">
 <p class="text-xs text-gray-400">Create a clear, descriptive title.</p>
 <p class="text-xs tabular-nums text-gray-400" x-text="title.length + '/255'"></p>
 </div>
 </div>

 {{-- Slug --}}
 <div>
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-3 py-2.5 transition-all focus-within:border-fet focus-within:ring-2 focus-within:ring-fet/20 ">
 <span class="shrink-0 text-xs text-gray-400">/resources/</span>
 <input type="text" id="slug" name="slug" value="{{ old('slug', $resource->slug) }}"
 x-model="slug"
 @focus="slugManuallyEdited = true"
 class="min-w-0 flex-1 border-0 bg-transparent p-0 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 "
 placeholder="annual-education-report-2026">
 <button type="button" @click="slugManuallyEdited = false; slug = slugify(title)"
 class="shrink-0 rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="Reset to auto-generated">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 </button>
 </div>
 <p class="mt-1.5 text-xs text-gray-400">
 <span x-show="!slugManuallyEdited">Auto-generated from title.</span>
 <span x-show="slugManuallyEdited" class="text-amber-600">Manually edited.</span>
 <span x-text="slug ? ' URL: /resources/' + slug : ''"></span>
 </p>
 </div>

 {{-- Short Description --}}
 <div>
 <label for="short_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Short Description</label>
 <textarea id="short_description" name="short_description" rows="3"
 x-model="shortDescription"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="A brief summary that appears in resource listings...">{{ old('short_description', $resource->short_description) }}</textarea>
 <div class="mt-1.5 flex justify-end">
 <p class="text-xs tabular-nums text-gray-400" x-text="(shortDescription || '').length + '/500'"></p>
 </div>
 </div>
 </div>
 </div>

 {{-- Content Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4 ">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
 </svg>
 </div>
 <div>
 <h2 class="text-sm font-semibold text-gray-900 ">Content</h2>
 <p class="text-xs text-gray-500 ">Full description and resource details.</p>
 </div>
 </div>
 <div class="space-y-5 p-6">
 {{-- Full Description --}}
 <div>
 <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Full Description</label>
 <x-editor.editor name="description" :value="old('description', $resource->description ?? '')" :showTitle="false" />
 </div>

 {{-- External URL --}}
 <div>
 <label for="external_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">External URL</label>
 <div class="relative">
 <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
 <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 </div>
 <input type="url" id="external_url" name="external_url" value="{{ old('external_url', $resource->external_url) }}"
 x-model="externalUrl"
 class="block w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-11 pr-4 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/document">
 </div>
 <p class="mt-1.5 text-xs text-gray-400">Link to an external resource (optional). Leave empty if uploading a file.</p>
 </div>
 </div>
 </div>

 {{-- SEO Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 "
 x-data="{ open: {{ $resource->meta_title || $resource->meta_description ? 'true' : 'false' }} }">
 <button type="button" @click="open = !open"
 class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-gray-50/50 :bg-gray-800/50">
 <div class="flex items-center gap-3">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 </div>
 <div class="text-left">
 <h2 class="text-sm font-semibold text-gray-900 ">SEO Settings</h2>
 <p class="text-xs text-gray-500 ">Optimize how this resource appears in search results.</p>
 </div>
 </div>
 <svg class="h-5 w-5 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}"
 fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>
 <div x-show="open" x-collapse.duration.200ms>
 <div class="space-y-5 border-t border-gray-100 px-6 pb-6 pt-5 ">
 {{-- Meta Title --}}
 <div>
 <label for="meta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Title</label>
 <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $resource->meta_title) }}"
 x-model="metaTitle"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="SEO title — leave blank to use resource title">
 <div class="mt-1.5 flex justify-end">
 <p class="text-xs tabular-nums text-gray-400" x-text="(metaTitle || '').length + '/255'"></p>
 </div>
 </div>

 {{-- Meta Description --}}
 <div>
 <label for="meta_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Description</label>
 <textarea id="meta_description" name="meta_description" rows="3"
 x-model="metaDescription"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="A compelling description for search results...">{{ old('meta_description', $resource->meta_description) }}</textarea>
 <div class="mt-1.5 flex justify-end">
 <p class="text-xs tabular-nums text-gray-400" x-text="(metaDescription || '').length + '/500'"></p>
 </div>
 </div>

 {{-- Meta Keywords --}}
 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Meta Keywords</label>
 <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $resource->meta_keywords) }}"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="education, report, research, bangladesh">
 <p class="mt-1.5 text-xs text-gray-400">Comma-separated keywords.</p>
 </div>

 {{-- Canonical URL --}}
 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical URL</label>
 <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $resource->canonical_url) }}"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com/original-resource">
 </div>

 {{-- OG Image --}}
 <div>
 <x-image-upload
 field-name="og_image"
 label="OG Image"
 :currentImage="$resource->og_image"
 remove-field="remove_og_image"
 />
 <p class="mt-1.5 text-xs text-gray-400">Open Graph image for social sharing (1200×630 recommended).</p>
 </div>

 {{-- OpenGraph Preview --}}
 <div x-show="metaTitle || metaDescription" x-transition
 class="rounded-xl border border-gray-200 bg-gray-50 p-4 ">
 <p class="mb-2 flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-gray-500">
 <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 OpenGraph Preview
 </p>
 <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm ">
 <div class="h-24 bg-gradient-to-br from-fet/20 to-fet/5"></div>
 <div class="space-y-1.5 p-3">
 <p class="truncate text-sm font-semibold text-gray-900 " x-text="metaTitle || title || 'Untitled'"></p>
 <p class="line-clamp-2 text-xs text-gray-500" x-text="metaDescription || 'No description provided.'"></p>
 <p class="text-xs text-green-700 ">
 {{ url('/') }}/resources/<span x-text="slug || 'resource-slug'"></span>
 </p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>

 {{-- Sidebar --}}
 <div class="space-y-6">
 {{-- Publishing Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4 ">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-gray-900 ">Publishing</h3>
 <p class="text-xs text-gray-500 ">Visibility and scheduling.</p>
 </div>
 </div>
 <div class="space-y-5 p-6">
 {{-- Status --}}
 <div>
 <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <div class="relative">
 <select id="status" name="status"
 class="block w-full appearance-none rounded-xl border border-gray-300 bg-white px-4 py-2.5 pr-10 text-base text-gray-900 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 ">
 @foreach ($statuses as $status)
 <option value="{{ $status->value }}" @selected(old('status', $resource->status->value) === $status->value)>
 {{ $status->label() }}
 </option>
 @endforeach
 </select>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
 <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </div>
 </div>
 </div>

 {{-- Featured --}}
 <div class="flex items-center gap-3">
 <div class="relative flex items-start">
 <div class="flex h-5 items-center">
 <input type="checkbox" id="featured" name="featured" value="1" @checked(old('featured', $resource->featured))
 class="h-4 w-4 rounded border-gray-300 text-fet shadow-sm focus:ring-fet/30 ">
 </div>
 <div class="ml-3">
 <label for="featured" class="text-sm font-medium text-gray-700 ">Featured</label>
 <p class="text-xs text-gray-400">Highlight this resource.</p>
 </div>
 </div>
 </div>

 {{-- Published At --}}
 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at"
 value="{{ old('published_at', $resource->published_at?->format('Y-m-d\TH:i')) }}"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 ">
 </div>
 </div>
 </div>

 {{-- Category Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4 ">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-gray-900 ">Category</h3>
 <p class="text-xs text-gray-500 ">Group your resource.</p>
 </div>
 </div>
 <div class="p-6">
 <select id="resource_category_id" name="resource_category_id"
 class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20 ">
 <option value="">Uncategorized</option>
 @foreach ($categories as $id => $name)
 <option value="{{ $id }}" @selected(old('resource_category_id', $resource->resource_category_id) == $id)>{{ $name }}</option>
 @endforeach
 </select>
 </div>
 </div>

 {{-- Resource File Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4 ">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-gray-900 ">Resource File</h3>
 <p class="text-xs text-gray-500 ">Upload or select a document.</p>
 </div>
 </div>
 <div class="p-6">
 @if ($resource->file_path)
 <div class="mb-4 flex items-center gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 ">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10">
 <svg class="h-6 w-6 text-fet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
 </svg>
 </div>
 <div class="min-w-0 flex-1">
 <p class="truncate text-sm font-medium text-gray-900 ">{{ basename($resource->file_path) }}</p>
 <p class="text-xs text-gray-500">{{ $resource->file_size ? number_format($resource->file_size / 1024, 1) . ' KB' : '' }}</p>
 </div>
 </div>
 @endif

 <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar"
 class="block w-full text-base text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-fet/10 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-fet hover:file:bg-fet/20 :bg-fet/20 :text-fet-light">
 <p class="mt-2 text-xs text-gray-400">Upload a new file to replace the existing one. Supported: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, RAR.</p>

 @if ($resource->file_path)
 <div class="mt-3">
 <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 ">
 <input type="checkbox" name="remove_file" value="1"
 class="rounded border-gray-300 text-red-600 focus:ring-red-400/30">
 <span>Remove current file</span>
 </label>
 </div>
 @endif
 </div>
 </div>

 {{-- Cover Image Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4 ">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-gray-900 ">Cover Image</h3>
 <p class="text-xs text-gray-500 ">Optional thumbnail.</p>
 </div>
 </div>
 <div class="p-6">
 <x-image-upload
 field-name="thumbnail"
 label="Cover Image"
 :currentImage="$resource->thumbnail"
 remove-field="remove_thumbnail"
 />
 <p class="mt-2 text-xs text-gray-400">Displayed in the resource listing and preview.</p>
 </div>
 </div>
 </div>
 </div>

 {{-- Sticky Footer --}}
 <div class="sticky bottom-6 z-20 mt-8">
 <div class="flex items-center justify-end gap-4 rounded-2xl border border-gray-200 bg-white/95 px-6 py-4 shadow-lg backdrop-blur-xl ">
 <a href="{{ route('admin.resources.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900 :text-white">
 Cancel
 </a>
 <button type="submit" :disabled="saving"
 class="inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-fet to-fet-dark px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:shadow-md hover:shadow-fet/20 focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <svg x-show="!saving" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display: none;">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 <span x-show="!saving">Update Resource</span>
 <span x-show="saving" style="display: none;">Updating...</span>
 </button>
 </div>
 </div>
 </form>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('resourceForm', () => ({
 title: '{{ old('title', $resource->title) }}',
 slug: '{{ old('slug', $resource->slug) }}',
 shortDescription: '{{ old('short_description', $resource->short_description ?? '') }}',
 externalUrl: '{{ old('external_url', $resource->external_url ?? '') }}',
 metaTitle: '{{ old('meta_title', $resource->meta_title ?? '') }}',
 metaDescription: '{{ old('meta_description', $resource->meta_description ?? '') }}',
 saving: false,
 slugManuallyEdited: {{ $resource->slug ? 'true' : 'false' }},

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
