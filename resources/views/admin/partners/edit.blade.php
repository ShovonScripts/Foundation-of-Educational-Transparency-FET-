@extends('admin.layouts.app')

@section('title', 'Edit Partner')
@section('breadcrumb', 'Partners / Edit Partner')

@section('content')
<div class="mx-auto max-w-3xl">
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Edit Partner</h1>
 <p class="mt-1 text-sm text-gray-500 ">Update partner details.</p>
 </div>
 <a href="{{ route('admin.partners.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Partners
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

 <form method="POST" action="{{ route('admin.partners.update', $partner) }}" enctype="multipart/form-data">
 @csrf
 @method('PUT')

 <div class="space-y-6">
 {{-- Basic Information --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Basic Information</h2>
 <div class="space-y-4">
 <div>
 <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 ">Partner Name</label>
 <input type="text" id="name" name="name" value="{{ old('name', $partner->name) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="e.g. Google Inc." required>
 </div>

 <div>
 <label for="website_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Website URL</label>
 <input type="url" id="website_url" name="website_url" value="{{ old('website_url', $partner->website_url) }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://example.com">
 </div>

 <div>
 <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Description</label>
 <textarea id="description" name="description" rows="4"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Brief description of the partnership...">{{ old('description', $partner->description) }}</textarea>
 </div>
 </div>
 </div>

 {{-- Type & Status --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Publishing</h2>
 <div class="space-y-4">
 <div>
 <label for="type" class="mb-1.5 block text-sm font-medium text-gray-700 ">Partner Type</label>
 <select id="type" name="type"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 @foreach ($types as $t)
 <option value="{{ $t->value }}" @selected(old('type', $partner->type->value) === $t->value)>{{ $t->label() }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="mb-1.5 block text-sm font-medium text-gray-700 ">Status</label>
 <div class="flex gap-3">
 @foreach ($statuses as $s)
 <label class="relative flex cursor-pointer items-center justify-center rounded-lg border px-4 py-2.5 text-sm font-medium transition-all {{ old('status', $partner->status->value) === $s->value ? 'border-fet bg-fet/10 text-fet ring-1 ring-fet/30' : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 :border-gray-600' }}">
 <input type="radio" name="status" value="{{ $s->value }}" {{ old('status', $partner->status->value) === $s->value ? 'checked' : '' }} class="sr-only">
 <span>{{ $s->label() }}</span>
 </label>
 @endforeach
 </div>
 </div>
 </div>
 </div>

 {{-- Logo --}}
 <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Partner Logo</h2>
 <x-image-upload fieldName="logo" :currentImage="$partner->logo" removeField="remove_logo" />
 </div>
 </div>

 {{-- Sticky Save Bar --}}
 <div class="sticky bottom-0 mt-6 rounded-xl border border-gray-200 bg-white/90 px-6 py-4 shadow-lg backdrop-blur ">
 <div class="flex items-center justify-end gap-4">
 <a href="{{ route('admin.partners.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Update Partner
 </button>
 </div>
 </div>
 </form>
</div>

@endsection

