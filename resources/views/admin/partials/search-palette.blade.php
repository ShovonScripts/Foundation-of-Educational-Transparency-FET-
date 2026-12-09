<div
 x-data="searchPalette()"
 x-show="open"
 x-cloak
 @keydown.escape.window="close()"
 @keydown.ctrl-k.window.prevent="toggle()"
 @keydown.meta-k.window.prevent="toggle()"
 class="fixed inset-0 z-[9999] overflow-y-auto"
 aria-labelledby="search-title"
 role="dialog"
 aria-modal="true"
>
 <div class="flex min-h-full items-start justify-center p-4 pt-[15vh]">
 <div
 x-show="open"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0 scale-95"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 @click.away="close()"
 class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black/5 "
 >
 <div class="relative">
 <svg class="pointer-events-none absolute left-4 top-4 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input
 x-ref="input"
 type="text"
 x-model="query"
 @input.debounce.300ms="search()"
 placeholder="Search anything... (Pages, Blog, Events, Users, etc.)"
 class="w-full border-0 border-b border-gray-200 bg-transparent py-4 pl-12 pr-4 text-base text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-0 "
 role="combobox"
 aria-expanded="true"
 aria-autocomplete="list"
 />
 <button
 @click="close()"
 class="absolute right-3 top-3 rounded-lg px-2 py-1 text-xs font-medium text-gray-400 hover:text-gray-600 :text-gray-300"
 >
 ESC
 </button>
 </div>

 <div x-show="query.length >= 2" class="max-h-[60vh] overflow-y-auto p-2">
 <div x-show="loading" class="flex items-center justify-center py-8">
 <svg class="h-6 w-6 animate-spin text-fet" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
 </svg>
 </div>

 <div x-show="!loading && results.length === 0" class="py-8 text-center text-sm text-gray-500 ">
 No results found for "<span x-text="query"></span>"
 </div>

 <template x-for="(items, module) in results" :key="module">
 <div class="mb-2">
 <div class="flex items-center gap-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500 ">
 <span x-text="module"></span>
 <span class="text-xs text-gray-300 " x-text="`(${items.length})`"></span>
 </div>

 <template x-for="item in items" :key="item.id">
 <a
 :href="item.url_edit"
 class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-gray-100 :bg-gray-800/60"
 >
 <div class="flex-1 min-w-0">
 <div class="font-medium text-gray-900 " x-html="item.title"></div>
 <div class="mt-0.5 flex items-center gap-2 text-xs text-gray-500 ">
 <span x-text="item.module"></span>
 <span x-show="item.status" class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium"
 :class="{
 'bg-green-100 text-green-700 ': item.status === 'published' || item.status === 'active',
 'bg-yellow-100 text-yellow-700 ': item.status === 'draft' || item.status === 'archived',
 'bg-gray-100 text-gray-600 ': !['published','active','draft','archived'].includes(item.status)
 }"
 x-text="item.status"
 ></span>
 <span x-show="item.updated_at">&middot; <span x-text="item.updated_at"></span></span>
 </div>
 </div>
 <div class="flex shrink-0 items-center gap-1">
 <a
 :href="item.url_edit"
 @click.prevent="navigate(item.url_edit)"
 class="rounded-md px-2 py-1 text-xs font-medium text-fet hover:bg-fet/10 transition-colors"
 >
 Edit
 </a>
 <a
 x-show="item.url_view"
 :href="item.url_view"
 target="_blank"
 class="rounded-md px-2 py-1 text-xs font-medium text-gray-500 hover:bg-gray-100 :bg-gray-800 transition-colors"
 >
 View
 </a>
 </div>
 </a>
 </template>
 </div>
 </template>
 </div>

 <div x-show="query.length < 2" class="flex items-center gap-4 px-4 py-3 text-xs text-gray-400 border-t border-gray-100 ">
 <span class="flex items-center gap-1">
 <kbd class="rounded-md border border-gray-200 bg-gray-50 px-1.5 py-0.5 text-xs font-medium ">↑</kbd>
 <kbd class="rounded-md border border-gray-200 bg-gray-50 px-1.5 py-0.5 text-xs font-medium ">↓</kbd>
 navigate
 </span>
 <span class="flex items-center gap-1">
 <kbd class="rounded-md border border-gray-200 bg-gray-50 px-1.5 py-0.5 text-xs font-medium ">↵</kbd>
 open
 </span>
 <span class="flex items-center gap-1 ml-auto">
 <kbd class="rounded-md border border-gray-200 bg-gray-50 px-1.5 py-0.5 text-xs font-medium ">esc</kbd>
 close
 </span>
 </div>
 </div>
 </div>
</div>

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('searchPalette', () => ({
 open: false,
 query: '',
 results: [],
 loading: false,

 init() {
 this.$watch('open', (val) => {
 if (val) {
 this.$nextTick(() => this.$refs.input?.focus());
 }
 });
 },

 toggle() {
 this.open = !this.open;
 if (!this.open) {
 this.query = '';
 this.results = [];
 }
 },

 close() {
 this.open = false;
 this.query = '';
 this.results = [];
 },

 async search() {
 if (this.query.length < 2) {
 this.results = [];
 return;
 }

 this.loading = true;
 try {
 const response = await fetch(`{{ route('admin.search') }}?q=${encodeURIComponent(this.query)}`, {
 headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
 });
 const data = await response.json();
 this.results = data.results || [];
 } catch (e) {
 this.results = [];
 } finally {
 this.loading = false;
 }
 },

 navigate(url) {
 window.location.href = url;
 }
 }));
});
</script>
@endpush
