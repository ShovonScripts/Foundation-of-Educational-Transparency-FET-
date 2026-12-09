@extends('layouts.public')

@section('transparent-header')

@endsection

@section('title', config('fet.name'))

@push('seo')
 <x-seo
 :title="config('fet.name')"
 :description="config('fet.homepage.meta_description') ?? config('fet.description')"
 type="website"
 :schema="['@type' => 'WebPage']"
 />
@endpush

@section('content')
 @php
 $showHero = config('fet.homepage.show_hero', true);
 $showMission = config('fet.homepage.show_mission', true);
 $showCoreValues = config('fet.homepage.show_core_values', true);
 $showImpact = config('fet.homepage.show_impact', true);
 $showPrograms = config('fet.homepage.show_programs', true);
 $showEvents = config('fet.homepage.show_events', true);
 $showPen = config('fet.homepage.show_pen_articles', true);
 $showPenFeed = config('fet.homepage.show_pen_feed', true);
 $showBlog = config('fet.homepage.show_blog', true);
 $showBooks = config('fet.homepage.show_books', true);
 $showGallery = config('fet.homepage.show_gallery', true);
 $showResources = config('fet.homepage.show_resources', true);
 $showNews = config('fet.homepage.show_news_media', true);
 $showTestimonials = config('fet.homepage.show_testimonials', true);
 $showPartners = config('fet.homepage.show_partners', true);
 @endphp

 {{-- ═══════════════════════════════════════════════════════════════
 1. PREMIUM HERO
 ═══════════════════════════════════════════════════════════════ --}}
 @if($showHero)
 <x-sections.hero
 variant="home"
 :images="config('fet.homepage.hero_images')"
 :title="config('fet.homepage.hero_title') ?? 'Promoting Educational Transparency in Bangladesh'"
 :subtitle="config('fet.homepage.hero_subtitle') ?? 'Through research, advocacy, and community engagement, we are building a transparent and equitable education system for every citizen.'"
 show-scroll
 scroll-target="#content-start"
 proof="A volunteer-driven nonprofit championing educational transparency in Bangladesh since 2021"
 >
 <x-ui.button variant="gradient-accent" href="{{ route('about') }}" size="lg" pill>
 Discover Our Mission
 </x-ui.button>
 <x-ui.button variant="white" href="{{ route('contact') }}" size="lg" pill>
 Get Involved
 </x-ui.button>
 </x-sections.hero>

 {{-- Anchor target for the hero scroll cue --}}
 <div id="content-start" class="scroll-mt-24"></div>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
 2. FEATURED ON — Logo showcase
 ═══════════════════════════════════════════════════════════════ --}}
 @if(($mediaLogos ?? collect())->isNotEmpty())
 <div class="relative overflow-hidden bg-gradient-to-r from-gray-950 via-slate-900 to-gray-950 py-14">
 <x-sections.container>
 <div class="mb-10 text-center">
  <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-white/75">
 <span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span>
 Featured On
 </span>
 </div>
 </x-sections.container>
 <div class="relative overflow-hidden" x-data>
 <div
 class="flex items-center gap-20"
 style="width: max-content; animation: media-scroll 20s linear infinite; animation-play-state: running;"
 x-on:mouseenter="$el.style.animationPlayState='paused'"
 x-on:mouseleave="$el.style.animationPlayState='running'"
 >
 @foreach($mediaLogos->merge($mediaLogos) as $logo)
 @if($logo->website_url)
 <a href="{{ $logo->website_url }}" target="_blank" rel="noopener noreferrer" class="flex-shrink-0 transition-opacity duration-500 hover:opacity-80">
 @else
 <span class="flex-shrink-0 transition-opacity duration-500 hover:opacity-80">
 @endif
 @if($logo->logo)
  <img src="{{ Storage::url($logo->logo) }}" alt="{{ $logo->name }}"
  class="h-14 w-auto max-w-[180px] object-contain" loading="lazy" decoding="async">
 @else
  <span class="text-sm font-medium tracking-wide text-white/80 hover:text-white">{{ $logo->name }}</span>
 @endif
 @if($logo->website_url)
 </a>
 @else
 </span>
 @endif
 @endforeach
 </div>
 </div>
 <div class="pointer-events-none absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-gray-950 to-transparent"></div>
 <div class="pointer-events-none absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-gray-950 to-transparent"></div>
 </div>

 <style>
 @keyframes media-scroll {
 0% { transform: translateX(0); }
 100% { transform: translateX(-50%); }
 }
 </style>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
 3. IMPACT — Statistics band
 ═══════════════════════════════════════════════════════════════ --}}
 @if($showImpact && ($stats ?? []) !== [])
 <x-sections.section background="green" padding="lg" pattern>
 <x-sections.container>
 <div class="animate animate-fade-up text-center">
 <x-ui.badge variant="orange" class="mb-4 mx-auto">Impact</x-ui.badge>
 <h2 class="mt-4 text-3xl font-bold leading-tight text-white md:text-4xl">Our Impact in Numbers</h2>
  <p class="mx-auto mt-3 max-w-2xl text-base leading-relaxed text-white/80">A snapshot of the work FET has delivered for educational transparency in Bangladesh.</p>
 </div>
 <div class="mt-12">
 <x-sections.statistics :stats="$stats" variant="default" :columns="5" />
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
 4. MISSION — Pillar-based design
 ═══════════════════════════════════════════════════════════════ --}}
 @if($showMission)
 <x-sections.section background="white" padding="lg">
 <x-sections.container>
 <div class="animate animate-fade-up text-center">
 <span class="badge-green inline-block">Our Mission</span>
 <h2 class="mx-auto mt-5 max-w-4xl text-3xl font-bold leading-tight text-text-primary md:text-4xl lg:text-5xl">
 Building a <span class="text-fet">Transparent</span> & <span class="text-fet-accent">Equitable</span><br>
 Future for Education
 </h2>
 <p class="mx-auto mt-5 max-w-3xl text-base leading-relaxed text-text-secondary md:text-lg">
 We are dedicated to fostering transparency, accountability, and excellence in Bangladesh's educational landscape through research, advocacy, and community engagement.
 </p>
 </div>

 <div class="relative mt-14 before:absolute before:inset-x-0 before:top-1/2 before:h-px before:bg-border-light before:-translate-y-1/2">
 <div class="relative z-10 mx-auto flex w-max gap-6 bg-white px-6">
 <div class="h-2 w-12 rounded-full bg-fet"></div>
 <div class="h-2 w-12 rounded-full bg-fet-accent"></div>
 </div>
 </div>

 <div class="mt-14 grid gap-6 md:grid-cols-3">
 <div class="animate animate-fade-up group rounded-2xl bg-surface p-6 md:p-8 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-soft" style="--stagger-delay: 0ms">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white group-hover:scale-110">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Transparency & Accountability</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Promoting open access to information and holding institutions accountable through rigorous research and public reporting.</p>
 </div>

 <div class="animate animate-fade-up group rounded-2xl bg-surface p-6 md:p-8 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-soft" style="--stagger-delay: 100ms">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fet-accent/10 text-fet-accent-dark transition-all duration-300 group-hover:bg-fet-accent group-hover:text-white group-hover:scale-110">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Advocacy & Policy Reform</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Driving systemic change through evidence-based advocacy and collaborative policy engagement with stakeholders at all levels.</p>
 </div>

 <div class="animate animate-fade-up group rounded-2xl bg-surface p-6 md:p-8 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-soft" style="--stagger-delay: 200ms">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white group-hover:scale-110">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Community Engagement</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Building a nationwide network of educators, students, and advocates working together for meaningful educational reform.</p>
 </div>
 </div>

 {{-- CTA --}}
 <div class="mt-10 text-center animate animate-fade-up">
 <x-ui.button variant="gradient-accent" href="{{ route('about.mission') }}" size="lg" pill>
 Discover Our Vision
 <svg class="ml-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
 5. CORE VALUES
 ═══════════════════════════════════════════════════════════════ --}}
 @if($showCoreValues)
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up text-center">
 <span class="badge-orange inline-block">Core Values</span>
 <h2 class="mx-auto mt-4 max-w-2xl text-2xl font-bold text-text-primary md:text-3xl">
 What Drives Everything We Do
 </h2>
 <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-text-secondary">
 Our work is rooted in four foundational principles that guide every decision, partnership, and initiative we undertake.
 </p>
 </div>

 <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
 <div class="animate animate-fade-up group relative overflow-hidden rounded-2xl bg-white p-6 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated" style="--stagger-delay: 0ms">
 <div class="absolute inset-x-0 top-0 h-1 bg-fet transition-all duration-500 group-hover:h-2"></div>
 <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white group-hover:scale-110 group-hover:shadow-glow group-hover:shadow-fet/20">
 <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Transparency</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Open, honest communication and accountability in all educational matters.</p>
 </div>

 <div class="animate animate-fade-up group relative overflow-hidden rounded-2xl bg-white p-6 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated" style="--stagger-delay: 80ms">
 <div class="absolute inset-x-0 top-0 h-1 bg-fet-accent transition-all duration-500 group-hover:h-2"></div>
 <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-fet-accent/10 text-fet-accent-dark transition-all duration-300 group-hover:bg-fet-accent group-hover:text-white group-hover:scale-110 group-hover:shadow-glow group-hover:shadow-fet-accent/20">
 <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Innovation</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Innovative approaches to solve educational challenges and drive change.</p>
 </div>

 <div class="animate animate-fade-up group relative overflow-hidden rounded-2xl bg-white p-6 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated" style="--stagger-delay: 160ms">
 <div class="absolute inset-x-0 top-0 h-1 bg-fet transition-all duration-500 group-hover:h-2"></div>
 <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white group-hover:scale-110 group-hover:shadow-glow group-hover:shadow-fet/20">
 <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Community</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Building networks of educators, students, and advocates committed to reform.</p>
 </div>

 <div class="animate animate-fade-up group relative overflow-hidden rounded-2xl bg-white p-6 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated" style="--stagger-delay: 240ms">
 <div class="absolute inset-x-0 top-0 h-1 bg-fet-accent transition-all duration-500 group-hover:h-2"></div>
 <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white group-hover:scale-110 group-hover:shadow-glow group-hover:shadow-fet/20">
 <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">Education</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">Quality education as a fundamental right, accessible for all.</p>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  6. FEATURED PROGRAMS
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showPrograms && $programs->isNotEmpty())
  <x-sections.section background="white" id="programs">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Our Programs"
 subtitle="Initiative-driven approach to educational transparency."
 badge="Programs"
 />
 </div>
 <x-sections.grid :cols="$programs->count() === 1 ? 1 : ($programs->count() === 2 ? 2 : 3)" gap="8" class="{{ $programs->count() === 1 ? 'max-w-xl mx-auto' : '' }}">
 @foreach($programs as $i => $program)
 <div class="animate animate-fade-up group" style="--stagger-delay: {{ $i * 80 }}ms">
 <a href="{{ route('programs.detail', $program->slug) }}" class="block h-full">
 <x-ui.card variant="default" hover class="h-full transition-all duration-500 group-hover:-translate-y-1">
 @php
 $programImage = $program->thumbnail
 ? (str_starts_with($program->thumbnail, 'http') ? $program->thumbnail : Storage::disk('public')->url($program->thumbnail))
 : null;
 @endphp
 @if($programImage)
 <div class="img-zoom relative -m-px overflow-hidden rounded-t-2xl">
 <x-image :src="$programImage" :alt="$program->title" class="aspect-[16/10] w-full object-cover" :lazy="true" sizes="(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw" />
 </div>
 @endif
 <h3 class="mt-5 text-lg font-semibold text-text-primary group-hover:text-fet transition-colors">{{ $program->title }}</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">{{ $program->short_description }}</p>
 <span class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-fet opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:gap-2">
 Learn more
 <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
 </span>
 </x-ui.card>
 </a>
 </div>
 @endforeach
 </x-sections.grid>
 <div class="mt-12 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('programs') }}" size="lg" pill>
 View All Programs
 <svg class="ml-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  7. UPCOMING EVENTS
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showEvents && $events->isNotEmpty())
  <x-sections.section background="surface" id="events">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Upcoming Events"
 subtitle="Join us at our upcoming events, workshops, and community discussions."
 badge="Events"
 />
 </div>
 <div class="grid gap-6 {{ $events->count() === 1 ? 'max-w-2xl mx-auto' : 'md:grid-cols-2' }}">
 @foreach($events as $i => $event)
 <div class="animate animate-fade-up h-full" style="--stagger-delay: {{ $i * 80 }}ms">
 <a href="{{ route('events.detail', $event->slug) }}" class="group flex h-full items-stretch gap-5 overflow-hidden rounded-2xl bg-white p-5 border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated md:p-6">
 <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-fet to-fet-dark text-white shadow-lg shadow-fet/20">
 <span class="text-2xl font-bold leading-none">{{ $event->start_date?->format('d') }}</span>
 <span class="mt-1 text-xs font-semibold uppercase tracking-wide">{{ $event->start_date?->format('M') }}</span>
 </div>
 <div class="min-w-0 flex-1">
 @if($event->featured)
 <span class="badge-orange text-xs">Featured</span>
 @endif
 <h3 class="mt-1 text-base font-bold text-text-primary group-hover:text-fet transition-colors line-clamp-2">{{ $event->title }}</h3>
 @if($event->short_description)
 <p class="mt-1 text-sm leading-relaxed text-text-secondary line-clamp-2">{{ $event->short_description }}</p>
 @endif
 <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-text-muted">
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 {{ $event->start_date?->format('M d, Y') }}{{ $event->end_date ? ' – ' . $event->end_date->format('M d, Y') : '' }}
 </span>
 @if($event->venue)
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 {{ $event->venue }}
 </span>
 @endif
 </div>
 </div>
 </a>
 </div>
 @endforeach
 </div>
 <div class="mt-12 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('events') }}" size="lg" pill>
 View All Events
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  8. NEWS — Latest coverage
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showNews && $news->isNotEmpty())
  <x-sections.section background="white" id="news">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="FET News & Media Coverage"
 subtitle="Latest updates and featured press coverage."
 badge="News"
 />
 </div>

 <div class="grid gap-8 lg:grid-cols-3">
 @foreach($news as $i => $item)
 <div class="animate animate-fade-up group" style="--stagger-delay: {{ $i * 80 }}ms">
 <a href="{{ route('news.detail', $item->slug) }}" class="block h-full overflow-hidden rounded-2xl bg-white border border-border-light/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated">
 @if($item->featured_image)
 <div class="aspect-[16/9] overflow-hidden">
  <x-image :src="$item->featured_image" :alt="$item->title" class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105" :lazy="true" sizes="(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw" />
 </div>
 @endif
 <div class="p-5">
 @if($item->featured)
 <span class="badge-green text-xs">New</span>
 @endif
 <h3 class="mt-2 text-sm font-semibold text-text-primary group-hover:text-fet transition-colors line-clamp-2">{{ $item->title }}</h3>
 <p class="mt-1 text-xs text-text-secondary line-clamp-2">{{ $item->excerpt }}</p>
 <div class="mt-3 flex items-center gap-2 text-xs text-text-muted">
 @if($item->news_source)
 <span>{{ $item->news_source }}</span>
 <span>·</span>
 @endif
 <span>{{ $item->published_at?->format('M d, Y') }}</span>
 </div>
 </div>
 </a>
 </div>
 @endforeach
 </div>

 <div class="mt-12 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('news') }}" size="lg" pill>
 All News & Coverage
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  9. LATEST PEN ARTICLES — Editorial layout
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showPen && $penArticles->isNotEmpty())
  <x-sections.section background="surface" id="pen">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="PEN Initiative"
 subtitle="Positive Education for Nation — latest perspectives."
 badge="PEN"
 />
 </div>
 <div class="grid gap-8 lg:grid-cols-3">
 <div class="lg:col-span-2">
 @php $featured = $penArticles->shift() @endphp
 @if($featured)
 <a href="{{ route('pen.detail', $featured->slug) }}" class="group block overflow-hidden rounded-3xl bg-white border border-border-light/50 transition-all duration-500 hover:-translate-y-1 hover:shadow-elevated">
 @if($featured->featured_image)
 <div class="aspect-[16/9] overflow-hidden">
  <x-image :src="$featured->featured_image" :alt="$featured->title" class="h-full w-full object-cover transition-all duration-700 group-hover:scale-105" :lazy="true" sizes="(max-width: 767px) 100vw, (max-width: 1023px) 100vw, 66vw" />
 </div>
 @endif
 <div class="p-6 md:p-8">
 <span class="badge-green text-xs">{{ $featured->category?->name ?? 'Article' }}</span>
 <h3 class="mt-3 text-xl font-bold text-text-primary md:text-2xl group-hover:text-fet transition-colors">{{ $featured->title }}</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary line-clamp-3">{{ $featured->excerpt }}</p>
 <div class="mt-4 flex items-center gap-4 text-xs text-text-muted">
 <span>{{ $featured->author?->name }}</span>
 <span>{{ $featured->published_at?->format('M d, Y') }}</span>
 </div>
 </div>
 </a>
 @endif
 </div>
 <div class="space-y-6">
 @foreach($penArticles as $i => $article)
 <a href="{{ route('pen.detail', $article->slug) }}" class="group block animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <div class="flex gap-4">
 @if($article->featured_image)
 <div class="shrink-0 h-20 w-20 overflow-hidden rounded-2xl">
  <x-image :src="$article->featured_image" :alt="$article->title" class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105" :lazy="true" sizes="80px" />
 </div>
 @endif
 <div class="min-w-0 flex-1">
 <h4 class="text-sm font-semibold text-text-primary group-hover:text-fet transition-colors line-clamp-2">{{ $article->title }}</h4>
 <p class="mt-1 text-xs text-text-muted">{{ $article->published_at?->format('M d, Y') }} · {{ $article->author?->name }}</p>
 </div>
 </div>
 </a>
 @endforeach
 </div>
 </div>
  <div class="mt-12 text-center animate animate-fade-up">
  <x-ui.button variant="outline" href="{{ route('pen') }}" size="lg" pill>
  All PEN Articles
  </x-ui.button>
  </div>
  </x-sections.container>
  </x-sections.section>
  @endif

 {{-- ═══════════════════════════════════════════════════════════════
  10. LATEST BLOG — Magazine style
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showBlog && $blogs->isNotEmpty())
  <x-sections.section background="white" id="blog">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="From Our Blog"
 subtitle="Insights, analysis, and stories on educational transparency."
 badge="Blog"
 />
 </div>

 @php $featured = $blogs->shift(); @endphp

 @if($featured)
 <div class="animate animate-fade-up">
 <a href="{{ route('blog.post', $featured->slug) }}" class="group relative block overflow-hidden rounded-3xl bg-white border border-border-light/50 transition-all duration-500 hover:-translate-y-1 hover:shadow-elevated">
 <div class="grid md:grid-cols-2">
 @if($featured->featured_image)
 <div class="aspect-[4/3] md:aspect-auto overflow-hidden">
  <x-image :src="$featured->featured_image" :alt="$featured->title"
  class="h-full w-full object-cover transition-all duration-700 group-hover:scale-105" :lazy="true" sizes="(max-width: 767px) 100vw, 50vw" />
 </div>
 @endif
 <div class="flex flex-col justify-center p-6 md:p-10">
 <span class="inline-block w-fit rounded-full bg-fet/10 px-3 py-1 text-xs font-semibold text-fet">
 {{ $featured->category?->name ?? 'Featured Article' }}
 </span>
 <h3 class="mt-3 text-xl font-bold text-text-primary md:text-2xl lg:text-3xl group-hover:text-fet transition-colors">{{ $featured->title }}</h3>
 <p class="mt-3 text-sm leading-relaxed text-text-secondary line-clamp-3">{{ $featured->excerpt }}</p>
 <div class="mt-4 flex items-center gap-3 text-xs text-text-muted">
 <span class="font-medium text-text-primary">{{ $featured->author?->name }}</span>
 <span>·</span>
 <span>{{ $featured->published_at?->format('M d, Y') }}</span>
 </div>
 </div>
 </div>
 </a>
 </div>
 @endif

 @if($blogs->isNotEmpty())
 <div class="mt-8 grid gap-6 md:grid-cols-3">
 @foreach($blogs as $i => $post)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <a href="{{ route('blog.post', $post->slug) }}" class="group block h-full overflow-hidden rounded-2xl bg-white border border-border-light/50 transition-all duration-500 hover:-translate-y-1 hover:shadow-elevated">
 @if($post->featured_image)
 <div class="aspect-[16/10] overflow-hidden">
  <x-image :src="$post->featured_image" :alt="$post->title"
  class="h-full w-full object-cover transition-all duration-700 group-hover:scale-105" :lazy="true" sizes="(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 33vw" />
 </div>
 @endif
 <div class="p-5">
 <span class="text-xs font-semibold uppercase tracking-wide text-fet">{{ $post->category?->name ?? 'Article' }}</span>
 <h3 class="mt-2 text-base font-bold text-text-primary group-hover:text-fet transition-colors line-clamp-2">{{ $post->title }}</h3>
 <p class="mt-2 text-sm text-text-secondary line-clamp-2">{{ $post->excerpt }}</p>
 <div class="mt-3 flex items-center gap-2 text-xs text-text-muted">
 <span>{{ $post->author?->name }}</span>
 <span>·</span>
 <span>{{ $post->published_at?->format('M d, Y') }}</span>
 </div>
 </div>
 </a>
 </div>
 @endforeach
 </div>
 @endif

 <div class="mt-12 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('blog') }}" size="lg" pill>
 Read Our Blog
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  11. VIDEO NEWS — Thumbnail marquee
  ═══════════════════════════════════════════════════════════════ --}}
  @if(($videos ?? collect())->isNotEmpty())
  <x-sections.section background="white" padding="none" id="videos">
 <div class="relative bg-gradient-to-br from-fet to-fet-dark overflow-hidden">
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-10"></div>
 <div class="pointer-events-none absolute -left-20 -top-20 h-60 w-60 rounded-full bg-fet-accent/20 blur-[120px]"></div>
 <div class="pointer-events-none absolute -bottom-20 -right-20 h-60 w-60 rounded-full bg-white/10 blur-[120px]"></div>
 <x-sections.container>
 <div class="relative z-10 py-16 md:py-20">
 <div class="animate animate-fade-up text-center">
 <x-ui.badge variant="orange" class="mb-4 mx-auto">Videos</x-ui.badge>
 <h2 class="mt-4 text-3xl font-bold leading-tight text-white md:text-4xl">FET in Motion</h2>
 <p class="mx-auto mt-3 max-w-2xl text-base leading-relaxed text-white">Watch our journey of transformation and impact across Bangladesh.</p>
 </div>

 <div class="relative mt-12 overflow-hidden" style="-webkit-mask:linear-gradient(90deg,transparent 0,#000 5%,#000 95%,transparent 100%);mask:linear-gradient(90deg,transparent 0,#000 5%,#000 95%,transparent 100%)">
 <div class="flex items-center gap-4" style="width:max-content;animation:video-scroll 30s linear infinite" x-data x-on:mouseenter="$el.style.animationPlayState='paused'" x-on:mouseleave="$el.style.animationPlayState='running'">
 @foreach($videos->merge($videos) as $video)
 <a href="{{ route('videos.show', $video->slug) }}" class="block flex-shrink-0">
 <div class="relative h-52 w-84 overflow-hidden rounded-lg bg-black">
 @if($video->thumbnail_url)
  <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
 @elseif($video->youtube_id)
  <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/hqdefault.jpg" alt="{{ $video->title }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
 @endif
 </div>
 </a>
 @endforeach
 </div>
 </div>
 </div>
 </x-sections.container>
 </div>
 </x-sections.section>

 <style>
 @keyframes video-scroll {
 0% { transform: translateX(0); }
 100% { transform: translateX(-50%); }
 }
  </style>
  @endif

  {{-- ═══════════════════════════════════════════════════════════════
  12. PEN FEED — Community discussion
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showPenFeed && ($penFeedPosts ?? collect())->isNotEmpty())
  <x-sections.section background="surface" id="pen-feed">
  <x-sections.container>
  <div class="animate animate-fade-up">
  <x-sections.section-heading
  title="Community Discussion"
  subtitle="Join the PEN Feed — share your thoughts on positive education for the nation."
  badge="PEN Feed"
  />
  </div>

  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
  @foreach($penFeedPosts as $i => $feedPost)
  <div class="animate animate-fade-up flex flex-col rounded-2xl border border-border-light/50 bg-white p-6 shadow-soft" style="--stagger-delay: {{ $i * 80 }}ms">
  <div class="flex items-center gap-3">
  <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-fet/10 text-sm font-bold text-fet">
  {{ strtoupper(substr($feedPost->user?->name ?? 'U', 0, 2)) }}
  </div>
  <div class="min-w-0">
  <p class="truncate text-sm font-semibold text-text-primary">{{ $feedPost->user?->name }}</p>
  <p class="text-xs text-text-muted">{{ $feedPost->created_at->diffForHumans() }}</p>
  </div>
  </div>
  <p class="mt-4 flex-1 text-sm leading-relaxed text-text-secondary whitespace-pre-wrap line-clamp-4">{{ $feedPost->body }}</p>
  <div class="mt-4 flex items-center gap-4 border-t border-border-light/50 pt-3 text-xs font-medium text-text-muted">
  <span class="inline-flex items-center gap-1.5">
  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
  {{ $feedPost->likes_count }}
  </span>
  <span class="inline-flex items-center gap-1.5">
  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
  {{ $feedPost->comments_count }}
  </span>
  </div>
  </div>
  @endforeach
  </div>

  <div class="mt-12 text-center animate animate-fade-up">
  <x-ui.button variant="primary" href="{{ route('pen.feed') }}" size="lg" pill>
  Join the Discussion
  </x-ui.button>
  </div>
  </x-sections.container>
  </x-sections.section>
  @endif

  {{-- ═══════════════════════════════════════════════════════════════
  13. BOOKS — Carousel-ready premium cards
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showBooks && $books->isNotEmpty())
  <x-sections.section background="white" id="books">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Books & Publications"
 subtitle="Explore our published research and educational materials."
 badge="Books"
 />
 </div>

 <div class="relative mt-10 -mx-4 md:-mx-6 lg:-mx-8">
 <div class="flex gap-6 overflow-x-auto px-4 pb-4 md:px-6 lg:px-8 snap-x snap-mandatory" style="-ms-overflow-style:none;scrollbar-width:none">
 <div class="shrink-0" style="width:1px"></div>
 @foreach($books as $i => $book)
 <div class="animate animate-fade-up shrink-0 snap-start" style="--stagger-delay: {{ $i * 60 }}ms">
 <a href="{{ route('books.detail', $book->slug) }}" class="group block w-48 md:w-56">
 <div class="relative aspect-[3/4] overflow-hidden rounded-2xl bg-gradient-to-br from-fet/5 to-fet-accent/5 border border-border-light/50 transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-elevated">
 @if($book->cover_image)
  <x-image :src="$book->cover_image" :alt="$book->title"
  class="h-full w-full object-cover transition-all duration-700 group-hover:scale-105" :lazy="true" sizes="(max-width: 767px) 192px, 224px" />
 @else
 <div class="flex h-full items-center justify-center">
 <svg class="h-16 w-16 text-fet/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
 </div>
 @endif
 <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 transition-all duration-500 group-hover:opacity-100"></div>
 <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-2 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
 <span class="text-xs font-medium text-white/80">View Details</span>
 </div>
 </div>
 <h3 class="mt-3 text-sm font-semibold text-text-primary group-hover:text-fet transition-colors line-clamp-2">{{ $book->title }}</h3>
 @if($book->author_name)
 <p class="mt-0.5 text-xs text-text-muted">{{ $book->author_name }}</p>
 @endif
 </a>
 </div>
 @endforeach
 </div>
 </div>

 <style>
 .overflow-x-auto::-webkit-scrollbar { display: none; }
 </style>

 <div class="mt-10 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('books') }}" size="lg" pill>
 Browse All Publications
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  14. RESOURCES — Document cards
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showResources && $resources->isNotEmpty())
  <x-sections.section background="surface" id="resources">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Resources"
 subtitle="Downloadable research reports, guides, and toolkits."
 badge="Resources"
 />
 </div>
 <div class="mx-auto max-w-3xl space-y-3">
 @foreach($resources->take(5) as $i => $resource)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 60 }}ms">
 <a href="{{ route('resources.detail', $resource->slug) }}" class="group flex items-center gap-4 rounded-2xl bg-white p-4 border border-border-light/50 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-soft md:p-5">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet transition-all duration-300 group-hover:bg-fet group-hover:text-white">
 @if($resource->file_type === 'pdf')
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
 @else
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
 @endif
 </div>
 <div class="min-w-0 flex-1">
 <h3 class="text-sm font-semibold text-text-primary group-hover:text-fet transition-colors">{{ $resource->title }}</h3>
 <p class="mt-0.5 text-xs text-text-secondary line-clamp-1">{{ $resource->short_description }}</p>
 </div>
 <div class="hidden shrink-0 items-center gap-3 text-xs text-text-muted sm:flex">
 @if($resource->file_type)
 <span class="badge-gray">{{ strtoupper($resource->file_type) }}</span>
 @endif
 @if($resource->file_size)
 <span>{{ number_format($resource->file_size / 1048576, 1) }} MB</span>
 @endif
 @if($resource->download_count)
 <span>{{ $resource->download_count }} downloads</span>
 @endif
 </div>
 <svg class="h-5 w-5 shrink-0 text-text-muted transition-all duration-300 group-hover:translate-x-1 group-hover:text-fet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
 </a>
 </div>
 @endforeach
 </div>
 <div class="mt-12 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('resources') }}" size="lg" pill>
 Browse All Resources
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  15. GALLERY — Masonry style
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showGallery && $galleryAlbums->isNotEmpty())
  <x-sections.section background="white" id="gallery">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Photo Gallery"
 subtitle="Moments from our events and community activities."
 badge="Gallery"
 />
 </div>
 <div class="columns-1 gap-4 sm:columns-2 lg:columns-3 xl:columns-4 space-y-4">
 @foreach($galleryAlbums as $i => $album)
 <div class="animate animate-fade-up break-inside-avoid group relative" style="--stagger-delay: {{ ($i % 8) * 60 }}ms">
 <a href="{{ route('gallery.detail', $album->slug) }}" class="block overflow-hidden rounded-2xl">
 @if($album->cover_image)
  <x-image :src="$album->cover_image" :alt="$album->title" class="w-full transition-all duration-700 group-hover:scale-105" :lazy="true" sizes="(max-width: 639px) 100vw, (max-width: 1023px) 50vw, (max-width: 1279px) 33vw, 25vw" />
 @else
 <div class="flex h-48 items-center justify-center bg-gradient-to-br from-fet/5 to-fet-accent/5 rounded-2xl">
 <svg class="h-10 w-10 text-fet/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 </div>
 @endif
 <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/25 via-transparent to-transparent p-4 opacity-0 transition-all duration-300 group-hover:opacity-100">
 <div>
 <h3 class="text-sm font-semibold text-white">{{ $album->title }}</h3>
 <p class="text-xs text-white/60">{{ $album->published_at?->format('Y') }}</p>
 </div>
 </div>
 </a>
 </div>
 @endforeach
 </div>
 <div class="mt-12 text-center animate animate-fade-up">
 <x-ui.button variant="outline" href="{{ route('gallery') }}" size="lg" pill>
 View Full Gallery
 </x-ui.button>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  16. TESTIMONIALS — Elegant quote cards
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showTestimonials && $testimonials->isNotEmpty())
  <x-sections.section background="surface" id="testimonials">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="What People Say"
 subtitle="Voices from our community and partners."
 badge="Testimonials"
 />
 </div>
 <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
 @foreach($testimonials as $i => $testimonial)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 100 }}ms">
 <x-cards.testimonial-card
 :quote="$testimonial->quote"
 :author="$testimonial->name"
 :position="$testimonial->designation . ($testimonial->organization ? ', ' . $testimonial->organization : '')"
 :image="$testimonial->photo"
 />
 </div>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  17. PARTNERS — Standard logo grid
  ═══════════════════════════════════════════════════════════════ --}}
  @if($showPartners && $partners->isNotEmpty())
  <x-sections.section background="white" id="partners">
 <x-sections.container>
 <div class="animate animate-fade-up text-center">
 <x-sections.section-heading
 title="Our Partners"
 subtitle="Organizations that support our mission."
 badge="Partners"
 />
 </div>
 <div class="mt-10 grid grid-cols-2 gap-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
 @foreach($partners as $partner)
 <a href="{{ $partner->website_url ?? '#' }}" target="_blank" rel="noopener noreferrer"
 class="flex items-center justify-center rounded-2xl border border-border-light/50 bg-white p-6 transition-all duration-300 grayscale hover:grayscale-0 hover:border-fet/20 hover:shadow-soft hover:-translate-y-0.5">
 @if($partner->logo)
 <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
 class="h-10 w-auto max-w-full object-contain md:h-12" loading="lazy">
 @else
 <span class="text-sm font-semibold text-text-muted text-center">{{ $partner->name }}</span>
 @endif
 </a>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  18. COLLABORATE PARTNERS
 ═══════════════════════════════════════════════════════════════ --}}
 @if($showPartners && $collaborators->isNotEmpty())
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up text-center">
 <x-sections.section-heading
 title="Collaborate Partners"
 subtitle="Organizations we collaborate with to drive change."
 badge="Collaborators"
 />
 </div>
 <div class="mt-10 grid grid-cols-2 gap-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
  @foreach($collaborators as $partner)
  <a href="{{ $partner->website_url ?? '#' }}" target="_blank" rel="noopener noreferrer"
  class="flex items-center justify-center rounded-2xl border border-border-light/50 bg-white p-6 transition-all duration-300 grayscale hover:grayscale-0 hover:border-fet/20 hover:shadow-soft hover:-translate-y-0.5">
  @if($partner->logo)
  <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
  class="h-10 w-auto max-w-full object-contain md:h-12" loading="lazy" decoding="async">
 @else
 <span class="text-sm font-semibold text-text-muted text-center">{{ $partner->name }}</span>
 @endif
 </a>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- ═══════════════════════════════════════════════════════════════
  19. CLOSING CTA — Get involved
 ═══════════════════════════════════════════════════════════════ --}}
 <x-sections.section background="none">
 <x-sections.container>
 <x-sections.cta
 title="Ready to Make a Difference?"
 subtitle="Whether you want to volunteer, collaborate, or support our work, there are many ways to get involved with FET."
 variant="green"
 >
 <x-ui.button variant="white" href="{{ route('contact') }}" size="lg" pill>
 Get Involved
 </x-ui.button>
 <x-ui.button variant="gradient-accent" href="{{ route('about') }}" size="lg" pill>
 Learn About Us
 </x-ui.button>
 </x-sections.cta>
 </x-sections.container>
 </x-sections.section>

  <x-popup-ad />

  {{-- ═══════════════════════════════════════════════════════════════
  20. QUICK NAV — Sticky section dock with scroll-spy
  ═══════════════════════════════════════════════════════════════ --}}
  @php
  $quickLinks = [];
  if ($showPrograms && $programs->isNotEmpty()) { $quickLinks['programs'] = 'Programs'; }
  if ($showEvents && $events->isNotEmpty()) { $quickLinks['events'] = 'Events'; }
  if ($showNews && $news->isNotEmpty()) { $quickLinks['news'] = 'News'; }
  if ($showPen && $penArticles->isNotEmpty()) { $quickLinks['pen'] = 'PEN'; }
  if ($showBlog && $blogs->isNotEmpty()) { $quickLinks['blog'] = 'Blog'; }
  if (($videos ?? collect())->isNotEmpty()) { $quickLinks['videos'] = 'Videos'; }
  if ($showPenFeed && ($penFeedPosts ?? collect())->isNotEmpty()) { $quickLinks['pen-feed'] = 'Feed'; }
  if ($showBooks && $books->isNotEmpty()) { $quickLinks['books'] = 'Books'; }
  if ($showResources && $resources->isNotEmpty()) { $quickLinks['resources'] = 'Resources'; }
  if ($showGallery && $galleryAlbums->isNotEmpty()) { $quickLinks['gallery'] = 'Gallery'; }
  if ($showPartners && $partners->isNotEmpty()) { $quickLinks['partners'] = 'Partners'; }
  @endphp

  @if(count($quickLinks) > 1)
  <nav
  x-data="quickNav()"
  x-show="sections.length"
  role="navigation"
  aria-label="Section navigation"
  class="fixed right-4 top-1/2 -translate-y-1/2 z-50 hidden lg:flex flex-col gap-3"
  >
  <template x-for="section in sections" :key="section">
  <button @click="scrollTo(section)" class="group relative flex items-center justify-center w-5 h-5">
  <span
  class="absolute w-3 h-3 rounded-full transition-all duration-300"
  :class="activeSection === section
  ? 'bg-orange-500 scale-100 shadow-[0_0_8px_rgba(249,115,22,0.5)]'
  : 'bg-black/40 scale-75 group-hover:scale-100 group-hover:bg-black/70'"
  ></span>
  <span
  class="absolute right-full mr-3 px-2 py-1 rounded-lg bg-white text-black text-xs whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none capitalize backdrop-blur-sm border border-gray-300 shadow-sm"
  x-text="label(section)"
  ></span>
  </button>
  </template>
  </nav>

  @push('scripts')
  <script nonce="{{ $cspNonce }}">
  document.addEventListener('alpine:init', () => {
  Alpine.data('quickNav', () => ({
  sections: {!! Js::from(array_keys($quickLinks)) !!},
  labelsMap: {!! Js::from($quickLinks) !!},
  activeSection: '',
  observer: null,

  init() {
  const targets = this.sections.map(id => document.getElementById(id)).filter(Boolean);
  this.observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
  if (entry.isIntersecting) this.activeSection = entry.target.id;
  });
  }, { rootMargin: '-45% 0px -50% 0px' });
  targets.forEach(target => this.observer.observe(target));
  },

  destroy() {
  if (this.observer) this.observer.disconnect();
  },

  label(section) {
  return this.labelsMap[section] || section;
  },

  scrollTo(section) {
  const el = document.getElementById(section);
  if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  },
  }));
  });
  </script>
  @endpush
  @endif
@endsection
