@extends('layouts.public')

@section('title', $galleryAlbum->title . ' – Gallery')
@section('meta_description', Str::limit(strip_tags($galleryAlbum->description ?? $galleryAlbum->title), 160))

@section('content')
 <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Gallery Admin
 </a>
 </div>

 {{-- Header --}}
 <header class="mb-10">
 <div class="mb-4 flex flex-wrap items-center gap-3">
 @if ($galleryAlbum->featured)
 <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">Featured</span>
 @endif
 @if ($galleryAlbum->published_at)
 <span class="text-xs text-gray-500">Published {{ $galleryAlbum->published_at->format('F j, Y') }}</span>
 @endif
 <span class="text-xs text-gray-400">{{ $galleryAlbum->images->count() }} {{ Str::plural('image', $galleryAlbum->images->count()) }}</span>
 </div>

 <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl">
 {{ $galleryAlbum->title }}
 </h1>

 @if ($galleryAlbum->description)
 <p class="mt-4 max-w-3xl text-lg leading-relaxed text-gray-600">
 {{ $galleryAlbum->description }}
 </p>
 @endif
 </header>

 {{-- Cover Image --}}
 @if ($galleryAlbum->cover_image)
 <div class="mb-12 overflow-hidden rounded-2xl shadow-lg">
 <img src="{{ Storage::url($galleryAlbum->cover_image) }}" alt="{{ $galleryAlbum->title }}"
 class="w-full max-h-[500px] object-cover">
 </div>
 @endif

 {{-- Image Grid --}}
 @if ($galleryAlbum->images->isNotEmpty())
 <div
 x-data="galleryViewer()"
 >
 <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
 @foreach ($galleryAlbum->images as $image)
 <div class="group relative overflow-hidden rounded-xl bg-gray-100 shadow-sm ring-1 ring-gray-200 ">
 <button type="button" @click="openLightbox({{ $loop->index }})" class="block w-full cursor-pointer">
 <img src="{{ Storage::url($image->image_path) }}"
 alt="{{ $image->alt_text ?? $image->caption ?? '' }}"
 loading="lazy"
 class="h-56 w-full object-cover transition duration-300 group-hover:scale-105">
 @if ($image->caption)
 <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-4 opacity-0 transition group-hover:opacity-100">
 <p class="text-sm text-white">{{ $image->caption }}</p>
 </div>
 @endif
 </button>
 </div>
 @endforeach
 </div>

 {{-- Lightbox --}}
 <template x-teleport="body">
 <div x-show="showLightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4" style="display: none;"
 @keydown.escape="closeLightbox()"
 @keydown.left="prevImage()"
 @keydown.right="nextImage()"
 tabindex="0">
 {{-- Close --}}
 <button @click="closeLightbox()"
 class="absolute right-4 top-4 z-10 rounded-full bg-white/10 p-2 text-white backdrop-blur-sm transition hover:bg-white/20">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>

 {{-- Counter --}}
 <div class="absolute left-4 top-4 rounded-full bg-white/10 px-4 py-1.5 text-sm text-white backdrop-blur-sm">
 <span x-text="currentIndex + 1"></span> / <span x-text="images.length"></span>
 </div>

 {{-- Previous --}}
 <button @click="prevImage()" x-show="images.length > 1"
 class="absolute left-4 z-10 rounded-full bg-white/10 p-3 text-white backdrop-blur-sm transition hover:bg-white/20">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
 </svg>
 </button>

 {{-- Image --}}
 <div class="flex max-h-full max-w-full flex-col items-center">
 <img :src="images[currentIndex]?.path" :alt="images[currentIndex]?.alt_text || ''"
 class="max-h-[80vh] max-w-full rounded-lg object-contain shadow-2xl">
 <p x-show="images[currentIndex]?.caption"
 class="mt-4 text-sm text-white/80" x-text="images[currentIndex]?.caption"></p>
 </div>

 {{-- Next --}}
 <button @click="nextImage()" x-show="images.length > 1"
 class="absolute right-4 top-1/2 -translate-y-1/2 z-10 rounded-full bg-white/10 p-3 text-white backdrop-blur-sm transition hover:bg-white/20">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
 </svg>
 </button>
 </div>
 </template>
 </div>
 @else
 <div class="rounded-2xl border-2 border-dashed border-gray-300 py-20 text-center ">
 <svg class="mx-auto h-16 w-16 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 <h3 class="mt-6 text-lg font-medium text-gray-900 ">No images in this album</h3>
 <p class="mt-2 text-sm text-gray-500">Add images from the edit page.</p>
 </div>
 @endif

 {{-- Footer --}}
 <div class="mt-12 border-t border-gray-200 pt-8 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($galleryAlbum->author?->name ?? 'F', 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900 ">{{ $galleryAlbum->author?->name ?? 'FET' }}</p>
 <p class="text-xs text-gray-500 ">Gallery Curator</p>
 </div>
 </div>
 </div>
 </div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('galleryViewer', () => ({
 showLightbox: false,
 currentIndex: 0,
 images: {!! Js::from($galleryItems) !!},

 initImages(imgs) {
 this.images = imgs;
 },

 openLightbox(index) {
 this.currentIndex = index;
 this.showLightbox = true;
 document.body.style.overflow = 'hidden';
 },

 closeLightbox() {
 this.showLightbox = false;
 document.body.style.overflow = '';
 },

 prevImage() {
 this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
 },

 nextImage() {
 this.currentIndex = (this.currentIndex + 1) % this.images.length;
 },
 }));
});
</script>
@endpush
