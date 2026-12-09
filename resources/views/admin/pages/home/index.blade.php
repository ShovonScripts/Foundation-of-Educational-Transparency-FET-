@extends('admin.layouts.app')

@section('title', 'Home Page Settings')
@section('breadcrumb', 'Pages / Home')

@section('content')
<div x-data="homePageSettings()" x-init="init()" class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-fet/10 text-fet shadow-sm">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Home Page</h1>
                <p class="mt-1 text-sm text-gray-500">Manage the hero section, slideshow backgrounds, popup advertisement, and section visibility.</p>
            </div>
        </div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:border-gray-400 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-fet/30">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            View Homepage
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm text-emerald-700" role="alert">
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
        <button @click="show = false" class="ml-auto text-emerald-600 hover:text-emerald-700" aria-label="Dismiss">&times;</button>
    </div>
    @endif

    @if (isset($errors) && $errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        <div class="mb-2 flex items-center gap-2 font-medium">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            Please fix the following errors:
        </div>
        <ul class="list-disc space-y-1 pl-6">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- ─────────── HERO CONTENT ─────────── --}}
    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-semibold text-gray-900">Hero Content</h2>
                <p class="mt-0.5 text-sm text-gray-500">Title, subtitle, and slideshow interval for the homepage hero.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pages.home.update') }}" class="px-6 py-6">
            @csrf
            <div class="space-y-5">
                <div>
                    <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700">Hero Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', config('fet.homepage.hero_title') ?? 'Promoting Educational Transparency in Bangladesh') }}"
                        class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 shadow-sm transition-colors placeholder:text-gray-400 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20"
                    >
                    <p class="mt-1.5 text-xs text-gray-400">The main heading displayed in the hero section.</p>
                </div>

                <div>
                    <label for="subtitle" class="mb-1.5 block text-sm font-medium text-gray-700">Hero Subtitle</label>
                    <textarea
                        id="subtitle"
                        name="subtitle"
                        rows="3"
                        class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 shadow-sm transition-colors placeholder:text-gray-400 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20"
                    >{{ old('subtitle', config('fet.homepage.hero_subtitle') ?? 'Through research, advocacy, and community engagement, we are building a transparent and equitable education system for every citizen.') }}</textarea>
                    <p class="mt-1.5 text-xs text-gray-400">The supporting text shown below the title.</p>
                </div>

                <div class="max-w-xs">
                    <label for="interval" class="mb-1.5 block text-sm font-medium text-gray-700">Slideshow Interval</label>
                    <div class="relative">
                        <input
                            type="number"
                            id="interval"
                            name="interval"
                            min="3"
                            max="60"
                            value="{{ old('interval', config('fet.homepage.hero_interval') ?? 6) }}"
                            class="block w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-4 pr-14 text-base text-gray-900 shadow-sm transition-colors focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20"
                        >
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-400">seconds</span>
                    </div>
                    <p class="mt-1.5 text-xs text-gray-400">How long each background image stays visible (3–60).</p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end border-t border-gray-100 pt-5">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Save Hero Content
                </button>
            </div>
        </form>
    </section>

    {{-- ─────────── HERO IMAGES ─────────── --}}
    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-semibold text-gray-900">Hero Background Images</h2>
                <p class="mt-0.5 text-sm text-gray-500">Upload, reorder, and remove slideshow backgrounds.</p>
            </div>
            <span class="ml-auto rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600" x-text="`${images.length} image${images.length === 1 ? '' : 's'}`"></span>
        </div>

        <div class="px-6 py-6">
            {{-- Upload dropzone --}}
            <form
                method="POST"
                action="{{ route('admin.pages.home.upload-slide') }}"
                enctype="multipart/form-data"
            >
                @csrf
                <label class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50/60 px-6 py-10 text-center transition-colors hover:border-fet/50 hover:bg-fet/5">
                    <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-400 shadow-sm transition group-hover:text-fet">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v8m0 0l-2-2m2 2l2-2"/>
                        </svg>
                    </span>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-fet">Click to upload an image</span>
                    <span class="mt-1 text-xs text-gray-400">PNG, JPG or WebP — recommended 1920×1080</span>
                    <input
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                        @change="heroPreview = null; heroFile = $event.target.files[0]"
                        required
                    >
                </label>
                <div class="mt-4 flex items-center justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Upload Image
                    </button>
                </div>
            </form>

            {{-- Gallery --}}
            <template x-if="images.length === 0">
                <div class="mt-6 flex flex-col items-center justify-center rounded-xl border border-gray-100 bg-gray-50/60 py-12">
                    <svg class="mb-3 h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm text-gray-400">No hero images yet. Upload one above.</p>
                </div>
            </template>

            <template x-if="images.length > 0">
                <div class="mt-6">
                    <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="(image, index) in images" :key="image">
                            <li
                                draggable="true"
                                @dragstart="onDragStart(index)"
                                @dragenter.prevent="onDragEnter(index)"
                                @dragend="onDragEnd"
                                @dragover.prevent
                                class="group relative overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition-all"
                                :class="{ 'opacity-50 ring-2 ring-fet': dragging }"
                            >
                                {{-- Thumbnail --}}
                                <div class="aspect-video w-full overflow-hidden bg-gray-100">
                                    <img :src="imageUrl(image)" alt="" class="h-full w-full object-cover" loading="lazy">
                                </div>

                                {{-- Slide number badge --}}
                                <span class="absolute left-2.5 top-2.5 rounded-full bg-black/50 px-2.5 py-0.5 text-[11px] font-semibold text-white backdrop-blur-sm" x-text="`#${index + 1}`"></span>

                                {{-- Drag handle --}}
                                <span class="absolute right-2.5 top-2.5 flex h-8 w-8 cursor-grab items-center justify-center rounded-lg bg-black/40 text-white opacity-0 backdrop-blur-sm transition group-hover:opacity-100" title="Drag to reorder">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 6h2v2H8V6zm6 0h2v2h-2V6zM8 11h2v2H8v-2zm6 0h2v2h-2v-2zm-6 5h2v2H8v-2zm6 0h2v2h-2v-2z"/>
                                    </svg>
                                </span>

                                {{-- Footer --}}
                                <div class="flex items-center justify-between gap-2 px-3.5 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-medium text-gray-700" x-text="image.split('/').pop()"></p>
                                        <p class="text-[11px] text-gray-400" x-text="`Slide ${index + 1}`"></p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-1">
                                        <button
                                            type="button"
                                            @click="moveImage(index, -1)"
                                            :disabled="index === 0"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 disabled:cursor-not-allowed disabled:opacity-40"
                                            title="Move up"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                                        </button>
                                        <button
                                            type="button"
                                            @click="moveImage(index, 1)"
                                            :disabled="index === images.length - 1"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 disabled:cursor-not-allowed disabled:opacity-40"
                                            title="Move down"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.pages.home.delete-slide') }}" x-data @submit.prevent="if(confirm('Remove this hero image?')) $el.submit()">
                                            @csrf
                                            <input type="hidden" name="image" :value="image">
                                            <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-red-50 hover:text-red-600" title="Remove">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>

                    {{-- Save order --}}
                    <div class="mt-5 flex items-center justify-end border-t border-gray-100 pt-5">
                        <form method="POST" action="{{ route('admin.pages.home.reorder-slides') }}" class="inline">
                            @csrf
                            <template x-for="(image, index) in images" :key="image">
                                <input type="hidden" :name="'images[' + index + ']'" :value="image">
                            </template>
                            <button
                                type="submit"
                                x-show="reordered"
                                x-transition
                                class="inline-flex items-center gap-2 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Save Order
                            </button>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- ─────────── POPUP AD ─────────── --}}
    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="flex flex-wrap items-center gap-4 border-b border-gray-100 px-6 py-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fet-accent/10 text-fet-accent">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 15l-3 3m0 0l-3 3m3-3l3-3m-3 3l6-6m2-2l3-3m0 0l-3-3m3 3l-3 3m3-3l-3 3m-2 2l3-3"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-semibold text-gray-900">Popup Advertisement</h2>
                <p class="mt-0.5 text-sm text-gray-500">Shown when visitors open the homepage.</p>
            </div>
            <span
                class="ml-auto inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold"
                :class="popupEnabled ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500'"
                x-text="popupEnabled ? 'Active' : 'Inactive'"
            ></span>
        </div>

        <form method="POST" action="{{ route('admin.pages.home.update') }}" enctype="multipart/form-data" class="px-6 py-6">
            @csrf

            {{-- Enable toggle --}}
            <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50/60 px-5 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-gray-400 shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Enable Popup Ad</p>
                        <p class="text-xs text-gray-400">Shows the ad on every homepage visit.</p>
                    </div>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="hidden" name="popup_enabled" value="0">
                    <input
                        type="checkbox"
                        name="popup_enabled"
                        value="1"
                        x-model="popupEnabled"
                        @checked((bool) config('fet.popup.enabled', false))
                        class="peer sr-only"
                    >
                    <div class="h-7 w-12 rounded-full border border-gray-300 bg-gray-200 transition-colors after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:border-fet peer-checked:bg-fet peer-checked:after:translate-x-5 peer-focus:ring-2 peer-focus:ring-fet/30"></div>
                </label>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-5">
                {{-- Image upload / preview --}}
                <div class="lg:col-span-2">
                    @php $popupImage = config('fet.popup.image'); @endphp
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Popup Image</label>
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                        <div class="relative aspect-video w-full bg-gray-100">
                            @if($popupImage)
                            <img src="{{ str_starts_with($popupImage, 'http') ? $popupImage : Storage::url($popupImage) }}" alt="Popup preview"
                                x-show="!popupPreview" class="h-full w-full object-cover">
                            @endif
                            <img :src="popupPreview" alt="New preview" x-show="popupPreview" class="h-full w-full object-cover">
                            @if(!$popupImage)
                            <div class="flex h-full w-full flex-col items-center justify-center text-gray-300" x-show="!popupPreview">
                                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="mt-2 text-xs">No image</span>
                            </div>
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-fet transition hover:text-fet-dark">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $popupImage ? 'Change image' : 'Upload image' }}
                                <input type="file" name="popup_image" accept="image/png,image/jpg,image/jpeg,image/webp" class="sr-only" @change="previewPopup($event)">
                            </label>
                            @if($popupImage)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 text-sm font-medium text-red-600 transition hover:text-red-800">
                                <input type="checkbox" name="popup_remove_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                Remove
                            </label>
                            @endif
                        </div>
                    </div>
                    <p class="mt-1.5 text-xs text-gray-400">Recommended: 1280×720 for the 16:9 layout.</p>
                </div>

                {{-- Fields --}}
                <div class="space-y-5 lg:col-span-3">
                    <div>
                        <label for="popup_url" class="mb-1.5 block text-sm font-medium text-gray-700">Link URL <span class="text-gray-400">(optional)</span></label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            <input
                                type="url"
                                id="popup_url"
                                name="popup_url"
                                value="{{ old('popup_url', config('fet.popup.url')) }}"
                                placeholder="https://example.com"
                                class="block w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base text-gray-900 shadow-sm transition-colors placeholder:text-gray-400 focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20"
                            >
                        </div>
                        <p class="mt-1.5 text-xs text-gray-400">Opens in a new tab when the ad is clicked. Leave empty for no link.</p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Popup Size</label>
                        <div class="grid grid-cols-2 gap-1 rounded-xl bg-gray-100 p-1">
                            <label>
                                <input type="radio" name="popup_size" value="wide" x-model="popupSize" @checked((config('fet.popup.size') ?? 'wide') === 'wide') class="peer sr-only">
                                <span class="block cursor-pointer rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition peer-checked:bg-white peer-checked:text-fet peer-checked:shadow-sm">Widescreen · 16:9</span>
                            </label>
                            <label>
                                <input type="radio" name="popup_size" value="natural" x-model="popupSize" @checked((config('fet.popup.size') ?? 'wide') === 'natural') class="peer sr-only">
                                <span class="block cursor-pointer rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition peer-checked:bg-white peer-checked:text-fet peer-checked:shadow-sm">Original size</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="popup_delay" class="mb-1.5 block text-sm font-medium text-gray-700">Delay Before Showing</label>
                            <div class="relative">
                                <input type="number" id="popup_delay" name="popup_delay" min="0" max="60" value="{{ old('popup_delay', config('fet.popup.delay', 0)) }}"
                                    class="block w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-4 pr-14 text-base text-gray-900 shadow-sm transition-colors focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20">
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-400">sec</span>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-400">Wait before the popup appears.</p>
                        </div>
                        <div>
                            <label for="popup_auto_close" class="mb-1.5 block text-sm font-medium text-gray-700">Auto-Close After</label>
                            <div class="relative">
                                <input type="number" id="popup_auto_close" name="popup_auto_close" min="0" max="120" value="{{ old('popup_auto_close', config('fet.popup.auto_close', 10)) }}"
                                    class="block w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-4 pr-14 text-base text-gray-900 shadow-sm transition-colors focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20">
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-400">sec</span>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-400">0 = stays open until closed.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end border-t border-gray-100 pt-5">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Save Popup Ad
                </button>
            </div>
        </form>
    </section>

    {{-- ─────────── SECTION VISIBILITY ─────────── --}}
    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-semibold text-gray-900">Section Visibility</h2>
                <p class="mt-0.5 text-sm text-gray-500">Choose which sections appear on the homepage.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pages.home.update') }}" class="px-6 py-6">
            @csrf
            @php
                $sections = [
                    'show_hero' => ['Hero', 'Main banner at the top.'],
                    'show_impact' => ['Impact Statistics', 'Numbers band below the media logos.'],
                    'show_mission' => ['Mission', 'Pillar-based mission statement.'],
                    'show_core_values' => ['Core Values', 'Four foundational principles.'],
                    'show_programs' => ['Programs', 'Featured programs grid.'],
                    'show_events' => ['Upcoming Events', 'Next events with date cards.'],
                    'show_news_media' => ['News & Media', 'FET news and press coverage.'],
                    'show_pen_articles' => ['PEN Articles', 'PEN initiative editorial layout.'],
                    'show_pen_feed' => ['PEN Feed', 'Community discussion posts.'],
                    'show_blog' => ['Blog', 'Latest blog posts.'],
                    'show_books' => ['Books & Publications', 'Publication carousel.'],
                    'show_gallery' => ['Gallery', 'Photo gallery masonry.'],
                    'show_resources' => ['Resources', 'Downloadable documents.'],
                    'show_testimonials' => ['Testimonials', 'Community quote cards.'],
                    'show_partners' => ['Partners & Collaborators', 'Partner and collaborator logos.'],
                ];
            @endphp
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach($sections as $key => [$label, $description])
                <div class="flex items-start justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50/60 px-4 py-3.5">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800">{{ $label }}</p>
                        <p class="mt-0.5 text-xs text-gray-400">{{ $description }}</p>
                    </div>
                    <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                        <input type="hidden" name="{{ $key }}" value="0">
                        <input
                            type="checkbox"
                            name="{{ $key }}"
                            value="1"
                            @checked((bool) config('fet.homepage.' . $key, true))
                            class="peer sr-only"
                        >
                        <div class="h-7 w-12 rounded-full border border-gray-300 bg-gray-200 transition-colors after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:border-fet peer-checked:bg-fet peer-checked:after:translate-x-5 peer-focus:ring-2 peer-focus:ring-fet/30"></div>
                    </label>
                </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-end border-t border-gray-100 pt-5">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Save Section Visibility
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
    Alpine.data('homePageSettings', () => ({
        images: @json($heroImages),
        originalOrder: [],
        reordered: false,
        dragging: false,
        dragIndex: null,
        heroFile: null,
        heroPreview: null,
        popupPreview: null,
        popupEnabled: @json((bool) config('fet.popup.enabled', false)),
        popupSize: @json(config('fet.popup.size', 'wide')),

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

        onDragStart(index) {
            this.dragIndex = index;
            this.dragging = true;
        },
        onDragEnter(index) {
            if (this.dragIndex === null || this.dragIndex === index) return;
            const [moved] = this.images.splice(this.dragIndex, 1);
            this.images.splice(index, 0, moved);
            this.dragIndex = index;
        },
        onDragEnd() {
            this.dragIndex = null;
            this.dragging = false;
        },
        moveImage(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.images.length) return;
            const [moved] = this.images.splice(index, 1);
            this.images.splice(target, 0, moved);
        },

        previewPopup(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.popupPreview = e.target.result; };
            reader.readAsDataURL(file);
        },
    }));
});
</script>
@endpush
