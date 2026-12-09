@props([
 'fieldName' => 'image',
 'currentImage' => null,
 'label' => 'Image',
 'removeField' => null,
])

@php
 $currentUrl = $currentImage ? (str_starts_with($currentImage, 'http') ? $currentImage : Storage::url($currentImage)) : null;
@endphp

<div
 x-data="imageUpload({
 fieldName: '{{ $fieldName }}',
 currentImage: '{{ $currentUrl }}',
 currentPath: '{{ $currentImage }}',
 })"
 class="space-y-3"
>
 {{-- Preview --}}
 <template x-if="preview">
 <div class="relative">
 <img :src="preview" alt="Image preview" class="h-40 w-full rounded-lg object-cover ring-1 ring-gray-200 ">
 <button type="button" @click="removeImage()"
 class="absolute right-2 top-2 rounded-full bg-white/90 p-1.5 text-gray-600 shadow-sm hover:bg-red-50 hover:text-red-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>
 <div class="absolute bottom-2 left-2">
 <span class="inline-flex items-center gap-1 rounded-md bg-white/90 px-2 py-1 text-xs font-medium text-gray-600 shadow-sm " x-text="sourceLabel"></span>
 </div>
 </div>
 </template>

 {{-- Empty state --}}
 <div x-show="!preview"
 class="flex h-40 cursor-pointer items-center justify-center rounded-lg border-2 border-dashed border-gray-300 transition-colors hover:border-fet :border-fet">
 <div class="text-center">
 <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 <p class="mt-2 text-sm text-gray-500">Click to add an image</p>
 </div>
 </div>

 {{-- Source tabs --}}
 <div class="flex gap-1 rounded-lg border border-gray-200 bg-gray-50 p-0.5 " x-show="!preview">
 <button type="button" @click="activateTab('upload')"
 class="flex-1 rounded-md px-3 py-2 text-xs font-medium transition-all"
 :class="activeTab === 'upload' ? 'bg-white text-fet shadow-sm ' : 'text-gray-500 hover:text-gray-700 :text-gray-200'">
 <svg class="mx-auto h-4 w-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
 </svg>
 Upload File
 </button>
 <button type="button" @click="activateTab('link')"
 class="flex-1 rounded-md px-3 py-2 text-xs font-medium transition-all"
 :class="activeTab === 'link' ? 'bg-white text-fet shadow-sm ' : 'text-gray-500 hover:text-gray-700 :text-gray-200'">
 <svg class="mx-auto h-4 w-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 Image Link
 </button>
 </div>

 {{-- Tab: Upload File --}}
 <div x-show="activeTab === 'upload' && !preview" x-cloak class="space-y-2">
 <input type="file" name="{{ $fieldName }}" x-ref="fileInput" @change="handleFileSelect($event)" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
 class="block w-full text-base text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-fet/10 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-fet hover:file:bg-fet/20">
 <p class="text-xs text-gray-400">Upload an image from your computer. Supported: JPG, PNG, WebP, GIF.</p>
 </div>

 {{-- Tab: Image Link --}}
 <div x-show="activeTab === 'link' && !preview" x-cloak class="space-y-2">
 <div class="flex gap-2">
 <input type="url" x-model="linkUrl" @keydown.enter.prevent="applyLink()"
 placeholder="https://example.com/image.jpg"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20">
 <button type="button" @click="applyLink()" :disabled="!linkUrl"
 class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-fet px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40 disabled:opacity-50 disabled:cursor-not-allowed">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
 </svg>
 Apply
 </button>
 </div>
 <p class="text-xs text-gray-400">Paste an external image URL.</p>
 </div>

 {{-- Hidden input for the path/URL --}}
 <input type="hidden" name="{{ $fieldName }}" :value="value" :disabled="hasLocalFile">

 @if ($removeField)
 <input type="hidden" name="{{ $removeField }}" :value="removeRequested ? '1' : '0'">
 @endif
</div>

@pushOnce('scripts')
<script nonce="{{ $cspNonce }}">
(() => {
 const registerImageUpload = () => {
 if (!window.Alpine || window.__fetImageUploadRegistered) return;
 window.__fetImageUploadRegistered = true;
 window.Alpine.data('imageUpload', (config) => ({
 fieldName: config.fieldName,
 value: config.currentPath || '',
 preview: config.currentImage || null,
 removeRequested: false,
 hasLocalFile: false,
 activeTab: 'upload',
 sourceLabel: '',

 linkUrl: '',

 init() {
 if (this.value) {
 this.sourceLabel = this.value.startsWith('http') ? 'External Link' : 'Uploaded File';
 }
 },

 activateTab(tab) {
 this.activeTab = tab;
 },

 handleFileSelect(event) {
 const file = event.target.files?.[0];
 if (!file) return;
 this.hasLocalFile = true;
 this.removeRequested = false;
 this.value = '';
 this.preview = URL.createObjectURL(file);
 this.sourceLabel = file.name;
 },

 applyLink() {
 if (!this.linkUrl) return;
 if (this.$refs.fileInput) this.$refs.fileInput.value = '';
 this.hasLocalFile = false;
 this.removeRequested = false;
 this.value = this.linkUrl;
 this.preview = this.linkUrl;
 this.sourceLabel = 'External Link';
 },

 removeImage() {
 if (this.$refs.fileInput) this.$refs.fileInput.value = '';
 this.hasLocalFile = false;
 this.value = '';
 this.preview = null;
 this.removeRequested = true;
 this.sourceLabel = '';
 },
 }));
 };
 if (window.Alpine) registerImageUpload();
 document.addEventListener('alpine:init', registerImageUpload);
})();
</script>
@endPushOnce
