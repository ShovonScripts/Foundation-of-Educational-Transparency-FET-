@extends('admin.layouts.app')

@section('title', 'Page Settings')
@section('breadcrumb', 'Page Settings')

@section('content')
 <div class="space-y-10">
 <div class="flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Page Settings</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage the content and appearance of every public page on your site.</p>
 </div>
 </div>

 {{-- Main Pages --}}
 <section>
 <div class="mb-5 flex items-center gap-3">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Main Pages</h2>
 <p class="text-xs text-gray-500 ">Core site pages — homepage, about, programs, and contact.</p>
 </div>
 </div>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
 <x-admin-page-settings-card
 title="Homepage"
 description="Hero content, slideshow images, featured sections, and section visibility toggles."
 icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
 :hero="config('fet.homepage.hero_title')"
 href="{{ route('admin.pages.home') }}"
 />
 <x-admin-page-settings-card
 title="About"
 description="Hero content, overview, mission & vision, CTA section, and hero background images."
 icon="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
 :hero="config('fet.about.hero_title')"
 href="{{ route('admin.pages.about') }}"
 />
 <x-admin-page-settings-card
 title="Programs"
 description="Hero content, section heading, listing preferences, and hero background images."
 icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
 :hero="config('fet.programs.hero_title')"
 href="{{ route('admin.pages.programs') }}"
 />
 <x-admin-page-settings-card
 title="Contact"
 description="Hero content, hero background images, and contact information displayed on the page."
 icon="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
 :hero="config('fet.contact.hero_title')"
 href="{{ route('admin.pages.contact') }}"
 />
 </div>
 </section>

 {{-- Media Pages --}}
 <section>
 <div class="mb-5 flex items-center gap-3">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20l5-5-5-5M14 20l5-5-5-5M9 20l5-5-5-5M4 20l5-5-5-5"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Media Pages</h2>
 <p class="text-xs text-gray-500 ">Blog, news, gallery, and resource pages with their own content settings.</p>
 </div>
 </div>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
 <x-admin-page-settings-card
 title="Blog"
 description="Hero content, section heading, posts per page, and hero background images."
 icon="M19 20l5-5-5-5M14 20l5-5-5-5M9 20l5-5-5-5M4 20l5-5-5-5"
 :hero="config('fet.blog.hero_title')"
 href="{{ route('admin.pages.media.blog') }}"
 />
 <x-admin-page-settings-card
 title="News"
 description="Hero content, section heading, news per page, and hero background images."
 icon="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"
 :hero="config('fet.news.hero_title')"
 href="{{ route('admin.pages.media.news') }}"
 />
 <x-admin-page-settings-card
 title="Gallery"
 description="Hero content, section heading, albums per page, and hero background images."
 icon="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
 :hero="config('fet.gallery.hero_title')"
 href="{{ route('admin.pages.media.gallery') }}"
 />
 <x-admin-page-settings-card
 title="Resources"
 description="Hero content, section heading, resources per page, and hero background images."
 icon="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
 :hero="config('fet.resources.hero_title')"
 href="{{ route('admin.pages.media.resources') }}"
 />
 </div>
 </section>

 {{-- Content Pages --}}
 <section>
 <div class="mb-5 flex items-center gap-3">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">Content Pages</h2>
 <p class="text-xs text-gray-500 ">Events, books, and PEN initiative pages with listing and hero settings.</p>
 </div>
 </div>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
 <x-admin-page-settings-card
 title="Events"
 description="Hero content, section heading, events per page, and hero background images."
 icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
 :hero="config('fet.events.hero_title')"
 href="{{ route('admin.pages.events') }}"
 />
 <x-admin-page-settings-card
 title="Books"
 description="Hero content, section heading, books per page, and hero background images."
 icon="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
 :hero="config('fet.books.hero_title')"
 href="{{ route('admin.pages.books') }}"
 />
 <x-admin-page-settings-card
 title="PEN"
 description="Hero content, section heading, articles per page, and hero background images."
 icon="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
 :hero="config('fet.pen.hero_title')"
 href="{{ route('admin.pages.pen') }}"
 />
 </div>
 </section>

 {{-- User & Auth Pages --}}
 <section>
 <div class="mb-5 flex items-center gap-3">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-semibold text-gray-900 ">User & Auth Pages</h2>
 <p class="text-xs text-gray-500 ">Login, registration, and user profile page hero settings.</p>
 </div>
 </div>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
 <x-admin-page-settings-card
 title="Login"
 description="Hero content and hero background images for the sign-in page."
 icon="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"
 :hero="config('fet.login.hero_title')"
 href="{{ route('admin.pages.login') }}"
 />
 <x-admin-page-settings-card
 title="Register"
 description="Hero content and hero background images for the account creation page."
 icon="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"
 :hero="config('fet.register.hero_title')"
 href="{{ route('admin.pages.register') }}"
 />
 <x-admin-page-settings-card
 title="Profile"
 description="Hero content and hero background images for the user profile page."
 icon="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
 :hero="config('fet.profile.hero_title')"
 href="{{ route('admin.pages.profile') }}"
 />
 </div>
 </section>
 </div>
@endsection
