<footer class="relative border-t border-border-light/50 bg-surface overflow-hidden">
 {{-- Decorative top gradient transition --}}
 <div class="pointer-events-none absolute -top-32 left-1/2 h-64 w-[120vw] -translate-x-1/2 rounded-full bg-gradient-to-b from-fet/5 to-transparent blur-[120px]"></div>

 {{-- Newsletter CTA --}}
 <div class="container-fet px-4 pt-16 md:px-6 lg:px-8">
 <x-sections.newsletter
 title="Stay Informed"
 subtitle="Get the latest updates on our programs, research, and events delivered to your inbox."
 buttonText="Subscribe"
 />
 </div>

 {{-- Main Footer --}}
 <div class="container-fet px-4 py-16 md:px-6 lg:px-8">
 <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
 {{-- Brand — lg:col-span-4 --}}
 <div class="animate animate-fade-up lg:col-span-4" style="--stagger-delay: 0ms">
 <div class="flex items-center gap-3">
 @if (config('fet.logo'))
  <img src="{{ Storage::url(config('fet.logo')) }}" alt="{{ config('fet.name') }}" class="h-12 w-auto md:h-14">
 @else
 <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-fet to-fet-dark text-white shadow-soft transition-all duration-300 hover:shadow-glow hover:shadow-fet/20">
 <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
 <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
 </svg>
 </div>
 @endif
 </div>
 <p class="mt-5 max-w-xs text-sm leading-relaxed text-text-secondary">
 {{ config('fet.footer.description') }}
 </p>
 <div class="mt-6 flex items-center gap-2">
 @foreach(config('fet.social') as $platform => $url)
 @if($url && $url !== '#')
 <x-layout.social-icon :href="$url" :label="ucfirst($platform)" variant="default">
 @switch($platform)
 @case('facebook')
 <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
 @break
 @case('linkedin')
 <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
 @break
 @case('youtube')
 <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
 @break
 @case('instagram')
 <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
 @break
 @default
 <span class="text-xs font-bold uppercase">{{ substr($platform, 0, 2) }}</span>
 @endswitch
 </x-layout.social-icon>
 @endif
 @endforeach
 </div>
 </div>

 {{-- Quick Links --}}
 <div class="animate animate-fade-up lg:col-span-2" style="--stagger-delay: 80ms">
 <h4 class="text-sm font-semibold uppercase tracking-wider text-text-primary flex items-center gap-2">
 <span class="h-0.5 w-4 rounded-full bg-fet"></span>
 Quick Links
 </h4>
 <ul class="mt-5 space-y-3">
 @foreach(array_slice(config('fet.navigation'), 0, 5) as $item)
 <li>
 <a href="{{ route($item['route']) }}" class="group flex items-center gap-2 text-sm text-text-secondary transition-all duration-300 hover:text-fet">
 <span class="h-0 w-0 rounded-full bg-fet transition-all duration-300 group-hover:h-0.5 group-hover:w-2"></span>
 {{ $item['label'] }}
 </a>
 </li>
 @endforeach
 </ul>
 </div>

 @if(count(config('fet.footer.programs', [])))
 <div class="animate animate-fade-up lg:col-span-3" style="--stagger-delay: 160ms">
 <h4 class="text-sm font-semibold uppercase tracking-wider text-text-primary flex items-center gap-2">
 <span class="h-0.5 w-4 rounded-full bg-fet-accent"></span>
 Programs
 </h4>
 <ul class="mt-5 space-y-3">
 @foreach(config('fet.footer.programs', []) as $label => $route)
 <li>
 <a href="{{ route($route) }}" class="group flex items-center gap-2 text-sm text-text-secondary transition-all duration-300 hover:text-fet-accent">
 <span class="h-0 w-0 rounded-full bg-fet-accent transition-all duration-300 group-hover:h-0.5 group-hover:w-2"></span>
 {{ $label }}
 </a>
 </li>
 @endforeach
 </ul>
 </div>
 @endif

 {{-- Contact --}}
 <div class="animate animate-fade-up lg:col-span-3" style="--stagger-delay: 240ms">
 <h4 class="text-sm font-semibold uppercase tracking-wider text-text-primary flex items-center gap-2">
 <span class="h-0.5 w-4 rounded-full bg-blue-500"></span>
 Contact
 </h4>
 <ul class="mt-5 space-y-4 text-sm text-text-secondary">
 @if(config('fet.contact.address'))
 <li class="group flex items-start gap-3 transition-all duration-300 hover:-translate-x-0.5">
 <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 </div>
  <span class="pt-1.5 whitespace-pre-line">{{ config('fet.contact.address') }}</span>
 </li>
 @endif
 @if(config('fet.contact.phone') && config('fet.contact.phone') !== '+880-XXXXXXXX')
 <li class="group flex items-center gap-3 transition-all duration-300 hover:-translate-x-0.5">
 <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
 </div>
 <a href="tel:{{ config('fet.contact.phone') }}" class="pt-1.5 transition-colors hover:text-fet">{{ config('fet.contact.phone') }}</a>
 </li>
 @endif
 @if(config('fet.contact.email'))
 <li class="group flex items-center gap-3 transition-all duration-300 hover:-translate-x-0.5">
 <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
 </div>
 <a href="mailto:{{ config('fet.contact.email') }}" class="pt-1.5 transition-colors hover:text-fet">{{ config('fet.contact.email') }}</a>
 </li>
 @endif
 </ul>
 </div>
 </div>

 {{-- Bottom Bar --}}
 <div class="relative my-10">
 <div class="absolute inset-0 flex items-center">
 <div class="w-full border-t border-border-light/50"></div>
 </div>
 <div class="relative flex justify-center">
 <span class="bg-surface px-4 text-xs text-text-muted">Connect with us</span>
 </div>
 </div>
 <div class="flex flex-col items-center justify-between gap-4 text-center text-sm text-text-secondary md:flex-row md:text-left">
 <p>{{ config('fet.footer.copyright') }} &middot; Crafted by <a href="https://prodo.top" target="_blank" rel="noopener" class="font-semibold text-fet transition-colors hover:text-fet-dark">ProDo</a></p>
 <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2">
 @auth
 @if(auth()->user()->isAdmin())
 <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-1.5 text-sm text-text-secondary transition-all duration-300 hover:text-fet">
 <svg class="h-3.5 w-3.5 transition-all duration-300 group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
 Admin Panel
 </a>
 @endif
 @endauth
 <a href="{{ route('privacy') }}" class="group flex items-center gap-1.5 text-sm text-text-secondary transition-all duration-300 hover:text-fet">
 <svg class="h-3.5 w-3.5 transition-all duration-300 group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
 Privacy Policy
 </a>
 <a href="{{ route('terms') }}" class="group flex items-center gap-1.5 text-sm text-text-secondary transition-all duration-300 hover:text-fet">
 <svg class="h-3.5 w-3.5 transition-all duration-300 group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
 Terms of Service
 </a>
 </div>
 </div>
 </div>
</footer>
