@extends('admin.layouts.app')

@section('title', 'Settings')
@section('breadcrumb', 'Settings')

@php
 if (!function_exists('input_name')) {
 function input_name(string $key): string
 {
 $parts = explode('.', $key);
 $name = 'settings[' . array_shift($parts) . ']';
 foreach ($parts as $part) {
 $name .= '[' . $part . ']';
 }
 return $name;
 }
 }

 if (!function_exists('setting_value')) {
 function setting_value(array $settings, string $key): string
 {
 return (string) ($settings[$key] ?? '');
 }
 }

 $oldSettings = \Illuminate\Support\Arr::dot(old('settings', []));
 $initialSettings = array_merge($settings, $oldSettings);
@endphp

@section('content')
<div
 x-data="settingsForm()"
 x-init="init()"
 class="space-y-6"
>
 @if (session('success'))
 <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700 ">
 <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>{{ session('success') }}</span>
 <button @click="show = false" class="ml-auto text-emerald-600 hover:text-emerald-700">&times;</button>
 </div>
 @endif

 @if (session('error'))
 <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
 class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700 ">
 <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 <span>{{ session('error') }}</span>
 <button @click="show = false" class="ml-auto text-red-600 hover:text-red-700">&times;</button>
 </div>
 @endif

 <div class="flex items-center justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Settings</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage your website configuration.</p>
 </div>
 <div class="flex items-center gap-2">
 <form method="POST" action="{{ route('admin.settings.import') }}" enctype="multipart/form-data" class="inline">
 @csrf
 <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
 Import
 <input type="file" name="file" accept=".json" class="sr-only" x-data @change="$el.closest('form').submit()">
 </label>
 </form>
 <a href="{{ route('admin.settings.export') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
 Export
 </a>
 <button type="button" x-data @click.prevent="if(confirm('Reset ALL settings to defaults? This cannot be undone.')) document.getElementById('reset-all-form').submit()" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 :bg-red-900/20">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
 Reset All
 </button>
 </div>
 </div>

 @if ($search)
 <form method="POST" action="{{ route('admin.settings') }}" enctype="multipart/form-data">
 @csrf
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <div class="flex items-center gap-3">
 <span class="text-lg font-semibold text-gray-900 ">Search Results</span>
 <span class="rounded-full bg-fet/10 px-2.5 py-0.5 text-xs font-medium text-fet">{{ count($definitions) }} found</span>
 </div>
 <p class="mt-1 text-sm text-gray-500 ">Settings matching "{{ $search }}"</p>
 </div>
 <a href="{{ route('admin.settings') }}" class="text-sm font-medium text-fet hover:text-fet-dark">Clear</a>
 </div>
 <div class="grid gap-6 p-6 sm:grid-cols-2">
 @forelse ($definitions as $key => $def)
 <div class="{{ in_array($def['type'] ?? '', ['textarea', 'image', 'color', 'select', 'boolean']) ? 'sm:col-span-2' : '' }}">
 @include('admin.settings._field', ['key' => $key, 'def' => $def, 'settings' => $settings, 'initialSettings' => $initialSettings])
 </div>
 @empty
 <div class="col-span-2 py-12 text-center text-gray-500 ">
 <p>No settings found.</p>
 </div>
 @endforelse
 </div>
 </div>
 <div class="sticky bottom-6 z-20 mt-6">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <span x-show="dirty" x-transition class="text-sm text-amber-600 ">Unsaved changes</span>
 <button type="submit" name="save" value="1" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
 Save Changes
 </button>
 </div>
 </div>
 </form>
 @else
 {{-- Mobile tab bar (outside flex row to prevent layout breakage) --}}
 <div class="lg:hidden overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex border-b border-gray-200 ">
 @foreach ($groups as $groupKey => $groupLabel)
 <button type="button" @click="activeTab = '{{ $groupKey }}'"
 :class="activeTab === '{{ $groupKey }}'
 ? 'border-fet text-fet'
 : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 :border-gray-600 :text-gray-300'"
 class="whitespace-nowrap border-b-2 px-4 py-3 text-xs font-medium transition-colors">
 {{ $groupLabel }}
 </button>
 @endforeach
 </div>
 </div>

 <div class="flex gap-6">
 {{-- Desktop sidebar --}}
 <div class="hidden w-56 shrink-0 lg:block">
 <div class="sticky top-6 space-y-1">
 <div class="relative mb-3">
 <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input type="text" x-model="searchQuery" @input.debounce.300ms="search()"
 placeholder="Search settings..."
 class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-3 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 @foreach ($groups as $groupKey => $groupLabel)
 <button type="button" @click="activeTab = '{{ $groupKey }}'"
 :class="activeTab === '{{ $groupKey }}'
 ? 'bg-fet/10 text-fet font-semibold'
 : 'text-gray-600 hover:bg-gray-100 :bg-gray-800'"
 class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm transition-colors">
 <span :class="activeTab === '{{ $groupKey }}' ? 'bg-fet' : 'bg-gray-300 '"
 class="h-1.5 w-1.5 rounded-full flex-shrink-0"></span>
 {{ $groupLabel }}
 </button>
 @endforeach
 </div>
 </div>

 {{-- Single form wrapping all tab panels --}}
 <form method="POST" action="{{ route('admin.settings') }}" enctype="multipart/form-data" class="flex-1 min-w-0">
 @csrf

 @foreach ($groups as $groupKey => $groupLabel)
 <div x-show="activeTab === '{{ $groupKey }}'" x-cloak>
 <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 ">
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">{{ $groupLabel }}</h2>
 <p class="mt-0.5 text-sm text-gray-500 ">Configure {{ strtolower($groupLabel) }} settings.</p>
 </div>
 <button type="button" x-data @click.prevent="if(confirm('Reset {{ strtolower($groupLabel) }} settings to defaults?')) document.getElementById('reset-group-{{ $groupKey }}').submit()" class="text-xs font-medium text-red-600 hover:text-red-700 ">Reset</button>
 </div>
 <div class="grid gap-6 p-6 sm:grid-cols-2">
 @foreach ($definitions as $key => $def)
 @if ($def['group'] === $groupKey)
 <div class="{{ in_array($def['type'] ?? '', ['textarea', 'image', 'color', 'select', 'boolean']) ? 'sm:col-span-2' : '' }}">
 @include('admin.settings._field', ['key' => $key, 'def' => $def, 'settings' => $settings, 'initialSettings' => $initialSettings])
 </div>
 @endif
 @endforeach
 </div>
 </div>
 </div>
 @endforeach

 <div class="sticky bottom-6 z-20 mt-6">
 <div class="flex items-center justify-end gap-4 rounded-xl bg-white px-6 py-4 shadow-lg ring-1 ring-gray-900/5 ">
 <span x-show="dirty" x-transition class="text-sm text-amber-600 ">Unsaved changes</span>
 <button type="submit" name="save" value="1" class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
 Save Changes
 </button>
 </div>
 </div>
 </form>
 </div>
 @endif
</div>

{{-- Standalone reset forms (outside main form, triggered via JS) --}}
@foreach ($groups as $groupKey => $groupLabel)
 <form method="POST" action="{{ route('admin.settings.reset-group') }}" id="reset-group-{{ $groupKey }}" class="hidden">
 @csrf
 <input type="hidden" name="group" value="{{ $groupKey }}">
 </form>
@endforeach
<form method="POST" action="{{ route('admin.settings.reset-all') }}" id="reset-all-form" class="hidden">
 @csrf
</form>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
 Alpine.data('settingsForm', () => ({
 activeTab: 'general',
 dirty: false,
 searchQuery: @json($search ?? ''),
 form: @json($initialSettings),
 original: @json($settings),
 previews: {},

 init() {
 this.$watch('form', () => {
 this.dirty = JSON.stringify(this.form) !== JSON.stringify(this.original);
 }, { deep: true });

 window.addEventListener('beforeunload', (e) => {
 if (this.dirty) {
 e.preventDefault();
 e.returnValue = '';
 }
 });
 },

 previewImage(key, event) {
 const file = event.target.files[0];
 if (!file) return;
 const reader = new FileReader();
 reader.onload = (e) => {
 this.previews[key] = e.target.result;
 this.dirty = true;
 };
 reader.readAsDataURL(file);
 },

 search() {
 if (this.searchQuery.length > 0) {
 window.location.href = '{{ route('admin.settings') }}?search=' + encodeURIComponent(this.searchQuery);
 } else {
 window.location.href = '{{ route('admin.settings') }}';
 }
 }
 }));
});
</script>
@endpush
