@extends('admin.layouts.app')

@section('title', 'Events Page Settings')
@section('breadcrumb', 'Events Page Settings')

@section('content')
 <div
 x-data="eventsPageSettings()"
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
 <p class="mt-1 text-sm text-gray-500 ">Manage the hero section title and subtitle for the Events listing page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.events.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="hero_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Hero Title</label>
 <input
 type="text"
 id="hero_title"
 name="hero_title"
 value="{{ old('hero_title', config('fet.events.hero_title') ?? 'Events') }}"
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
 >{{ old('hero_subtitle', config('fet.events.hero_subtitle') ?? 'Stay updated with our upcoming events, workshops, and community gatherings.') }}</textarea>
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
 <p class="mt-1 text-sm text-gray-500 ">Manage the events listing section heading.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.events.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="section_title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Section Title</label>
 <input type="text" id="section_title" name="section_title" value="{{ old('section_title', config('fet.events.section_title') ?? 'Upcoming Events') }}" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">
 </div>
 <div>
 <label for="section_subtitle" class="mb-1.5 block text-sm font-medium text-gray-700 ">Section Subtitle</label>
 <textarea id="section_subtitle" name="section_subtitle" rows="2" class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet">{{ old('section_subtitle', config('fet.events.section_subtitle') ?? 'Join us in our mission to promote educational transparency.') }}</textarea>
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
 @include('admin.pages.media._hero_images', [
 'uploadRoute' => 'admin.pages.events.upload-slide',
 'deleteRoute' => 'admin.pages.events.delete-slide',
 'reorderRoute' => 'admin.pages.events.reorder-slides',
 'sortGroup' => 'events-hero',
 'imagePrefix' => 'settings/events/hero/',
 ])

 {{-- Listing Settings --}}
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Listing Settings</h2>
 <p class="mt-1 text-sm text-gray-500 ">Configure how events are displayed on the listing page.</p>
 </div>
 </div>
 <form method="POST" action="{{ route('admin.pages.events.update') }}" class="p-6 space-y-6">
 @csrf
 <div>
 <label for="per_page" class="mb-1.5 block text-sm font-medium text-gray-700 ">Events Per Page</label>
 <input
 type="number"
 id="per_page"
 name="per_page"
 min="3"
 max="60"
 value="{{ old('per_page', config('fet.events.per_page') ?? 9) }}"
 class="block w-40 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 >
 <p class="mt-1 text-xs text-gray-400 ">How many events to show per page (3–60).</p>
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
 Alpine.data('eventsPageSettings', () => ({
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
