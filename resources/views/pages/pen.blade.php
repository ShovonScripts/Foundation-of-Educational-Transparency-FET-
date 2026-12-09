@extends('layouts.public')

@section('title', 'PEN - Positive Education for Nation')

@push('seo')
 <x-seo
 title="PEN - Positive Education for Nation"
 description="PEN is an open platform where everyone can share their thoughts, ideas, and opinions about education. Join the conversation."
 :breadcrumbs="[['name' => 'PEN', 'url' => route('pen')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 eyebrow="Positive Education for Nation"
 :title="config('fet.pen.hero_title') ?? 'PEN'"
 :subtitle="config('fet.pen.hero_subtitle') ?? 'An open platform where everyone — students, teachers, parents, researchers — can talk about education.'"
 :images="config('fet.pen.hero_images')"
 />

 {{-- What is PEN --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="mx-auto max-w-3xl text-center">
 <span class="badge-green mb-4 inline-block">About PEN</span>
 <h2 :class="'text-3xl font-bold tracking-tight text-text-primary md:text-4xl'">{{ config('fet.pen.section_title') ?? 'What is PEN?' }}</h2>
 <div class="prose-fet mt-6 mx-auto max-w-2xl text-left">
 <p>PEN stands for <strong>Positive Education for Nation</strong>. It is a project by the <strong>Foundation of Educational Transparency (FET)</strong>.</p>
 <p>PEN is a place where anyone can talk about education. Whether you are a student, a teacher, a parent, a researcher, or just someone who cares about education — you are welcome here.</p>
 <p>You can share your thoughts, ideas, and experiences. You can read what others think. You can discuss, learn, and grow together.</p>
 <p class="font-semibold text-fet">Every voice matters. Your opinion can help make education better for everyone.</p>
 </div>
 <div class="mt-8 flex flex-wrap gap-4 justify-center">
 <x-ui.button variant="primary" href="{{ route('pen.feed') }}" size="md">Go to PEN Feed</x-ui.button>
 <x-ui.button variant="outline" href="{{ route('contact') }}" size="md">Contact Us</x-ui.button>
 </div>
 </div>

 </x-sections.container>
 </x-sections.section>

 {{-- Who can join --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="text-center">
 <span class="badge-green mb-4 inline-block">Who Can Join?</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary md:text-4xl">Everyone is Welcome</h2>
 <p class="mt-4 text-lg text-text-secondary max-w-2xl mx-auto">PEN is for anyone who cares about education. You don't need to be an expert. You just need to have something to say.</p>
 </div>
 <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
 @php
 $groups = [
 ['icon' => '<svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>', 'title' => 'Students', 'desc' => 'Share your school or college experience. Tell us what works and what needs to change.'],
 ['icon' => '<svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>', 'title' => 'Teachers', 'desc' => 'Share your teaching experiences, challenges, and ideas to improve education.'],
 ['icon' => '<svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>', 'title' => 'Parents', 'desc' => 'Talk about your child\'s education. Share what you expect from schools and teachers.'],
 ['icon' => '<svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4a6 6 0 016 6v.041a6 6 0 01-1.447 3.974L12 14l-.553-.985A6 6 0 018 10.041V4zm0 0a6 6 0 00-6 6v.041a6 6 0 001.447 3.974L4 14l.553-.985A6 6 0 014 10.041V4zm0 0h8"/></svg>', 'title' => 'Researchers', 'desc' => 'Share your findings and studies about education. Help us understand what works.'],
 ['icon' => '<svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', 'title' => 'Education Lovers', 'desc' => 'If you care about education, you belong here. Share your thoughts and ideas.'],
 ['icon' => '<svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>', 'title' => 'Everyone', 'desc' => 'No title needed. No degree needed. Just your honest opinion matters.']
 ];
 @endphp
 @foreach($groups as $item)
 <div class="rounded-2xl border border-border-light/50 bg-white p-6 text-center transition-all hover:shadow-soft hover:-translate-y-0.5">
 <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-fet/10 text-fet">
 {!! $item['icon'] !!}
 </div>
 <h3 class="mt-4 text-base font-semibold text-text-primary">{{ $item['title'] }}</h3>
 <p class="mt-1.5 text-sm leading-relaxed text-text-secondary">{{ $item['desc'] }}</p>
 </div>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- How it works --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="mx-auto max-w-3xl text-center">
 <span class="badge-green mb-4 inline-block">How It Works</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary md:text-4xl">Simple. Open. For Everyone.</h2>
 </div>
 <div class="mt-10 grid gap-6 sm:grid-cols-3">
 @php
 $steps = [
 ['icon' => '<svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>', 'title' => 'Share', 'desc' => 'Write your thoughts about education. Anything you want to say.'],
 ['icon' => '<svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>', 'title' => 'Connect', 'desc' => 'Read what others are saying. Like and comment on their posts.'],
 ['icon' => '<svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'title' => 'Inspire', 'desc' => 'Your voice can inspire change. Together we can make education better.'],
 ];
 @endphp
 @foreach($steps as $i => $step)
 <div class="rounded-2xl border border-border-light/50 bg-white p-8 text-center">
 <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-fet/10 text-fet">
 {!! $step['icon'] !!}
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">{{ $step['title'] }}</h3>
 <p class="mt-2 text-sm text-text-secondary">{{ $step['desc'] }}</p>
 </div>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- Why PEN --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="mx-auto max-w-3xl text-center">
 <span class="badge-green mb-4 inline-block">Why PEN?</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary md:text-4xl">Why Should You Join?</h2>
 <div class="mt-6 text-left space-y-4">
 <div class="flex items-start gap-4 rounded-2xl bg-surface p-5">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
 </svg>
 </div>
 <div>
 <h3 class="font-semibold text-text-primary">Your Voice Matters</h3>
 <p class="mt-1 text-sm text-text-secondary">Every opinion counts. Whether you are a student or a parent, your thoughts can help improve education.</p>
 </div>
 </div>
 <div class="flex items-start gap-4 rounded-2xl bg-surface p-5">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895.356-1.754.988-2.386l.548-.547z"/>
 </svg>
 </div>
 <div>
 <h3 class="font-semibold text-text-primary">Learn from Others</h3>
 <p class="mt-1 text-sm text-text-secondary">Read different perspectives. Understand what people across the country think about education.</p>
 </div>
 </div>
 <div class="flex items-start gap-4 rounded-2xl bg-surface p-5">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 </div>
 <div>
 <h3 class="font-semibold text-text-primary">Be Part of Change</h3>
 <p class="mt-1 text-sm text-text-secondary">Your ideas can help shape better education policies and practices in Bangladesh.</p>
 </div>
 </div>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- PEN Feed CTA --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="mx-auto max-w-2xl text-center">
 <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10 text-fet">
 <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
 </svg>
 </div>
 <h2 class="mt-4 text-3xl font-bold tracking-tight text-text-primary md:text-4xl">Start Sharing</h2>
 <p class="mt-3 text-lg text-text-secondary">Go to the PEN Feed and share your thoughts. It only takes a minute.</p>
 <div class="mt-8 flex flex-wrap justify-center gap-4">
 <x-ui.button variant="primary" href="{{ route('pen.feed') }}" size="lg" pill>
 Go to PEN Feed
 </x-ui.button>
 <x-ui.button variant="outline" href="{{ route('contact') }}" size="lg" pill>
 Contact Us
 </x-ui.button>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- PEN Articles --}}
 @if($articles->isNotEmpty())
 <x-sections.section background="white">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="PEN Articles"
 subtitle="Read our latest articles on positive education."
 badge="Articles"
 />
 </div>
 <x-sections.grid :cols="3" gap="8">
 @foreach($articles as $i => $article)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.blog-card
 :title="$article->title"
 :excerpt="$article->excerpt"
 :date="$article->published_at?->format('M d, Y')"
 :author="$article->author?->name"
 :category="$article->category?->name"
 :image="$article->featured_image"
 :href="route('pen.detail', $article->slug)"
 />
 </div>
 @endforeach
 </x-sections.grid>
 @if($articles->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$articles" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>
 @endif
@endsection
