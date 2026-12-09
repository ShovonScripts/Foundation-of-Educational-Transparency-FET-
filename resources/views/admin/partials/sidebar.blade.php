<aside
 x-show="sidebar"
 x-transition:enter="transition-transform ease-out duration-200"
 x-transition:enter-start="-translate-x-full"
 x-transition:enter-end="translate-x-0"
 x-transition:leave="transition-transform ease-in duration-200"
 x-transition:leave-start="translate-x-0"
 x-transition:leave-end="-translate-x-full"
 class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-gray-200 bg-white lg:static lg:translate-x-0"
>
 <div class="flex h-16 items-center gap-3 border-b border-gray-200 px-6 ">
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fet text-white shadow-sm">
 <span class="text-lg font-bold">F</span>
 </div>
 <div>
 <p class="text-sm font-semibold text-gray-900 ">{{ config('fet.short_name') }}</p>
 <p class="text-xs text-gray-500 ">Admin Panel</p>
 </div>
 </div>

 @auth
 @if(auth()->user()->isAdmin())
 <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

 {{-- Content --}}
 <div class="px-3 pb-1 pt-2 text-xs font-semibold uppercase tracking-wider text-gray-400 ">Content</div>

 <x-admin-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
 Dashboard
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.pages.index') }}" :active="request()->routeIs('admin.pages.*') && !request()->routeIs('admin.pages.home*') && !request()->routeIs('admin.pages.about*') && !request()->routeIs('admin.pages.programs*') && !request()->routeIs('admin.pages.login*') && !request()->routeIs('admin.pages.register*') && !request()->routeIs('admin.pages.profile*') && !request()->routeIs('admin.pages.media.*') && !request()->routeIs('admin.pages.contact*') && !request()->routeIs('admin.pages.events*') && !request()->routeIs('admin.pages.books*') && !request()->routeIs('admin.pages.pen*')" icon="M4 6h16M4 12h16M4 18h16">
 Pages
 </x-admin-nav-link>

 <x-sidebar-collapsible label="Blog" :open="request()->routeIs('admin.blog.*') || request()->routeIs('admin.blog-categories.*') || request()->routeIs('admin.blog-tags.*')" icon="M19 20l5-5-5-5M14 20l5-5-5-5M9 20l5-5-5-5M4 20l5-5-5-5">
 <x-admin-nav-link href="{{ route('admin.blog.index') }}" :active="request()->routeIs('admin.blog.index') || request()->routeIs('admin.blog.create') || request()->routeIs('admin.blog.edit')">
 All Posts
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.blog-categories.index') }}" :active="request()->routeIs('admin.blog-categories.*')">
 Categories
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.blog-tags.index') }}" :active="request()->routeIs('admin.blog-tags.*')">
 Tags
 </x-admin-nav-link>
 </x-sidebar-collapsible>

 <x-admin-nav-link href="{{ route('admin.programs.index') }}" :active="request()->routeIs('admin.programs.*')" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
 Programs
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.events.index') }}" :active="request()->routeIs('admin.events.*')" icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
 Events
 </x-admin-nav-link>

 <x-sidebar-collapsible label="PEN" :open="request()->routeIs('admin.pen.*') || request()->routeIs('admin.pen-categories.*') || request()->routeIs('admin.pen-feed.*')" icon="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
 <x-admin-nav-link href="{{ route('admin.pen.index') }}" :active="request()->routeIs('admin.pen.index') || request()->routeIs('admin.pen.create') || request()->routeIs('admin.pen.edit') || request()->routeIs('admin.pen.preview')">
 All Articles
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.pen-categories.index') }}" :active="request()->routeIs('admin.pen-categories.*')">
 Categories
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.pen-feed.index') }}" :active="request()->routeIs('admin.pen-feed.*')">
 Feed
 </x-admin-nav-link>
 </x-sidebar-collapsible>

 <x-sidebar-collapsible label="Books" :open="request()->routeIs('admin.books.*') || request()->routeIs('admin.book-categories.*')" icon="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
 <x-admin-nav-link href="{{ route('admin.books.index') }}" :active="request()->routeIs('admin.books.index') || request()->routeIs('admin.books.create') || request()->routeIs('admin.books.edit') || request()->routeIs('admin.books.preview')">
 All Books
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.book-categories.index') }}" :active="request()->routeIs('admin.book-categories.*')">
 Categories
 </x-admin-nav-link>
 </x-sidebar-collapsible>

 <x-sidebar-collapsible label="Resources" :open="request()->routeIs('admin.resources.*') || request()->routeIs('admin.resource-categories.*')" icon="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z">
 <x-admin-nav-link href="{{ route('admin.resources.index') }}" :active="request()->routeIs('admin.resources.index') || request()->routeIs('admin.resources.create') || request()->routeIs('admin.resources.edit') || request()->routeIs('admin.resources.preview')">
 All Resources
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.resource-categories.index') }}" :active="request()->routeIs('admin.resource-categories.*')">
 Categories
 </x-admin-nav-link>
 </x-sidebar-collapsible>

 <x-admin-nav-link href="{{ route('admin.gallery.index') }}" :active="request()->routeIs('admin.gallery.*')" icon="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
 Gallery
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.news.index') }}" :active="request()->routeIs('admin.news.*')" icon="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
 FET News
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.video-news.index') }}" :active="request()->routeIs('admin.video-news.*')" icon="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
  Video News
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.announcements.index') }}" :active="request()->routeIs('admin.announcements.*')" icon="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
  Announcements
 </x-admin-nav-link>

 {{-- Engagement --}}
 <div class="border-t border-gray-200 px-3 pb-1 pt-4 mt-4 ">
 <div class="text-xs font-semibold uppercase tracking-wider text-gray-400 ">Engagement</div>
 </div>

 <x-sidebar-collapsible label="Partners" :open="request()->routeIs('admin.partners.*') || request()->routeIs('admin.collaborate-partners.*')" icon="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
 <x-admin-nav-link href="{{ route('admin.partners.index') }}" :active="request()->routeIs('admin.partners.*')">
 Partners
 </x-admin-nav-link>
 <x-admin-nav-link href="{{ route('admin.collaborate-partners.index') }}" :active="request()->routeIs('admin.collaborate-partners.*')">
 Collaborate Partners
 </x-admin-nav-link>
 </x-sidebar-collapsible>

 <x-admin-nav-link href="{{ route('admin.testimonials.index') }}" :active="request()->routeIs('admin.testimonials.*')" icon="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
 Testimonials
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.faqs.index') }}" :active="request()->routeIs('admin.faqs.*')" icon="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z">
 FAQs
 </x-admin-nav-link>

 {{-- Communication --}}
 <div class="border-t border-gray-200 px-3 pb-1 pt-4 mt-4 ">
 <div class="text-xs font-semibold uppercase tracking-wider text-gray-400 ">Communication</div>
 </div>

 <x-admin-nav-link href="{{ route('admin.contacts.index') }}" :active="request()->routeIs('admin.contacts.*')" icon="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
 Contacts
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.newsletter.index') }}" :active="request()->routeIs('admin.newsletter.*')" icon="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12">
 Newsletter
 </x-admin-nav-link>

 {{-- Administration --}}
 <div class="border-t border-gray-200 px-3 pb-1 pt-4 mt-4 ">
 <div class="text-xs font-semibold uppercase tracking-wider text-gray-400 ">Administration</div>
 </div>

 <x-admin-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')" icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
 Users
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.admins.index') }}" :active="request()->routeIs('admin.admins.*')" icon="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z">
 Admins
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.activity-logs.index') }}" :active="request()->routeIs('admin.activity-logs.*')" icon="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
 Activity Logs
 </x-admin-nav-link>

 {{-- Configuration --}}
 <div class="border-t border-gray-200 px-3 pb-1 pt-4 mt-4 ">
 <div class="text-xs font-semibold uppercase tracking-wider text-gray-400 ">Configuration</div>
 </div>

 <x-admin-nav-link href="{{ route('admin.page-settings.index') }}" :active="request()->routeIs('admin.page-settings*') || request()->routeIs('admin.pages.home*') || request()->routeIs('admin.pages.about*') || request()->routeIs('admin.pages.programs*') || request()->routeIs('admin.pages.login*') || request()->routeIs('admin.pages.register*') || request()->routeIs('admin.pages.profile*') || request()->routeIs('admin.pages.media.*') || request()->routeIs('admin.pages.contact*') || request()->routeIs('admin.pages.events*') || request()->routeIs('admin.pages.books*') || request()->routeIs('admin.pages.pen*')" icon="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
 Page Settings
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.seo') }}" :active="request()->routeIs('admin.seo*')" icon="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z M10.5 7.5v6m3-3h-6">
 SEO
 </x-admin-nav-link>

 <x-admin-nav-link href="{{ route('admin.settings') }}" :active="request()->routeIs('admin.settings*') && !request()->routeIs('admin.page-settings*')" icon="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z">
 Settings
 </x-admin-nav-link>

 </nav>
 @endif
 @endauth
</aside>
