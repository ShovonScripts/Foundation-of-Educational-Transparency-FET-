@props([
 'type' => 'link',
])

<div x-data="fetEditorModal('{{ $type }}')"
 x-show="open"
 x-cloak
 @keydown.escape.window="close()"
 class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
 role="dialog"
 aria-modal="true">

 {{-- Overlay --}}
 <div x-show="open"
 x-transition:enter="ease-out duration-200"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="ease-in duration-150"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="fixed inset-0 bg-black/40 backdrop-blur-sm"
 @click="close()"
 aria-hidden="true">
 </div>

 {{-- Panel --}}
 <div x-show="open"
 x-transition:enter="ease-out duration-200"
 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
 x-transition:leave="ease-in duration-150"
 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
 x-transition:leave-end="opacity-0 scale-95 translate-y-4"
 class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl ">

 {{-- Header --}}
 <div class="flex items-center justify-between mb-5">
 <h3 class="text-lg font-semibold text-gray-900 " x-text="title"></h3>
 <button type="button"
 @click="close()"
 class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 :bg-gray-700 :text-gray-300 transition-colors"
 aria-label="Close modal">
 <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
 </button>
 </div>

 {{-- Link Form --}}
 <template x-if="type === 'link'">
 <form @submit.prevent="confirm()" class="space-y-4">
 <div>
 <label class="block text-sm font-medium text-gray-700 mb-1">URL</label>
 <input type="url"
 x-model="form.url"
 class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-base text-gray-900 placeholder-gray-400 bg-white focus:border-fet focus:ring-2 focus:ring-fet/20 transition-all"
 placeholder="https://"
 required>
 </div>
 <div>
 <label class="block text-sm font-medium text-gray-700 mb-1">Text</label>
 <input type="text"
 x-model="form.text"
 class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-base text-gray-900 placeholder-gray-400 bg-white focus:border-fet focus:ring-2 focus:ring-fet/20 transition-all"
 placeholder="Link text">
 </div>
 <label class="flex items-center gap-2.5 cursor-pointer">
 <input type="checkbox"
 x-model="form.newTab"
 class="rounded-lg border-gray-300 text-fet focus:ring-fet/30 ">
 <span class="text-sm text-gray-700 ">Open in new tab</span>
 </label>
 <div class="flex items-center justify-between pt-2">
 <button type="button"
 x-show="showRemove"
 @click="remove()"
 class="text-sm text-red-600 hover:text-red-700 :text-red-300 transition-colors">
 Remove link
 </button>
 <div class="flex items-center gap-2 ml-auto">
 <button type="button"
 @click="close()"
 class="rounded-xl px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 :bg-gray-700 transition-colors">
 Cancel
 </button>
 <button type="submit"
 class="rounded-xl bg-fet px-4 py-2 text-sm font-semibold text-white hover:bg-fet-dark shadow-sm transition-all">
 Apply
 </button>
 </div>
 </div>
 </form>
 </template>

 {{-- Table Grid --}}
 <template x-if="type === 'table'">
 <div class="space-y-4">
 <div class="flex items-center gap-3 mb-4">
 <div>
 <label class="block text-xs font-medium text-gray-500 mb-1">Rows</label>
 <input type="number"
 x-model.number="table.rows"
 min="1" max="10"
 class="w-20 rounded-lg border border-gray-200 px-3 py-2 text-base text-center ">
 </div>
 <span class="text-gray-400 mt-5">&times;</span>
 <div>
 <label class="block text-xs font-medium text-gray-500 mb-1">Columns</label>
 <input type="number"
 x-model.number="table.cols"
 min="1" max="10"
 class="w-20 rounded-lg border border-gray-200 px-3 py-2 text-base text-center ">
 </div>
 </div>
 <div class="flex items-center justify-end gap-2 pt-2">
 <button type="button"
 @click="close()"
 class="rounded-xl px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 :bg-gray-700 transition-colors">
 Cancel
 </button>
 <button type="button"
 @click="confirm()"
 class="rounded-xl bg-fet px-4 py-2 text-sm font-semibold text-white hover:bg-fet-dark shadow-sm transition-all">
 Insert Table
 </button>
 </div>
 </div>
 </template>

 {{-- Notice Selector --}}
 <template x-if="type === 'notice'">
 <div class="space-y-2">
 <p class="text-sm text-gray-600 mb-3">Choose a notice type:</p>
 <div class="grid grid-cols-2 gap-3">
 <button type="button"
 @click="selectNotice('info')"
 class="flex items-center gap-2.5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-700 hover:bg-blue-100 transition-all">
 <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
 Info
 </button>
 <button type="button"
 @click="selectNotice('warning')"
 class="flex items-center gap-2.5 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-medium text-yellow-700 hover:bg-yellow-100 transition-all">
 <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
 Warning
 </button>
 <button type="button"
 @click="selectNotice('success')"
 class="flex items-center gap-2.5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 hover:bg-green-100 transition-all">
 <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
 Success
 </button>
 <button type="button"
 @click="selectNotice('error')"
 class="flex items-center gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 hover:bg-red-100 transition-all">
 <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
 Error
 </button>
 </div>
 <div class="flex justify-end pt-2">
 <button type="button"
 @click="close()"
 class="rounded-xl px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 :bg-gray-700 transition-colors">
 Cancel
 </button>
 </div>
 </div>
 </template>

 {{-- Image Upload / URL --}}
 <template x-if="type === 'image'">
 <div class="space-y-4">
 <div>
 <label class="block text-sm font-medium text-gray-700 mb-1">Image URL</label>
 <input type="url"
 x-model="image.url"
 @keydown.enter.prevent="confirm()"
 class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-base text-gray-900 placeholder-gray-400 bg-white focus:border-fet focus:ring-2 focus:ring-fet/20 transition-all"
 placeholder="https://example.com/image.jpg">
 </div>

 <div class="flex items-center gap-3">
 <span class="text-xs font-medium uppercase tracking-wider text-gray-400">or</span>
 <label
 class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-dashed border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:border-fet hover:text-fet"
 :class="image.uploading ? 'opacity-50 pointer-events-none' : ''">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
 </svg>
 <span x-text="image.uploading ? 'Uploading...' : 'Upload from computer'"></span>
 <input type="file" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
 class="hidden" @change="handleImageFile($event)" :disabled="image.uploading">
 </label>
 </div>

 <p x-show="image.error" class="text-sm text-red-600" x-text="image.error"></p>

 <template x-if="image.url">
 <img :src="image.url" alt="Image preview" class="h-36 w-full rounded-lg object-cover ring-1 ring-gray-200 ">
 </template>

 <div class="flex items-center justify-end gap-2 pt-2">
 <button type="button"
 @click="close()"
 class="rounded-xl px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 :bg-gray-700 transition-colors">
 Cancel
 </button>
 <button type="button"
 @click="confirm()"
 :disabled="!image.url || image.uploading"
 class="rounded-xl bg-fet px-4 py-2 text-sm font-semibold text-white hover:bg-fet-dark shadow-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed">
 Insert Image
 </button>
 </div>
 </div>
 </template>
 </div>
</div>

<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('fetEditorModal', (modalType) => ({
 open: false,
 type: modalType,
 title: '',
 currentEditor: null,
 showRemove: false,
 form: {
 url: '',
 text: '',
 newTab: false
 },
 table: {
 rows: 3,
 cols: 3
 },
 image: {
 url: '',
 fileName: '',
 uploading: false,
 error: ''
 },
 uploadUrl: '',

 init() {
 document.addEventListener('fet-editor-open-modal', (e) => {
 const detail = e.detail;
 if (detail.type !== this.type && this.type !== 'link') return;

 this.currentEditor = detail.editor;
 const config = detail.config;
 this.title = config.title || '';

 if (this.type === 'link') {
 const urlField = config.fields?.find(f => f.name === 'url');
 const textField = config.fields?.find(f => f.name === 'text');
 const tabField = config.fields?.find(f => f.name === 'newTab');
 this.form.url = urlField?.value || '';
 this.form.text = textField?.value || '';
 this.form.newTab = tabField?.value || false;
 this.showRemove = config.onRemove !== null && config.onRemove !== undefined;
 this._onConfirm = config.onConfirm;
 this._onRemove = config.onRemove;
 }

 if (this.type === 'table') {
 this._onConfirm = config.onConfirm;
 }

 if (this.type === 'notice') {
 this._onConfirm = config.onConfirm;
 }

 if (this.type === 'image') {
 this._onConfirm = config.onConfirm;
 this.uploadUrl = config.uploadUrl || '';
 this.image = { url: '', fileName: '', uploading: false, error: '' };
 }

 this.open = true;
 });
 },

 async handleImageFile(event) {
 const file = event.target.files?.[0];
 if (!file) return;

 this.image.uploading = true;
 this.image.error = '';

 try {
 if (!window.FETEditorUpload) {
 throw new Error('Image upload is not available.');
 }
 const data = await window.FETEditorUpload.uploadImageFile(file, this.uploadUrl);
 this.image.url = data.url || data.path;
 this.image.fileName = file.name;
 } catch (err) {
 this.image.error = err.message || 'Image upload failed.';
 } finally {
 this.image.uploading = false;
 event.target.value = '';
 }
 },

 confirm() {
 if (this.type === 'link' && this._onConfirm) {
 this._onConfirm({ ...this.form });
 }
 if (this.type === 'table' && this._onConfirm) {
 this._onConfirm({ rows: this.table.rows, cols: this.table.cols });
 }
 if (this.type === 'image' && this._onConfirm) {
 if (!this.image.url) return;
 this._onConfirm({
 url: this.image.url,
 filename: this.image.fileName || this.image.url,
 alt: this.image.fileName || ''
 });
 }
 this.close();
 },

 remove() {
 if (this._onRemove) this._onRemove();
 this.close();
 },

 selectNotice(type) {
 if (this._onConfirm) {
 this._onConfirm({ type });
 }
 this.close();
 },

 close() {
 this.open = false;
 this._onConfirm = null;
 this._onRemove = null;
 this.currentEditor = null;
 }
 }));
});
</script>
