@extends('admin.layouts.app')

@section('title', 'Add Video News')
@section('breadcrumb', 'Video News / Add')

@section('content')
<div
 x-data="videoForm()"
 x-init="init()"
 class="mx-auto max-w-4xl"
>
 {{-- Header --}}
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Add Video News</h1>
 <p class="mt-1 text-sm text-gray-500 ">Paste a YouTube link and we'll fetch the details automatically.</p>
 </div>
 <a href="{{ route('admin.video-news.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back
 </a>
 </div>

 {{-- Validation Errors --}}
 @if ($errors->any())
 <div class="mb-8 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <div class="mb-2 font-medium">Please fix the following errors:</div>
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.video-news.store') }}" @submit="saving = true">
 @csrf

 <div class="space-y-8">

 {{-- YouTube Link --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-100 ">
 <svg class="h-4 w-4 text-red-600 " fill="currentColor" viewBox="0 0 24 24">
 <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">YouTube Link</h3>
 </div>
 </div>
 <div class="px-6 py-5 space-y-4">
 <div>
 <label for="youtube_url" class="mb-1.5 block text-sm font-medium text-gray-700 ">Video URL</label>
 <div class="flex gap-3">
 <input type="url" id="youtube_url" name="youtube_url" x-model="youtubeUrl"
 @input.debounce.500ms="fetchVideoInfo()"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="https://www.youtube.com/watch?v=..." required>
 </div>
 <p class="mt-1.5 text-xs text-gray-400">Paste any YouTube video or Shorts link. Title and thumbnail are auto-fetched.</p>
 </div>

 {{-- Preview --}}
 <div x-show="youtubeId" x-transition class="overflow-hidden rounded-xl bg-gray-100 ">
 <div class="aspect-video bg-black">
 <img :src="thumbnailUrl" alt="Video thumbnail"
 class="h-full w-full object-cover">
 </div>
 <div class="px-4 py-3 flex items-center gap-3">
 <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-100 ">
 <svg class="h-4 w-4 text-red-600 " fill="currentColor" viewBox="0 0 24 24">
 <path d="M8 5v14l11-7z"/>
 </svg>
 </div>
 <div class="min-w-0 flex-1">
 <p class="truncate text-sm font-medium text-gray-900 " x-text="videoTitle || 'Untitled'"></p>
 <p class="text-xs text-gray-500 " x-text="channelName ? 'by ' + channelName : ''"></p>
 </div>
 </div>
 </div>

 <div x-show="fetching" class="flex items-center gap-2 text-sm text-gray-500">
 <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 Fetching video info...
 </div>
 </div>
 </div>

 {{-- Title & Description --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="px-6 py-5 space-y-5">
 <div>
 <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 ">Title</label>
 <input type="text" id="title" name="title" x-model="title"
 @input="generateSlug($event.target.value)"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Auto-fetched from YouTube">
 <p class="mt-1 text-xs text-gray-400">Auto-filled from YouTube. You can edit if needed.</p>
 </div>

 <div>
 <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 ">Description</label>
 <textarea id="description" name="description" rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
 placeholder="Brief description or summary of the video...">{{ old('description') }}</textarea>
 </div>

 <div>
 <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700 ">Slug</label>
 <div class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus-within:border-fet focus-within:ring-2 focus-within:ring-fet/20 ">
 <span class="shrink-0 text-gray-400">/videos/</span>
 <input type="text" id="slug" name="slug" x-model="slug"
 @input="slugManuallyEdited = true"
 class="min-w-0 flex-1 border-0 bg-transparent p-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 "
 placeholder="video-slug">
 </div>
 </div>
 </div>
 </div>

 {{-- Publishing --}}
 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 ">
 <h3 class="text-sm font-semibold text-gray-900 ">Publishing</h3>
 </div>
 <div class="px-6 py-4 space-y-5">
 <div>
 <label class="mb-2 block text-sm font-medium text-gray-700 ">Status</label>
 <div class="flex gap-2">
 @foreach ($statuses as $status)
 <label class="relative flex cursor-pointer items-center">
 <input type="radio" name="status" value="{{ $status->value }}"
 x-model="selectedStatus"
 class="peer sr-only">
 <span class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors peer-checked:border-fet peer-checked:bg-fet peer-checked:text-white :bg-fet :text-white">
 {{ $status->label() }}
 </span>
 </label>
 @endforeach
 </div>
 </div>

 <div>
 <label for="published_at" class="mb-1.5 block text-sm font-medium text-gray-700 ">Published At</label>
 <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at') }}"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>

 <div class="flex items-center gap-3">
 <input type="checkbox" id="featured" name="featured" value="1" @checked(old('featured'))
 class="rounded border-gray-300 text-fet focus:ring-fet/30">
 <label for="featured" class="text-sm text-gray-700 ">Featured</label>
 </div>
 </div>
 </div>
 </div>

 {{-- Footer --}}
 <div class="sticky bottom-6 z-20 mt-6">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <a href="{{ route('admin.video-news.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
 <button type="submit" :disabled="saving"
 class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:cursor-not-allowed disabled:opacity-60">
 <svg x-show="!saving" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
 </svg>
 <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
 </svg>
 <span x-show="!saving">Add Video</span>
 <span x-show="saving">Adding...</span>
 </button>
 </div>
 </div>
 </form>
</div>
@endsection

@push('styles')
<style>
[x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('videoForm', () => ({
 youtubeUrl: '{{ old('youtube_url', '') }}',
 youtubeId: '',
 thumbnailUrl: '',
 videoTitle: '',
 channelName: '',
 title: '{{ old('title', '') }}',
 slug: '{{ old('slug', '') }}',
 selectedStatus: '{{ old('status', 'draft') }}',
 saving: false,
 slugManuallyEdited: false,
 fetching: false,
 fetchTimeout: null,

 init() {
 this.$watch('title', (val) => {
 if (!this.slugManuallyEdited) {
 this.slug = this.slugify(val);
 }
 });
 if (this.youtubeUrl) {
 this.fetchVideoInfo();
 }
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

 extractYoutubeId(url) {
 const match = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
 return match ? match[1] : null;
 },

 async fetchVideoInfo() {
 const id = this.extractYoutubeId(this.youtubeUrl);
 if (!id) {
 this.youtubeId = '';
 this.thumbnailUrl = '';
 this.videoTitle = '';
 this.channelName = '';
 return;
 }

 this.youtubeId = id;
 this.thumbnailUrl = 'https://img.youtube.com/vi/' + id + '/hqdefault.jpg';

 if (this.fetchTimeout) clearTimeout(this.fetchTimeout);
 this.fetchTimeout = setTimeout(async () => {
 this.fetching = true;
 try {
 const response = await fetch('https://www.youtube.com/oembed?url=' + encodeURIComponent(this.youtubeUrl) + '&format=json');
 if (response.ok) {
 const data = await response.json();
 this.videoTitle = data.title || '';
 this.channelName = data.author_name || '';
 if (!this.title && data.title) {
 this.title = data.title;
 }
 }
 } catch (e) {
 console.warn('Failed to fetch video info:', e);
 } finally {
 this.fetching = false;
 }
 }, 500);
 },
 }));
});
</script>
@endpush
