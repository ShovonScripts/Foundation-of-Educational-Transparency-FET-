<div
 x-show="$store.navigation.mobileOpen"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 @keydown.escape.window="$store.navigation.closeMobile()"
 @keydown.tab="$store.navigation.trapFocus($event)"
 class="fixed inset-0 z-40 lg:hidden"
 style="display: none;"
 aria-modal="true"
 aria-label="Navigation menu"
 role="dialog"
 data-mobile-menu
>
 <div class="absolute inset-0 bg-black/20 backdrop-blur-sm" @click="$store.navigation.closeMobile()"></div>
 <div
  x-transition:enter="transition ease-out duration-200"
  x-transition:enter-start="-translate-y-2"
  x-transition:enter-end="translate-y-0"
  x-transition:leave="transition ease-in duration-150"
  x-transition:leave-start="translate-y-0"
  x-transition:leave-end="-translate-y-2"
  class="relative max-h-[calc(100svh-4rem)] overflow-y-auto bg-white/95 backdrop-blur-xl border-b border-border-light/50 shadow-dropdown"
  :style="{ marginTop: $store.navigation.headerHeight + 'px' }"
 >
  <div class="space-y-0.5 px-4 py-4">
  @php
  $mobileDropdowns = collect(config('fet.navigation_dropdowns', []))->mapWithKeys(fn($item, $key) => [
   $key => [
    'label' => collect(config('fet.navigation'))->firstWhere('route', $item['route'])['label'] ?? ucfirst($key),
    'route' => $item['route'],
    'children' => $item['children'],
   ]
  ])->all();
  @endphp
  @foreach(config('fet.navigation') as $item)
  @php
  $key = $item['route'];
  $isMobileDropdown = isset($mobileDropdowns[$key]);
  @endphp
  @if($isMobileDropdown)
  <div x-data="{ open: false }">
   <button
   @click="open = !open"
   class="flex w-full items-center justify-between rounded-xl px-4 py-3 text-base font-medium transition-colors text-text-secondary hover:bg-black/[0.03] hover:text-text-primary"
   >
   {{ $mobileDropdowns[$key]['label'] }}
   <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
   </svg>
   </button>
   <div x-show="open" x-collapse.duration.200ms style="display: none;">
   <div class="ml-3 space-y-0.5 pb-1">
   @foreach($mobileDropdowns[$key]['children'] as $child)
   <a
   href="{{ route($child['route']) }}"
   @click="$store.navigation.closeMobile()"
   class="flex min-h-11 items-center rounded-xl px-4 py-3 text-sm font-medium transition-colors
   {{ request()->routeIs($child['route'])
? 'bg-fet-accent/8 text-fet-accent-dark'
   : 'text-text-secondary hover:bg-black/[0.03] hover:text-text-primary'
   }}"
   >
   {{ $child['label'] }}
   </a>
   @endforeach
   </div>
   </div>
  </div>
  @else
  <a
  href="{{ route($item['route']) }}"
  @click="$store.navigation.closeMobile()"
  class="flex rounded-xl px-4 py-3 text-base font-medium transition-colors
  {{ (request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*'))
  ? 'bg-fet-accent/8 text-fet-accent'
  : 'text-text-secondary hover:bg-black/[0.03] hover:text-text-primary'
  }}"
  >
  {{ $item['label'] }}
  </a>
  @endif
  @endforeach

  @auth
  <hr class="my-2 border-border-light/50">
  <div class="px-4 py-2">
  <p class="text-sm font-medium text-text-primary">{{ Auth::user()->name }}</p>
  <p class="text-xs text-text-secondary">{{ Auth::user()->email }}</p>
  </div>
  <a href="{{ route('profile.edit') }}" @click="$store.navigation.closeMobile()" class="flex rounded-xl px-4 py-3 text-base font-medium transition-colors text-text-secondary hover:bg-black/[0.03] hover:text-text-primary">
  Profile
  </a>
  @canany(['pages.view', 'programs.view', 'events.view'])
  <a href="{{ route('admin.dashboard') }}" @click="$store.navigation.closeMobile()" class="flex rounded-xl px-4 py-3 text-base font-medium transition-colors text-text-secondary hover:bg-black/[0.03] hover:text-text-primary">
  Admin Panel
  </a>
  @endcanany
  <form method="POST" action="{{ route('logout') }}" class="px-4 pt-2">
  @csrf
  <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-600 transition-colors hover:bg-red-100">
  Log Out
  </button>
  </form>
  @else
  <hr class="my-2 border-border-light/50">
  <a href="{{ route('login') }}" @click="$store.navigation.closeMobile()" class="flex rounded-xl px-4 py-3 text-base font-medium transition-colors text-text-secondary hover:bg-black/[0.03] hover:text-text-primary">
  Log in
  </a>
  <a href="{{ route('register') }}" @click="$store.navigation.closeMobile()" class="flex rounded-xl px-4 py-3 text-base font-medium transition-colors text-text-secondary hover:bg-black/[0.03] hover:text-text-primary">
  Register
  </a>
  @endauth
  </div>
 </div>
</div>
