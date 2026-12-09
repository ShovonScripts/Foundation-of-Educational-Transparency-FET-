@extends('layouts.public')

@section('title', 'My Profile')
@section('robots', 'noindex, nofollow')

@push('seo')
 <meta name="description" content="Manage your {{ config('fet.name') }} profile, password, and account settings.">
@endpush

@section('content')
 {{-- ═══════════════════════════════════════════════════════════════
 HERO — Subtle gradient, reduced height, avatar-focused.
 Avatar + info left, premium stats right on desktop.
 ═══════════════════════════════════════════════════════════════ --}}
 @php
 $userRole = $user->isAdmin() ? 'Admin' : 'Member';
 $memberLevel = $memberDays >= 365 ? 'Veteran' : ($memberDays >= 30 ? 'Active' : 'New');
 @endphp

 @php
 $rawProfileImages = config('fet.profile.hero_images') ?? '[]';
 if (is_string($rawProfileImages)) {
 $rawProfileImages = json_decode($rawProfileImages, true) ?? [];
 }
 $profileHeroImages = collect($rawProfileImages)
 ->filter()
 ->values()
 ->map(fn($path) => str_starts_with($path, 'http') ? $path : Storage::url($path))
 ->toArray();
 $profileFallbackGradient = empty($profileHeroImages);
 @endphp

 <div class="relative overflow-hidden min-h-[50vh] py-16 md:py-20" x-data="profileHeroSlideshow()">
 {{-- Background --}}
 <div class="absolute inset-0">
 @if ($profileFallbackGradient)
 <div class="absolute inset-0 bg-gradient-to-br from-fet/90 via-fet-dark/60 to-green-900/70"></div>
 @else
 <div class="absolute inset-0">
 <template x-for="(image, index) in images" :key="index">
 <div
 x-show="currentSlide === index"
 x-transition:enter="transition-opacity duration-1000"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition-opacity duration-1000"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="absolute inset-0 bg-cover bg-center"
 :style="`background-image: url('${image}')`"
 ></div>
 </template>
 </div>
 <div class="absolute inset-0 bg-gradient-to-br from-fet/40 via-fet-dark/30 to-green-900/40"></div>
 @endif
 </div>

 {{-- Grid pattern overlay --}}
 <div class="pointer-events-none absolute inset-0 bg-grid-pattern-light opacity-[0.07]"></div>

 {{-- Subtle radial glow --}}
 <div class="pointer-events-none absolute left-1/4 -top-32 h-96 w-96 rounded-full bg-fet-light/10 blur-[120px]"></div>
 <div class="pointer-events-none absolute -right-32 -bottom-32 h-64 w-64 rounded-full bg-fet-accent-light/8 blur-[100px]"></div>

 <div class="container-fet relative z-10 mx-auto px-4 md:px-6 lg:px-8 pt-16 md:pt-20 pb-8 md:pb-10 lg:pb-12">
 <div class="flex flex-col md:flex-row md:items-center gap-6 md:gap-8 lg:gap-12">
 {{-- Avatar + Identity --}}
 <div class="flex items-center gap-4 md:gap-5 min-w-0">
 <div class="relative shrink-0">
 <div class="flex h-16 w-16 md:h-20 md:w-20 items-center justify-center rounded-2xl bg-white/20 text-xl md:text-2xl font-bold text-white backdrop-blur-sm ring-4 ring-white/25 shadow-xl shadow-black/10">
 {{ strtoupper(substr($user->name, 0, 2)) }}
 </div>
 @if($user->email_verified_at)
 <div class="absolute -bottom-0.5 -right-0.5 flex h-5 w-5 md:h-6 md:w-6 items-center justify-center rounded-full bg-emerald-500 ring-2 ring-green-800/60">
 <svg class="h-3 w-3 md:h-3.5 md:w-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
 <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
 </svg>
 </div>
 @endif
 </div>
 <div class="min-w-0">
 <div class="flex items-center gap-2 flex-wrap">
 <h1 class="text-xl md:text-2xl font-bold text-white truncate">{{ $user->name }}</h1>
 <x-ui.badge variant="green" dot>Verified</x-ui.badge>
 </div>
 <p class="mt-0.5 text-sm text-white/70">{{ $userRole }}</p>
 <p class="mt-0.5 text-xs text-white/50">Joined {{ $user->created_at->format('M Y') }} &middot; {{ $memberDays }}d ago</p>
 </div>
 </div>

 {{-- Premium Stat Cards --}}
 <div class="flex-1 grid grid-cols-2 md:grid-cols-4 gap-2.5">
 <div x-data="{ num: 0, target: {{ $totalPosts }} }" x-init="() => { let i = setInterval(() => { if (num < target) num++; else clearInterval(i) }, 25) }" class="group rounded-xl bg-white/10 backdrop-blur-sm px-3 py-3 md:px-3.5 md:py-3.5 text-center transition-all duration-300 hover:bg-white/[0.15] hover:-translate-y-0.5">
 <svg class="mx-auto h-4 w-4 md:h-5 md:w-5 text-fet-accent-dark/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
 <p class="mt-1 text-base md:text-lg font-bold text-white" x-text="num">0</p>
 <p class="text-[10px] md:text-xs text-white/50">Posts</p>
 </div>
 <div x-data="{ num: 0, target: {{ $totalLikesReceived }} }" x-init="() => { let i = setInterval(() => { if (num < target) num++; else clearInterval(i) }, 25) }" class="group rounded-xl bg-white/10 backdrop-blur-sm px-3 py-3 md:px-3.5 md:py-3.5 text-center transition-all duration-300 hover:bg-white/[0.15] hover:-translate-y-0.5">
 <svg class="mx-auto h-4 w-4 md:h-5 md:w-5 text-red-300/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
 <p class="mt-1 text-base md:text-lg font-bold text-white" x-text="num">0</p>
 <p class="text-[10px] md:text-xs text-white/50">Likes</p>
 </div>
 <div x-data="{ num: 0, target: {{ $totalCommentsReceived }} }" x-init="() => { let i = setInterval(() => { if (num < target) num++; else clearInterval(i) }, 25) }" class="group rounded-xl bg-white/10 backdrop-blur-sm px-3 py-3 md:px-3.5 md:py-3.5 text-center transition-all duration-300 hover:bg-white/[0.15] hover:-translate-y-0.5">
 <svg class="mx-auto h-4 w-4 md:h-5 md:w-5 text-blue-300/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
 <p class="mt-1 text-base md:text-lg font-bold text-white" x-text="num">0</p>
 <p class="text-[10px] md:text-xs text-white/50">Comments</p>
 </div>
 <div x-data="{ num: 0, target: {{ (int) $memberDays }} }" x-init="() => { let i = setInterval(() => { if (num < target) num++; else clearInterval(i) }, 15) }" class="group rounded-xl bg-white/10 backdrop-blur-sm px-3 py-3 md:px-3.5 md:py-3.5 text-center transition-all duration-300 hover:bg-white/[0.15] hover:-translate-y-0.5">
 <svg class="mx-auto h-4 w-4 md:h-5 md:w-5 text-amber-300/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
 <p class="mt-1 text-base md:text-lg font-bold text-white" x-text="num">0</p>
 <p class="text-[10px] md:text-xs text-white/50">Days Active</p>
 </div>
 </div>
 </div>
 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════════════
 MAIN CONTENT — Sits on a subtle surface background.
 ═══════════════════════════════════════════════════════════════ --}}
 <div class="bg-surface-secondary/40">
 <div class="container-fet mx-auto px-4 md:px-6 lg:px-8 py-8 md:py-10 lg:py-12">

 {{-- Flash notifications --}}
 @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
 <div
 x-data="{ show: true }"
 x-show="show"
 x-init="setTimeout(() => show = false, 3000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 -translate-y-2"
 class="mb-6"
 >
 <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/80 px-5 py-4 text-sm font-medium text-emerald-700 shadow-sm backdrop-blur-xl " role="alert">
 <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-200 ">
 <svg class="h-4 w-4 text-emerald-600 " fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
 </div>
 <span class="flex-1">{{ session('status') === 'password-updated' ? 'Password updated.' : 'Profile updated.' }}</span>
 <button @click="show = false" class="flex h-6 w-6 items-center justify-center rounded-full text-emerald-600 transition-colors hover:bg-emerald-100 :bg-emerald-900/30">&times;</button>
 </div>
 </div>
 @endif

 {{-- ═══════════════════════════════════════════════════════════
 SEGMENTED TABS — Premium segmented navigation
 ═══════════════════════════════════════════════════════════ --}}
 <div x-data="profileTabs()" x-init="init()">

 {{-- Sticky segmented tab bar --}}
 <div class="sticky top-16 md:top-20 z-30 -mx-4 md:-mx-6 lg:-mx-8 bg-surface-secondary/70 backdrop-blur-xl border-b border-border-light/40">
 <div class="container-fet mx-auto px-4 md:px-6 lg:px-8 py-3">
 <div class="inline-flex items-center gap-1 rounded-xl bg-white p-1 shadow-sm border border-border-light/40" role="tablist">
 <template x-for="item in tabs" :key="item.id">
 <button
 @click="switchTab(item.id)"
 role="tab"
 :aria-selected="activeTab === item.id"
 class="relative flex items-center gap-2 rounded-lg px-3.5 py-2 text-sm font-medium transition-all duration-200 outline-none"
 :class="activeTab === item.id ? 'bg-fet text-white shadow-xs' : 'text-text-muted hover:text-text-primary hover:bg-surface-secondary'"
 >
 <span x-html="item.icon" class="h-4 w-4 shrink-0"></span>
 <span x-text="item.label" class="hidden sm:inline"></span>
 <span
 x-show="item.count !== undefined && item.count > 0"
 x-text="item.count"
 class="flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-[11px] font-semibold"
 :class="activeTab === item.id ? 'bg-white/20 text-white' : 'bg-surface-secondary text-text-muted'"
 ></span>
 </button>
 </template>
 </div>
 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════
 TAB: OVERVIEW — 8-column grid layout
 ═══════════════════════════════════════════════════════ --}}
 <div x-show="activeTab === 'overview'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-8">
 <div class="grid lg:grid-cols-8 gap-6 lg:gap-8">

 {{-- ═══ LEFT COLUMN (5/8) ═══ --}}
 <div class="lg:col-span-5 space-y-6">

 {{-- Recent Activity (GitHub-style timeline) --}}
 <div class="card-base overflow-hidden">
 <div class="px-6 py-4 border-b border-border-light/40">
 <div class="flex items-center gap-3">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-text-primary">Recent Activity</h3>
 <p class="text-xs text-text-muted">Your latest platform actions</p>
 </div>
 </div>
 </div>
 <div class="relative px-6 pb-2 pt-3">
 <div class="pointer-events-none absolute left-[64px] top-3 bottom-4 w-0.5 bg-border-light/60"></div>

 @forelse($activities as $activity)
 <div class="relative flex items-start gap-4 pb-5 last:pb-3">
 {{-- Timeline dot with action icon --}}
 <div class="relative z-10 mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 ring-2 ring-white "
 @class([
 'border-fet bg-fet/15 text-fet' => in_array($activity->action, ['created', 'create']),
 'border-info bg-info/15 text-info' => in_array($activity->action, ['updated', 'update']),
 'border-red-500 bg-red-50 text-red-600' => in_array($activity->action, ['deleted', 'delete']),
 'border-amber-500 bg-amber-50 text-amber-600' => in_array($activity->action, ['login', 'logout']),
 'border-purple-500 bg-purple-50 text-purple-600' => true,
 ])
 >
 @php $actionIcons = ['created' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>', 'create' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>', 'updated' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>', 'update' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>', 'deleted' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>', 'delete' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>', 'login' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>', 'logout' => '<svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>', ]; @endphp
 {!! $actionIcons[$activity->action] ?? '<svg class="h-2.5 w-2.5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>' !!}
 </div>

 {{-- Content --}}
 <div class="min-w-0 flex-1 pt-0">
 <div class="flex items-baseline justify-between gap-3">
 <p class="text-sm text-text-primary">
 <span class="font-medium capitalize">{{ $activity->action }}</span>
 <span class="text-text-muted"> {{ $activity->module }}</span>
 </p>
 <p class="shrink-0 text-[11px] text-text-muted">{{ $activity->created_at->diffForHumans() }}</p>
 </div>
 @if($activity->description)
 <p class="mt-0.5 text-xs text-text-muted leading-relaxed">{{ $activity->description }}</p>
 @endif
 </div>
 </div>
 @empty
 <div class="py-14 text-center">
 <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-secondary">
 <svg class="h-7 w-7 text-text-muted/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 </div>
 <p class="text-sm font-medium text-text-primary">No activity yet</p>
 <p class="mt-0.5 text-xs text-text-muted">Your actions will appear here as you explore the platform.</p>
 </div>
 @endforelse
 </div>
 </div>

 {{-- Member Badge + Quick Stats Widget --}}
 <div class="card-base overflow-hidden">
 <div class="p-5">
 <div class="flex items-center justify-between mb-4">
 <div class="flex items-center gap-3">
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-fet to-fet-dark text-white shadow-sm">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
 </div>
 <div>
 <p class="text-sm font-semibold text-text-primary">{{ $memberLevel }} Member</p>
 <p class="text-xs text-text-muted">{{ $user->created_at->format('F j, Y') }}</p>
 </div>
 </div>
 <x-ui.badge variant="{{ $memberLevel === 'Veteran' ? 'purple' : ($memberLevel === 'Active' ? 'green' : 'gray') }}" dot>{{ $memberLevel }}</x-ui.badge>
 </div>
 {{-- Progress bar --}}
 <div class="mt-3">
 <div class="flex items-center justify-between text-xs text-text-muted mb-1.5">
 <span>Profile completion</span>
 <span>{{ min(100, 40 + $totalPosts * 10 + ($user->email_verified_at ? 20 : 0)) }}%</span>
 </div>
 <div class="h-1.5 rounded-full bg-surface-secondary overflow-hidden">
 <div class="h-full rounded-full bg-gradient-to-r from-fet to-fet-accent transition-all duration-500" style="width: {{ min(100, 40 + $totalPosts * 10 + ($user->email_verified_at ? 20 : 0)) }}%"></div>
 </div>
 </div>
 </div>
 </div>

 {{-- My Posts (Preview) --}}
 <div class="card-base overflow-hidden">
 <div class="px-6 py-4 border-b border-border-light/40">
 <div class="flex items-center justify-between">
 <div class="flex items-center gap-3">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fet-accent/10 text-fet-accent">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-text-primary">My Posts</h3>
 <p class="text-xs text-text-muted">Your recent PEN Feed contributions</p>
 </div>
 </div>
 <button @click="switchTab('posts')" class="text-xs font-medium text-fet hover:text-fet-dark transition-colors">View all</button>
 </div>
 </div>
 <div class="divide-y divide-border-light/30">
 @forelse($posts->take(3) as $post)
 <div class="px-6 py-3.5 transition-colors hover:bg-surface-secondary/50">
 <div class="flex items-start justify-between gap-3">
 <p class="text-sm text-text-primary leading-relaxed line-clamp-2">{{ $post->body }}</p>
 <div class="flex items-center gap-2 shrink-0 pt-0.5">
 <span class="flex items-center gap-1 text-xs text-text-muted">
 <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
 {{ $post->likes_count }}
 </span>
 <span class="flex items-center gap-1 text-xs text-text-muted">
 <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
 {{ $post->comments_count }}
 </span>
 <x-ui.badge variant="{{ $post->status === 'published' ? 'green' : 'orange' }}">{{ ucfirst($post->status) }}</x-ui.badge>
 </div>
 </div>
 <p class="mt-1 text-[11px] text-text-muted">{{ $post->created_at->diffForHumans() }}</p>
 </div>
 @empty
 <div class="px-6 py-10 text-center">
 <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-surface-secondary">
 <svg class="h-6 w-6 text-text-muted/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
 </div>
 <p class="text-sm font-medium text-text-primary">No posts yet</p>
 <p class="mt-1 text-xs text-text-muted">Share your first thought on the <a href="{{ route('pen.feed') }}" class="font-medium text-fet hover:text-fet-dark">PEN Feed</a>.</p>
 </div>
 @endforelse
 </div>
 </div>
 </div>

 {{-- ═══ RIGHT COLUMN (3/8) ═══ --}}
 <div class="lg:col-span-3 space-y-6">

 {{-- Quick Stats --}}
 <div class="card-base overflow-hidden">
 <div class="px-6 py-4 border-b border-border-light/40">
 <div class="flex items-center gap-3">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-text-primary">Quick Stats</h3>
 <p class="text-xs text-text-muted">Your engagement metrics</p>
 </div>
 </div>
 </div>
 <div class="divide-y divide-border-light/30">
 <div class="flex items-center justify-between px-6 py-3.5">
 <span class="text-sm text-text-muted">Total Posts</span>
 <span class="text-sm font-semibold text-fet">{{ $totalPosts }}</span>
 </div>
 <div class="flex items-center justify-between px-6 py-3.5">
 <span class="text-sm text-text-muted">Likes Received</span>
 <span class="text-sm font-semibold text-fet-accent">{{ $totalLikesReceived }}</span>
 </div>
 <div class="flex items-center justify-between px-6 py-3.5">
 <span class="text-sm text-text-muted">Comments Received</span>
 <span class="text-sm font-semibold text-info">{{ $totalCommentsReceived }}</span>
 </div>
 <div class="flex items-center justify-between px-6 py-3.5">
 <span class="text-sm text-text-muted">Drafts</span>
 <span class="text-sm font-semibold text-amber-600">{{ $totalDrafts }}</span>
 </div>
 <div class="flex items-center justify-between px-6 py-3.5">
 <span class="text-sm text-text-muted">Member Since</span>
 <span class="text-sm font-semibold text-text-primary">{{ $user->created_at->format('M Y') }}</span>
 </div>
 </div>
 </div>

 {{-- Achievements --}}
 <div class="card-base overflow-hidden">
 <div class="px-6 py-4 border-b border-border-light/40">
 <div class="flex items-center gap-3">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-text-primary">Achievements</h3>
 <p class="text-xs text-text-muted">Milestones you've unlocked</p>
 </div>
 </div>
 </div>
 <div class="px-6 py-3">
 @php
 $achievements = [];
 if ($totalPosts > 0) $achievements[] = ['icon' => 'M12 6v6m0 0v6m0-6h6m-6 0H6', 'label' => 'First Post', 'desc' => 'Published your first post', 'unlocked' => true];
 if ($totalPosts >= 5) $achievements[] = ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'label' => 'Content Creator', 'desc' => '5 posts published', 'unlocked' => true];
 if ($totalLikesReceived >= 10) $achievements[] = ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'label' => 'Popular Voice', 'desc' => '10 likes received', 'unlocked' => true];
 if ($totalCommentsReceived >= 5) $achievements[] = ['icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'label' => 'Community Member', 'desc' => '5 comments received', 'unlocked' => true];
 if ($user->email_verified_at) $achievements[] = ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Verified', 'desc' => 'Email address verified', 'unlocked' => true];
 $achievements[] = ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Early Adopter', 'desc' => 'Joined the platform', 'unlocked' => true];
 @endphp
 @foreach($achievements as $ach)
 <div class="flex items-center gap-3 py-2.5 {{ ($ach['unlocked'] ?? false) ? '' : 'opacity-40' }}">
 <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ ($ach['unlocked'] ?? false) ? 'bg-amber-100 text-amber-600 ' : 'bg-surface-secondary text-text-muted' }}">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ach['icon'] }}"/></svg>
 </div>
 <div class="min-w-0 flex-1">
 <p class="text-sm font-medium text-text-primary">{{ $ach['label'] }}</p>
 <p class="text-xs text-text-muted">{{ $ach['desc'] }}</p>
 </div>
 @if($ach['unlocked'] ?? false)
 <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
 @else
 <svg class="h-4 w-4 shrink-0 text-text-muted/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0h-2m-2-5a4 4 0 008 0"/></svg>
 @endif
 </div>
 @endforeach
 </div>
 </div>

 {{-- Drafts --}}
 <div class="card-base overflow-hidden">
 <div class="flex items-center justify-between p-5">
 <div class="flex items-center gap-3">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
 </div>
 <div>
 <p class="text-sm font-medium text-text-primary">Drafts</p>
 <p class="text-xs text-text-muted">Hidden posts</p>
 </div>
 </div>
 <span class="text-lg font-bold text-text-primary">{{ $totalDrafts }}</span>
 </div>
 </div>

 {{-- Recent Likes --}}
 <div class="card-base overflow-hidden">
 <div class="flex items-center justify-between p-5">
 <div class="flex items-center gap-3 min-w-0">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
 </div>
 <div class="min-w-0">
 <p class="text-sm font-medium text-text-primary">Recent Likes</p>
 <p class="text-xs text-text-muted truncate">
 @forelse($recentLikes as $like)
 <span class="font-medium text-text-muted">{{ $like->user->name }}</span>@if(!$loop->last), @endif
 @empty
 No likes yet
 @endforelse
 </p>
 </div>
 </div>
 <span class="text-lg font-bold text-fet shrink-0 ml-3">{{ $totalLikesReceived }}</span>
 </div>
 </div>

 </div>
 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════
 TAB: MY POSTS — Full-width card list
 ═══════════════════════════════════════════════════════ --}}
 <div x-show="activeTab === 'posts'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-8">
 <div x-data="{ showComments: null }" class="space-y-5">
 @forelse($posts as $post)
 <div class="card-base overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
 <div class="p-5 md:p-6">
 <div class="flex items-start justify-between">
 <div class="flex items-center gap-3">
 <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-fet to-fet-dark text-sm font-bold text-white shadow-sm">
 {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-text-primary">You</p>
 <p class="text-xs text-text-muted">{{ $post->created_at->diffForHumans() }}</p>
 </div>
 </div>
 <x-ui.badge variant="{{ $post->status === 'published' ? 'green' : 'orange' }}">
 {{ ucfirst($post->status) }}
 </x-ui.badge>
 </div>

 <p class="mt-4 text-sm leading-relaxed text-text-primary whitespace-pre-wrap">{{ $post->body }}</p>

 <div class="mt-4 flex items-center gap-5 border-t border-border-light/40 pt-3">
 <form method="POST" action="{{ route('pen.feed.like', $post) }}" class="inline">
 @csrf
 <button type="submit" class="inline-flex items-center gap-1.5 text-sm font-medium transition-all duration-200 {{ $post->isLikedBy(Auth::user()) ? 'text-fet' : 'text-text-muted hover:text-fet' }} active:scale-[0.95]">
 <svg class="h-4 w-4 transition-all duration-200" fill="{{ $post->isLikedBy(Auth::user()) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
 </svg>
 <span>{{ $post->likes_count }}</span>
 </button>
 </form>
 <button @click="showComments = showComments === $post->id ? null : $post->id" class="inline-flex items-center gap-1.5 text-sm font-medium text-text-muted transition-all duration-200 hover:text-fet active:scale-[0.95]">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
 </svg>
 <span>{{ $post->comments_count }}</span>
 </button>
 </div>

 <div x-show="showComments === $post->id" x-collapse.duration.200ms class="mt-5 space-y-4 border-t border-border-light/40 pt-4">
 <form method="POST" action="{{ route('pen.feed.comment', $post) }}" class="flex gap-2">
 @csrf
 <input type="text" name="body" placeholder="Write a comment..." aria-label="Write a comment" class="flex-1 rounded-xl border border-border-light bg-surface px-4 py-2.5 text-base text-text-primary placeholder-text-muted outline-none transition-all duration-200 focus:border-fet focus:ring-2 focus:ring-fet/10" required>
 <x-ui.button type="submit" variant="primary" size="sm">Send</x-ui.button>
 </form>
 @foreach($post->comments as $comment)
 <div class="flex items-start gap-3">
 <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-fet/10 text-xs font-bold text-fet">
 {{ strtoupper(substr($comment->user->name, 0, 2)) }}
 </div>
 <div class="flex-1">
 <div class="rounded-xl bg-surface px-4 py-2.5">
 <p class="text-xs font-semibold text-text-primary">{{ $comment->user->name }}</p>
 <p class="mt-0.5 text-sm text-text-secondary">{{ $comment->body }}</p>
 </div>
 <p class="mt-0.5 px-1 text-[11px] text-text-muted">{{ $comment->created_at->diffForHumans() }}</p>
 </div>
 </div>
 @endforeach
 </div>
 </div>
 </div>
 @empty
 <div class="card-base p-10 md:p-12 text-center">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-surface-secondary">
 <svg class="h-8 w-8 text-text-muted/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
 </svg>
 </div>
 <h3 class="text-base font-semibold text-text-primary">Share your first opinion</h3>
 <p class="mt-1 text-sm text-text-muted max-w-sm mx-auto">Join the conversation on the PEN Feed. Your voice matters in building educational transparency.</p>
 <div class="mt-6">
 <a href="{{ route('pen.feed') }}" class="btn-gradient btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
 </svg>
 Write your first post
 </a>
 </div>
 </div>
 @endforelse

 @if($posts->hasPages())
 <div class="pt-4">
 <x-ui.pagination :paginator="$posts" />
 </div>
 @endif
 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════
 TAB: SETTINGS — Redesigned floating-label forms
 ═══════════════════════════════════════════════════════ --}}
 <div x-show="activeTab === 'settings'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-8">
 <div class="max-w-2xl space-y-6">
 @include('profile.partials.update-profile-information-form')
 @include('profile.partials.update-password-form')
 @include('profile.partials.delete-user-form')
 </div>
 </div>
 </div>

 </div>
 </div>

 {{-- ═══════════════════════════════════════════════════════════════
 Alpine.js Component — Profile Tabs
 ═══════════════════════════════════════════════════════════════ --}}
 @push('scripts')
 <script nonce="{{ $cspNonce }}">
 document.addEventListener('alpine:init', () => {
 Alpine.data('profileHeroSlideshow', () => ({
 images: {!! Js::from($profileHeroImages) !!},
 currentSlide: 0,
 timer: null,

 init() {
 if (this.images.length < 2) return;
 this.timer = setInterval(() => {
 this.currentSlide = (this.currentSlide + 1) % this.images.length;
 }, {{ config('fet.homepage.hero_interval', 6) * 1000 }});
 },

 destroy() {
 if (this.timer) clearInterval(this.timer);
 },
 }));

 Alpine.data('profileTabs', () => ({
 activeTab: 'overview',
 tabs: [
 {
 id: 'overview',
 label: 'Overview',
 icon: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>',
 },
 {
 id: 'posts',
 label: 'My Posts',
 icon: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>',
 count: {{ $totalPosts }}
 },
 {
 id: 'settings',
 label: 'Settings',
 icon: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
 },
 ],
 init() {
 const hash = window.location.hash.replace('#', '');
 if (hash && this.tabs.some(t => t.id === hash)) {
 this.activeTab = hash;
 }
 },
 switchTab(id) {
 this.activeTab = id;
 history.replaceState(null, '', `#${id}`);
 },
 }));
 });
 </script>
 @endpush
@endsection
