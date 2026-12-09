@php
 $headerSticky = (bool) config('fet.header.sticky', true);
 $headerTransparent = (bool) config('fet.header.transparent', true);
 $headerHideOnScroll = (bool) config('fet.header.hide_on_scroll', false);
 $forceSolid = \Illuminate\Support\Facades\View::hasSection('solid-header');
 $allowTransparent = $headerTransparent && \Illuminate\Support\Facades\View::hasSection('transparent-header');
 $ctaText = config('fet.header.cta_text');
 $ctaUrl = config('fet.header.cta_url');
 $announcementText = config('fet.header.announcement_text');
 $announcementUrl = config('fet.header.announcement_url');

@endphp

<header
 x-data="{ dropdown: null }"
 class="{{ $headerSticky ? ($allowTransparent ? 'fixed top-0 left-0 right-0' : 'sticky top-0') : 'relative' }} z-50 transition-all duration-500 ease-spring"
 :class="[
 ($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? 'bg-white/80 backdrop-blur-xl shadow-soft border-b border-border-light/50' : 'bg-transparent',
 @if($headerSticky)
 @if($headerHideOnScroll)
 $store.navigation.hidden ? '-translate-y-full' : 'translate-y-0'
 @else
 'translate-y-0'
 @endif
 @else
 'translate-y-0'
 @endif
 ]"
>
 @include('partials.announcement-bar')
 <nav class="container-fet flex items-center justify-between px-4 md:px-6 lg:px-8 transition-all duration-300 ease-spring" :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? 'h-16' : 'h-20'">
 {{-- Logo --}}
 <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2.5 shrink-0">
 @if (config('fet.logo'))
  <img src="{{ Storage::url(config('fet.logo')) }}" alt="{{ config('fet.name') }}" class="h-10 max-w-[55vw] object-contain drop-shadow-[0_4px_16px_rgba(255,255,255,1)] transition-all duration-300 group-hover:scale-105 md:h-14">
 @else
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fet text-white font-bold text-lg shadow-sm transition-all duration-300 group-hover:shadow-glow group-hover:scale-105">
 <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
 <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
 </svg>
 </div>
 @endif
 </a>

 {{-- Desktop Navigation --}}
 <div class="hidden items-center gap-0.5 lg:flex">
 @php
 $navItems = config('fet.navigation');
 $dropdowns = config('fet.navigation_dropdowns', []);
 @endphp
 @foreach($navItems as $item)
 @php
 $dropdownKey = $item['route'];
 $hasDropdown = isset($dropdowns[$dropdownKey]);
 $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
 $isChildActive = $hasDropdown && collect($dropdowns[$dropdownKey]['children'])->contains(fn($c) => request()->routeIs($c['route']));
 $navClassActive = 'text-fet-accent-dark bg-fet-accent/8';
 $navClassActiveTransparent = 'text-fet-accent bg-fet-accent/15';
 $navClassInactive = 'text-text-secondary hover:text-text-primary hover:bg-black/[0.03]';
 $navClassInactiveTop = 'text-white/80 hover:text-white hover:bg-white/10';
 @endphp
 <div
 @if($hasDropdown)
 x-data="{ open: false }"
@mouseenter="if (window.matchMedia('(hover: hover)').matches) open = true"
  @mouseleave="if (window.matchMedia('(hover: hover)').matches) open = false"
 class="relative"
 @endif
 >
 <a
 href="{{ $hasDropdown ? '#' : route($item['route']) }}"
 @if($hasDropdown)
 @click.prevent="open = !open"
 @keydown.space.prevent="open = !open"
 @keydown.enter.prevent="open = !open"
 @click.away="open = false"
 @keydown.escape="open = false"
 :aria-expanded="open"
 aria-haspopup="menu"
 role="button"
 @endif
 class="relative rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all duration-200 flex items-center gap-1.5"
 :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent))
 ? '{{ $isActive || $isChildActive ? $navClassActive : $navClassInactive }}'
 : '{{ $isActive || $isChildActive ? $navClassActiveTransparent : $navClassInactiveTop }}'"
 >
 {{ $item['label'] }}
 @if($hasDropdown)
 <svg class="h-3.5 w-3.5 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 @endif
 @if($isActive || $isChildActive)
 <span class="absolute bottom-0 left-3.5 right-3.5 h-0.5 rounded-full bg-fet-accent"></span>
 @endif
 </a>

 {{-- Dropdown Menu --}}
 @if($hasDropdown)
 <div
 x-show="open"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
 x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
 class="absolute left-0 top-full mt-1.5 w-56 origin-top-left"
 style="display: none;"
 >
 <div class="rounded-2xl bg-white p-2 shadow-dropdown border border-border-light/50 overflow-hidden">
 @foreach($dropdowns[$dropdownKey]['children'] as $child)
 <a
 href="{{ route($child['route']) }}"
 class="flex items-center rounded-xl px-4 py-2.5 text-sm font-medium transition-all duration-200
 {{ request()->routeIs($child['route'])
 ? 'bg-fet-accent/8 text-fet-accent'
 : 'text-text-secondary hover:bg-gray-50 hover:text-text-primary'
 }}"
 >
 {{ $child['label'] }}
 </a>
 @endforeach
 </div>
 </div>
 @endif
 </div>
 @endforeach
 </div>

 {{-- Right section --}}
 <div class="flex items-center gap-2">
 @if ($ctaText && $ctaUrl)
 <a href="{{ $ctaUrl }}"
 class="hidden sm:inline-flex items-center rounded-xl bg-fet px-4 py-2 text-sm font-medium text-white shadow-sm transition-all duration-200 hover:bg-fet-dark"
 :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? '' : ''">
 {{ $ctaText }}
 </a>
 @endif
 @auth
 <div x-data="{ userOpen: false }" class="relative">
 <button
 @click="userOpen = !userOpen"
 @click.away="userOpen = false"
 @keydown.escape="userOpen = false"
 :aria-expanded="userOpen"
 aria-haspopup="menu"
 class="hidden lg:inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-200"
 :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? 'text-text-secondary hover:text-text-primary hover:bg-black/[0.03]' : 'text-white/80 hover:text-white hover:bg-white/10'"
 >
 <span>{{ Auth::user()->name }}</span>
 <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': userOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
 </svg>
 </button>
 <div
 x-show="userOpen"
 x-transition:enter="transition ease-out duration-200"
 x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
 x-transition:leave="transition ease-in duration-150"
 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
 x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
 class="absolute right-0 top-full mt-1.5 w-48 origin-top-right"
 style="display: none;"
 >
 <div class="rounded-2xl bg-white p-2 shadow-dropdown border border-border-light/50 overflow-hidden">
 <a href="{{ route('dashboard') }}" class="flex items-center rounded-xl px-4 py-2.5 text-sm font-medium text-text-secondary transition-colors hover:bg-gray-50 hover:text-text-primary">
 Dashboard
 </a>
 <a href="{{ route('profile.edit') }}" class="flex items-center rounded-xl px-4 py-2.5 text-sm font-medium text-text-secondary transition-colors hover:bg-gray-50 hover:text-text-primary">
 Profile
 </a>
 @canany(['pages.view', 'programs.view', 'events.view'])
 <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-xl px-4 py-2.5 text-sm font-medium text-text-secondary transition-colors hover:bg-gray-50 hover:text-text-primary">
 Admin
 </a>
 @endcanany
 <hr class="my-1 border-border-light/50">
 <form method="POST" action="{{ route('logout') }}">
 @csrf
 <button type="submit" class="flex w-full items-center rounded-xl px-4 py-2.5 text-sm font-medium text-red-600 transition-colors hover:bg-red-50">
 Log Out
 </button>
 </form>
 </div>
 </div>
 </div>
 @else
 <a
 href="{{ route('login') }}"
 class="hidden lg:inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium transition-all duration-200"
 :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? 'text-text-secondary hover:text-text-primary hover:bg-black/[0.03]' : 'text-white/80 hover:text-white hover:bg-white/10'"
 >
 Log in
 </a>
 <a
 href="{{ route('register') }}"
 class="hidden lg:inline-flex items-center rounded-xl bg-fet px-4 py-2 text-sm font-medium text-white shadow-sm transition-all duration-200 hover:bg-fet-dark"
 :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? '' : ''"
 >
 Register
 </a>
 @endauth

 {{-- Mobile menu button --}}
 <button
 @click="$store.navigation.toggleMobile()"
 class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl p-2.5 transition-colors hover:bg-black/5 lg:hidden"
 :class="($store.navigation.scrolled || @json($forceSolid) || ! @json($allowTransparent)) ? 'text-text-secondary hover:text-text-primary' : 'text-white/70 hover:text-white hover:bg-white/10'"
 aria-label="Toggle navigation"
 >
 <svg x-show="!$store.navigation.mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
 </svg>
 <svg x-show="$store.navigation.mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
 </svg>
 </button>
 </div>
 </nav>

</header>
