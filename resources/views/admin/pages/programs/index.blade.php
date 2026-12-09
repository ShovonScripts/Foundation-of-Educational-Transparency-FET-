@extends('admin.layouts.app')

@section('title', 'Programs Page Settings')
@section('breadcrumb', 'Programs Page Settings')

@section('content')
 <div
 x-data="programsPageSettings()"
 x-init="init()"
 class="space-y-8"
 >
 @if (session('success'))
 <div
 x-data="{ show: true }"
 x-show="show"
 x-init="setTimeout(() => show = false, 4000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700 "
 role="alert"
 >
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

 {{-- Hero Section --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Hero Content</h2>
 <p class="mt-1 text-sm text-gray-500 ">Manage the hero section title and subtitle for the Programs & Activities listing page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.programs.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="hero_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Hero Title</label>
 <input
 type="text"
 id="hero_title"
 name="hero_title"
 value="{{ old('hero_title', config('fet.programs.hero_title') ?? 'Our Programs & Activities') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="hero_subtitle" class="mb-1.5 block text-sm font-medium text-gray-700 ">Hero Subtitle</label>
 <textarea
 id="hero_subtitle"
 name="hero_subtitle"
 rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >{{ old('hero_subtitle', config('fet.programs.hero_subtitle') ?? 'Explore our initiatives, events, publications, and more.') }}</textarea>
 </div>
 <div class="flex justify-end">
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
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
 <p class="mt-1 text-sm text-gray-500 ">Manage the programs listing section heading.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.programs.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="section_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Section Title</label>
 <input type="text" id="section_title" name="section_title" value="{{ old('section_title', config('fet.programs.section_title') ?? 'What We Do') }}" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">
 </div>
 <div>
 <label for="section_subtitle" class="mb-1.5 block text-sm font-medium text-gray-700 ">Section Subtitle</label>
 <textarea id="section_subtitle" name="section_subtitle" rows="2" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">{{ old('section_subtitle', config('fet.programs.section_subtitle') ?? "Our programs are designed to create lasting impact in Bangladesh's education sector.") }}</textarea>
 </div>
 <div class="flex justify-end">
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
 Save Section Heading
 </button>
 </div>
 </form>
 </div>

 {{-- Hero Background Images --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Hero Background Images</h2>
 <p class="mt-1 text-sm text-gray-500 ">Upload multiple images for the Programs page hero slideshow. Drag to reorder. Recommended: 1920x1080px.</p>
 </div>
 </div>

 <div class="p-6 space-y-6">
 {{-- Upload Form --}}
 <form
 method="POST"
 action="{{ route('admin.pages.programs.upload-slide') }}"
 enctype="multipart/form-data"
 class="flex items-end gap-4"
 >
 @csrf
 <div class="flex-1">
 <label class="mb-1.5 block text-sm font-medium text-gray-700 ">Add New Image</label>
 <input
 type="file"
 name="image"
 accept="image/jpeg,image/png,image/webp"
 class="block w-full text-base text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-fet/10 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-fet hover:file:bg-fet/20 :bg-fet/20 :text-fet-light"
 required
 >
 </div>
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 Upload
 </button>
 </form>

 {{-- Image Gallery --}}
 <div class="space-y-3">
 <template x-if="images.length === 0">
 <div class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 py-12 ">
 <svg class="mb-3 h-10 w-10 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 <p class="text-sm text-gray-400 ">No hero images yet. Upload one above.</p>
 <p class="text-xs text-gray-400 mt-1">The hero will fall back to the brand gradient background.</p>
 </div>
 </template>

 <template x-if="images.length > 0">
 <div>
 <p class="mb-3 text-xs text-gray-400 " x-text="`${images.length} image(s) — Drag to reorder`"></p>

 <ul class="space-y-3" x-sort="images" x-sort:group="programs-hero">
 <template x-for="(image, index) in images" :key="image">
 <li
 x-sort:item="image"
 class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 transition-all hover:border-fet/30 hover:shadow-sm :border-fet/30"
 :class="{ 'opacity-50': dragging }"
 >
 {{-- Drag handle --}}
 <div x-sort:handle class="cursor-grab touch-none text-gray-400 hover:text-gray-600 :text-gray-300">
 <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
 <path d="M8 6h2v2H8V6zm6 0h2v2h-2V6zM8 11h2v2H8v-2zm6 0h2v2h-2v-2zm-6 5h2v2H8v-2zm6 0h2v2h-2v-2z"/>
 </svg>
 </div>

 {{-- Thumbnail --}}
 <div class="h-20 w-36 shrink-0 overflow-hidden rounded-lg bg-gray-200 ">
 <img :src="imageUrl(image)" alt="" class="h-full w-full object-cover">
 </div>

 {{-- Info --}}
 <div class="min-w-0 flex-1">
 <p class="truncate text-sm font-medium text-gray-900 " x-text="image.replace('settings/programs/hero/', '')"></p>
 <p class="text-xs text-gray-400 " x-text="`Slide ${index + 1}`"></p>
 </div>

 {{-- Delete --}}
 <form method="POST" action="{{ route('admin.pages.programs.delete-slide') }}" class="shrink-0" x-data @submit.prevent="if(confirm('Remove this hero image?')) $el.submit()">
 @csrf
 <input type="hidden" name="image" :value="image">
 <button
 type="submit"
 class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 :bg-red-900/20"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 Remove
 </button>
 </form>
 </li>
 </template>
 </ul>

 {{-- Save Order --}}
 <form method="POST" action="{{ route('admin.pages.programs.reorder-slides') }}" x-ref="reorderForm" class="mt-4">
 @csrf
 <template x-for="(image, index) in images" :key="image">
 <input type="hidden" :name="'images[' + index + ']'" :value="image">
 </template>
 <button
 type="submit"
 x-show="reordered"
 x-transition
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 Save Order
 </button>
 </form>
 </div>
 </template>
 </div>
 </div>
 </div>

 {{-- Listing Settings --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Listing Settings</h2>
 <p class="mt-1 text-sm text-gray-500 ">Configure how programs and activities are displayed on the listing page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.programs.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="per_page" class="mb-1.5 block text-sm font-medium text-gray-700 ">Items Per Page</label>
 <input
 type="number"
 id="per_page"
 name="per_page"
 min="6"
 max="60"
 value="{{ old('per_page', config('fet.programs.per_page') ?? 12) }}"
 class="block w-40 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 <p class="mt-1 text-xs text-gray-400 ">How many programs/activities to show per page (6–60).</p>
 </div>
 <div class="flex justify-end">
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save Listing Settings
 </button>
 </div>
 </form>
 </div>
 </div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('programsPageSettings', () => ({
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
