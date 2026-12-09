@extends('admin.layouts.app')

@section('title', 'Blog Page Settings')
@section('breadcrumb', 'Blog Page Settings')

@section('content')
 <div
 x-data="mediaPageSettings()"
 x-init="init()"
 class="space-y-8"
 >
 @include('admin.pages.media._flash')

 {{-- Hero Content --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Hero Content</h2>
 <p class="mt-1 text-sm text-gray-500 ">Manage the hero section title and subtitle for the Blog listing page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.media.blog.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="hero_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Hero Title</label>
 <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', config('fet.blog.hero_title') ?? 'Our Blog') }}" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">
 </div>
 <div>
 <label for="hero_subtitle" class="mb-1.5 block text-sm font-medium text-gray-700 ">Hero Subtitle</label>
 <textarea id="hero_subtitle" name="hero_subtitle" rows="3" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">{{ old('hero_subtitle', config('fet.blog.hero_subtitle') ?? 'Read our latest articles, insights, and updates on educational transparency.') }}</textarea>
 </div>
 <div class="flex justify-end">
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
 Save Hero Content
 </button>
 </div>
 </form>
 </div>

 {{-- Section Heading --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Section Heading</h2>
 <p class="mt-1 text-sm text-gray-500 ">Manage the blog posts section heading.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.media.blog.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="section_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Section Title</label>
 <input type="text" id="section_title" name="section_title" value="{{ old('section_title', config('fet.blog.section_title') ?? 'Latest Articles') }}" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">
 </div>
 <div>
 <label for="section_subtitle" class="mb-1.5 block text-sm font-medium text-gray-700 ">Section Subtitle</label>
 <textarea id="section_subtitle" name="section_subtitle" rows="2" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">{{ old('section_subtitle', config('fet.blog.section_subtitle') ?? 'Insights and analysis on educational transparency.') }}</textarea>
 </div>
 <div class="flex justify-end">
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
 Save Section Heading
 </button>
 </div>
 </form>
 </div>

 {{-- Listing Settings --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Listing Settings</h2>
 <p class="mt-1 text-sm text-gray-500 ">Configure how blog posts are displayed on the listing page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.media.blog.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="per_page" class="mb-1.5 block text-sm font-medium text-gray-700 ">Posts Per Page</label>
 <input type="number" id="per_page" name="per_page" min="3" max="60" value="{{ old('per_page', config('fet.blog.per_page') ?? 9) }}" class="block w-40 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">
 <p class="mt-1 text-xs text-gray-400 ">How many blog posts to show per page (3–60).</p>
 </div>
 <div class="flex justify-end">
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
 Save Listing Settings
 </button>
 </div>
 </form>
 </div>

 {{-- Hero Background Images --}}
 @include('admin.pages.media._hero_images', ['page' => 'blog', 'label' => 'Blog'])
 </div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('mediaPageSettings', () => ({
 images: @json($heroImages),
 dragging: false,
 reordered: false,
 originalOrder: [],
 init() {
 this.originalOrder = [...this.images];
 this.$watch('images', () => {
 this.reordered = JSON.stringify(this.images) !== JSON.stringify(this.originalOrder);
 }, { deep: true });
 },
 imageUrl(path) {
 if (!path) return '';
 if (path.startsWith('http')) return path;
 return (window.storageUrl ?? '/storage/') + path;
 },
 }));
});
</script>
@endpush
