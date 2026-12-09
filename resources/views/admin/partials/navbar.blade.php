<header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-gray-200 bg-white/95 px-6 backdrop-blur ">
 <button
 @click="sidebar = !sidebar"
 class="inline-flex items-center justify-center rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 :bg-gray-800 :text-gray-300"
 aria-label="Toggle sidebar"
 >
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
 </svg>
 </button>

 <div class="flex-1">
 <nav class="flex items-center gap-2 text-sm text-gray-500 ">
 <span class="text-fet">{{ config('fet.short_name') }}</span>
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
 </svg>
 <span class="text-gray-900 font-medium">@yield('breadcrumb', 'Dashboard')</span>
 </nav>
 </div>

 <div class="flex items-center gap-3">
 <form method="POST" action="{{ route('admin.logout') }}" class="inline">
 @csrf
 <button type="submit" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-red-50 hover:text-red-600 :bg-red-900/20 :text-red-600">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
 </svg>
 Logout
 </button>
 </form>
 </div>
</header>
