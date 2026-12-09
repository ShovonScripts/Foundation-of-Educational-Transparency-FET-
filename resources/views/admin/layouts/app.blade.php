<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-admin x-data="{
 sidebar: true
}">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>@yield('title', 'Dashboard') - {{ config('fet.short_name') }} Admin</title>

 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @livewireStyles
 @stack('styles')
</head>
<body class="min-h-screen bg-surface-admin font-sans antialiased">
 <div class="flex h-screen overflow-hidden">
 @include('admin.partials.sidebar')

 <div class="flex flex-1 flex-col overflow-hidden">
 @include('admin.partials.navbar')

 <main class="flex-1 overflow-y-auto p-6">
 <div class="mx-auto max-w-7xl">
 @yield('content')
 </div>
 </main>

 @include('admin.partials.footer')
 </div>
 </div>

 <script nonce="{{ $cspNonce }}">window.storageUrl = '{{ Storage::disk('public')->url('') }}';</script>

 <script nonce="{{ $cspNonce }}">
 (function() {
 let dirty = false;
 document.addEventListener('change', e => {
 if (e.target.closest('form[method="POST"]')) dirty = true;
 }, true);
 document.addEventListener('input', e => {
 if (e.target.closest('form[method="POST"]')) dirty = true;
 }, true);
 window.addEventListener('beforeunload', e => {
 if (dirty) { e.preventDefault(); e.returnValue = ''; }
 });
 document.addEventListener('submit', e => {
 if (e.target.matches('form[method="POST"]')) dirty = false;
 }, true);
 })();
 </script>

 @livewireScripts
 @stack('scripts')
</body>
</html>
