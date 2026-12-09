@extends('admin.layouts.app')

@section('title', 'SEO Settings')
@section('breadcrumb', 'SEO Settings')

@section('content')
<div x-data="seoForm()" x-init="init()" class="space-y-6">
 @if (session('success'))
 <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700 ">
 <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>{{ session('success') }}</span>
 <button @click="show = false" class="ml-auto text-emerald-600 hover:text-emerald-700">&times;</button>
 </div>
 @endif

 @if ($errors->any())
 <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <div class="mb-2 font-medium">Please fix the following errors:</div>
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <div class="flex items-center justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">SEO Settings</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage default SEO metadata for your website.</p>
 </div>
 </div>

 <form method="POST" action="{{ route('admin.seo.update') }}" enctype="multipart/form-data" class="space-y-6">
 @csrf

 {{-- Meta Tags --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Meta Tags</h2>
 <p class="mt-0.5 text-sm text-gray-500 ">Default meta tags used when a page has no specific values.</p>
 </div>
 <div class="grid gap-6 p-6 sm:grid-cols-2">
 <div>
 <label for="meta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Default Meta Title</label>
 <p class="mb-2 text-xs text-gray-400 ">Default browser title tag. Used when a page has no specific title.</p>
 <input
 type="text"
 id="meta_title"
 name="meta_title"
 value="{{ old('meta_title', $seoSettings['meta_title'] ?? '') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-gray-700 ">Default Keywords</label>
 <p class="mb-2 text-xs text-gray-400 ">Comma-separated keywords for search engines.</p>
 <input
 type="text"
 id="meta_keywords"
 name="meta_keywords"
 value="{{ old('meta_keywords', $seoSettings['meta_keywords'] ?? '') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div class="sm:col-span-2">
 <label for="meta_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Default Meta Description</label>
 <p class="mb-2 text-xs text-gray-400 ">Default meta description for search engine results.</p>
 <textarea
 id="meta_description"
 name="meta_description"
 rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >{{ old('meta_description', $seoSettings['meta_description'] ?? '') }}</textarea>
 </div>
 </div>
 </div>

 {{-- Social & Canonical --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Social & Canonical</h2>
 <p class="mt-0.5 text-sm text-gray-500 ">Open Graph, canonical URL, and verification settings.</p>
 </div>
 <div class="grid gap-6 p-6 sm:grid-cols-2">
 <div class="sm:col-span-2">
 <label for="og_image" class="mb-1.5 block text-sm font-medium text-gray-700 ">OpenGraph Default Image</label>
 <p class="mb-2 text-xs text-gray-400 ">Default image shown when your page is shared on social media. Recommended: 1200x630px.</p>
 <div class="space-y-3">
 <input type="hidden" name="og_image" value="{{ $seoSettings['og_image'] ?? '' }}">
 <div class="flex items-center gap-4">
 <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 Choose File
 <input type="file" accept="image/png,image/jpg,image/jpeg,image/webp" name="og_image" class="sr-only">
 </label>
 @if (!empty($seoSettings['og_image']))
 <label class="flex cursor-pointer items-center gap-1.5 text-sm text-red-600 hover:text-red-800 :text-red-300">
 <input type="checkbox" name="remove_og_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
 Remove
 </label>
 @endif
 </div>
 <div class="relative">
 @if (!empty($seoSettings['og_image']))
 <img src="{{ Storage::url($seoSettings['og_image']) }}"
 alt="OG Image"
 class="h-32 w-auto rounded-lg border border-gray-200 object-contain ">
 @else
 <div class="flex h-32 w-48 items-center justify-center rounded-lg border-2 border-dashed border-gray-300 ">
 <span class="text-sm text-gray-400">No image uploaded</span>
 </div>
 @endif
 </div>
 </div>
 </div>
 <div>
 <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Canonical Domain</label>
 <p class="mb-2 text-xs text-gray-400 ">The canonical domain (e.g., https://www.example.com).</p>
 <input
 type="url"
 id="canonical_url"
 name="canonical_url"
 value="{{ old('canonical_url', $seoSettings['canonical_url'] ?? '') }}"
 placeholder="https://www.example.com"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="google_search_console" class="mb-1.5 block text-sm font-medium text-gray-700 ">Google Search Console Verification</label>
 <p class="mb-2 text-xs text-gray-400 ">Google Search Console meta verification code.</p>
 <input
 type="text"
 id="google_search_console"
 name="google_search_console"
 value="{{ old('google_search_console', $seoSettings['google_search_console'] ?? '') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 </div>
 </div>

 {{-- Robots & Schema --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-200 px-6 py-4 ">
 <h2 class="text-lg font-semibold text-gray-900 ">Robots & Schema</h2>
 <p class="mt-0.5 text-sm text-gray-500 ">Robots meta directive and structured data.</p>
 </div>
 <div class="grid gap-6 p-6 sm:grid-cols-2">
 <div>
 <label for="robots_meta" class="mb-1.5 block text-sm font-medium text-gray-700 ">Robots Meta Default</label>
 <p class="mb-2 text-xs text-gray-400 ">Default robots meta directive for the website.</p>
 <select
 id="robots_meta"
 name="robots_meta"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 :border-fet"
 >
 <option value="">Select...</option>
 <option value="index,follow" @if(($seoSettings['robots_meta'] ?? '') === 'index,follow') selected @endif>Index, Follow</option>
 <option value="noindex,nofollow" @if(($seoSettings['robots_meta'] ?? '') === 'noindex,nofollow') selected @endif>No Index, No Follow</option>
 <option value="index,nofollow" @if(($seoSettings['robots_meta'] ?? '') === 'index,nofollow') selected @endif>Index, No Follow</option>
 <option value="noindex,follow" @if(($seoSettings['robots_meta'] ?? '') === 'noindex,follow') selected @endif>No Index, Follow</option>
 </select>
 </div>
 <div class="sm:col-span-2">
 <label for="schema_organization_json" class="mb-1.5 block text-sm font-medium text-gray-700 ">Schema.org Organization JSON</label>
 <p class="mb-2 text-xs text-gray-400 ">Custom JSON-LD structured data for your Organization schema.</p>
 <textarea
 id="schema_organization_json"
 name="schema_organization_json"
 rows="6"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet font-mono text-xs"
 >{{ old('schema_organization_json', $seoSettings['schema_organization_json'] ?? '') }}</textarea>
 </div>
 </div>
 </div>

 <div class="sticky bottom-6 z-20">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save SEO Settings
 </button>
 </div>
 </div>
 </form>
</div>
@endsection
