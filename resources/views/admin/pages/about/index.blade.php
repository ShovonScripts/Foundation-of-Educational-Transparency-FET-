@extends('admin.layouts.app')

@section('title', 'About Page Settings')
@section('breadcrumb', 'About Page Settings')

@section('content')
 <div
 x-data="aboutPageSettings()"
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
 <p class="mt-1 text-sm text-gray-500 ">Manage the hero section title and subtitle for the About page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.about.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="hero_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Hero Title</label>
 <input
 type="text"
 id="hero_title"
 name="hero_title"
 value="{{ old('hero_title', config('fet.about.hero_title') ?? 'About FET') }}"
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
 >{{ old('hero_subtitle', config('fet.about.hero_subtitle') ?? 'Learn more about the Foundation of Educational Transparency, our mission, and vision.') }}</textarea>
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

 {{-- Overview Section --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Overview Section</h2>
 <p class="mt-1 text-sm text-gray-500 ">Manage the "Who We Are" overview content.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.about.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="overview_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Overview Title</label>
 <input
 type="text"
 id="overview_title"
 name="overview_title"
 value="{{ old('overview_title', config('fet.about.overview_title') ?? 'A Movement Born in 2021') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="overview_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Overview Description</label>
 <textarea
 id="overview_description"
 name="overview_description"
 rows="5"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >{{ old('overview_description', config('fet.about.overview_description') ?? "Founded in 2021, the Foundation of Educational Transparency (FET) began with a simple yet powerful idea — to make education not just a privilege, but a path toward a more transparent and humane society.\n\nWhat started as a small volunteer-driven initiative to promote reading and moral development has now evolved into a national movement for educational reform, cultural awareness, and skill empowerment.\n\nOver the years, FET has brought together educators, youth leaders, and social workers who share one vision — to nurture knowledge, ethics, and empathy as the foundation of national progress.") }}</textarea>
 </div>
 <div class="flex justify-end">
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save Overview
 </button>
 </div>
 </form>
 </div>

 {{-- Overview Image --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Overview Image</h2>
 <p class="mt-1 text-sm text-gray-500 ">The image shown beside the "Who We Are" overview text on the About page.</p>
 </div>
 </div>
 <div class="p-6 space-y-6">
 @php
 $overviewImage = config('fet.about.overview_image');
 $overviewImageUrl = $overviewImage
 ? (str_starts_with($overviewImage, 'http') ? $overviewImage : Storage::disk('public')->url($overviewImage))
 : null;
 @endphp

 <div x-data="{ preview: {{ $overviewImageUrl ? "'{$overviewImageUrl}'" : 'null' }} }" class="space-y-4">
 {{-- Preview --}}
 <template x-if="preview">
 <div class="relative inline-block">
 <img :src="preview" alt="Overview preview" class="h-48 w-full max-w-md rounded-xl object-cover ring-1 ring-gray-200 ">
 </div>
 </template>

 <div x-show="!preview" class="flex h-48 w-full max-w-md items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 ">
 <div class="text-center">
 <svg class="mx-auto h-8 w-8 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 <p class="mt-2 text-sm text-gray-400 ">No overview image yet.</p>
 </div>
 </div>

 {{-- Actions --}}
 <div class="flex flex-wrap items-center gap-3">
 <form method="POST" action="{{ route('admin.pages.about.upload-overview-image') }}" enctype="multipart/form-data" class="flex items-end gap-3">
 @csrf
 <div>
 <label class="mb-1.5 block text-sm font-medium text-gray-700 ">Upload New Image</label>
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
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
 </svg>
 Upload
 </button>
 </form>

 @if($overviewImage)
 <form method="POST" action="{{ route('admin.pages.about.delete-overview-image') }}" x-data @submit.prevent="if(confirm('Remove this overview image?')) $el.submit()">
 @csrf
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition-colors hover:bg-red-100"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 Remove
 </button>
 </form>
 @endif
 </div>

 <p class="text-xs text-gray-400 ">Recommended: 4:3 ratio (e.g. 1200x900px).</p>
 </div>
 </div>
 </div>

 {{-- Mission & Vision Section --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Mission & Vision</h2>
 <p class="mt-1 text-sm text-gray-500 ">Manage the mission and vision content for the About sub-pages.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.about.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="mission_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Mission Section Title</label>
 <input
 type="text"
 id="mission_title"
 name="mission_title"
 value="{{ old('mission_title', config('fet.about.mission_title') ?? 'Our Mission') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="mission_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Mission Description</label>
 <textarea
 id="mission_description"
 name="mission_description"
 rows="4"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >{{ old('mission_description', config('fet.about.mission_description') ?? 'To promote educational transparency through research, advocacy, and community engagement across Bangladesh. We believe that transparent education systems create accountable institutions, empowered citizens, and a brighter future for all.') }}</textarea>
 </div>
 <div>
 <label for="vision_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Vision Section Title</label>
 <input
 type="text"
 id="vision_title"
 name="vision_title"
 value="{{ old('vision_title', config('fet.about.vision_title') ?? 'Our Vision') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="vision_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Vision Description</label>
 <textarea
 id="vision_description"
 name="vision_description"
 rows="4"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >{{ old('vision_description', config('fet.about.vision_description') ?? 'A transparent and equitable education system that empowers every citizen of Bangladesh. We envision a nation where every student has access to quality education, every educator is supported, and every institution is accountable.') }}</textarea>
 </div>
 <div class="flex justify-end">
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save Mission & Vision
 </button>
 </div>
 </form>
 </div>

 {{-- Hero Background Images --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Hero Background Images</h2>
 <p class="mt-1 text-sm text-gray-500 ">Upload multiple images for the About page hero slideshow. Drag to reorder. Recommended: 1920x1080px.</p>
 </div>
 </div>

 <div class="p-6 space-y-6">
 {{-- Upload Form --}}
 <form
 method="POST"
 action="{{ route('admin.pages.about.upload-slide') }}"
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

 <ul class="space-y-3" x-sort="images" x-sort:group="about-hero">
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
 <p class="truncate text-sm font-medium text-gray-900 " x-text="image.replace('settings/about/hero/', '')"></p>
 <p class="text-xs text-gray-400 " x-text="`Slide ${index + 1}`"></p>
 </div>

 {{-- Delete --}}
 <form method="POST" action="{{ route('admin.pages.about.delete-slide') }}" class="shrink-0" x-data @submit.prevent="if(confirm('Remove this hero image?')) $el.submit()">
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
 <form method="POST" action="{{ route('admin.pages.about.reorder-slides') }}" x-ref="reorderForm" class="mt-4">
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

 {{-- CTA Section --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Call to Action</h2>
 <p class="mt-1 text-sm text-gray-500 ">Manage the call-to-action section at the bottom of About pages.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.about.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="cta_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">CTA Title</label>
 <input
 type="text"
 id="cta_title"
 name="cta_title"
 value="{{ old('cta_title', config('fet.about.cta_title') ?? 'Join Our Mission') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 </div>
 <div>
 <label for="cta_description" class="mb-1.5 block text-sm font-medium text-gray-700 ">CTA Description</label>
 <textarea
 id="cta_description"
 name="cta_description"
 rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >{{ old('cta_description', config('fet.about.cta_description') ?? 'Be part of the change. Together, we can transform education in Bangladesh.') }}</textarea>
 </div>
 <div class="flex justify-end">
 <button
 type="submit"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 Save CTA
 </button>
 </div>
 </form>
 </div>
 </div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('aboutPageSettings', () => ({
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
