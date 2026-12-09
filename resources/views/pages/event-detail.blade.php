@extends('layouts.public')

@section('title', $event->meta_title ?? $event->title)

@push('seo')
 <x-seo
 :title="$event->meta_title ?? $event->title"
 :description="$event->meta_description ?? $event->short_description"
 :image="$event->og_image ? Storage::disk('public')->url($event->og_image) : ($event->thumbnail ? Storage::disk('public')->url($event->thumbnail) : ($event->banner_image ? Storage::disk('public')->url($event->banner_image) : null))"
 :canonical="$event->canonical_url"
 type="website"
 :breadcrumbs="[['name' => 'Events', 'url' => route('events')], ['name' => $event->title, 'url' => route('events.detail', $event)]]"
 :schema="['@type' => 'Event',
 'additional' => [
 'startDate' => $event->start_date?->toIso8601String(),
 'endDate' => $event->end_date?->toIso8601String(),
 'location' => $event->venue ? ['@type' => 'Place', 'name' => $event->venue] : null,
 ]
 ]"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$event->title"
 :subtitle="$event->short_description"
 eyebrow="Event"
 :meta="[
 $event->start_date ? $event->start_date->format('l, F j, Y') . ($event->end_date && $event->end_date->format('Y-m-d') !== $event->start_date->format('Y-m-d') ? ' – ' . $event->end_date->format('l, F j, Y') : '') : null,
 $event->start_date ? $event->start_date->format('g:i A') . ($event->end_date ? ' – ' . $event->end_date->format('g:i A') : '') : null,
 $event->venue,
 ]"
 :images="$event->thumbnail ? (str_starts_with($event->thumbnail, 'http') ? $event->thumbnail : Storage::url($event->thumbnail)) : ($event->banner_image ? (str_starts_with($event->banner_image, 'http') ? $event->banner_image : Storage::url($event->banner_image)) : null)"
 >
 <x-ui.button variant="white" href="{{ route('contact') }}" size="md" pill>
 Register Interest
 </x-ui.button>
 </x-sections.hero>

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Events' => route('events'), $event->title => '#']" class="mb-8" />

 <div class="flex flex-wrap gap-6 text-sm text-text-secondary mb-8 pb-8 border-b border-border-light">
 @if($event->start_date)
 <span class="flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 {{ $event->start_date->format('l, F j, Y') }}
 @if($event->end_date && $event->end_date->format('Y-m-d') !== $event->start_date->format('Y-m-d'))
 – {{ $event->end_date->format('l, F j, Y') }}
 @endif
 </span>
 @endif
 @if($event->start_date)
 <span class="flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 {{ $event->start_date->format('g:i A') }}
 @if($event->end_date)
 – {{ $event->end_date->format('g:i A') }}
 @endif
 </span>
 @endif
 @if($event->venue)
 <span class="flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 {{ $event->venue }}
 </span>
 @endif
 </div>

 <div class="prose-fet max-w-none">
 {!! $event->description !!}
 </div>

 @if($event->galleries->isNotEmpty())
 <div class="mt-12">
 <h2 class="mb-6 text-2xl font-bold text-text-primary">Gallery</h2>
 <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
 @foreach($event->galleries as $gallery)
 <div class="overflow-hidden rounded-xl">
 <x-image :src="$gallery->image_path" :alt="$gallery->caption ?? ''"
 class="h-48 w-full object-cover transition hover:scale-105" :lazy="true" sizes="(max-width: 639px) 100vw, (max-width: 1023px) 50vw, 33vw" />
 @if($gallery->caption)
 <p class="mt-2 text-sm text-text-secondary">{{ $gallery->caption }}</p>
 @endif
 </div>
 @endforeach
 </div>
 </div>
 @endif

 @if($event->author)
 <div class="mt-12 border-t border-border-light pt-8">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-fet/10 text-lg font-bold text-fet">
 {{ strtoupper(substr($event->author->name, 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-text-primary">{{ $event->author->name }}</p>
 <p class="text-xs text-text-muted">Event Organizer</p>
 </div>
 </div>
 </div>
 @endif
 </div>
 </x-sections.container>
 </x-sections.section>

 @if($upcomingEvents->isNotEmpty())
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="More Upcoming Events"
 subtitle="Don't miss out on our other programs."
 />
 </div>

 <x-sections.grid :cols="3" gap="8">
 @foreach($upcomingEvents as $i => $related)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.event-card
 :title="$related->title"
 :description="$related->short_description"
 :date="$related->start_date"
 :time="$related->start_date?->format('g:i A') . ' - ' . $related->end_date?->format('g:i A')"
 :location="$related->venue"
 :image="$related->thumbnail"
 :href="route('events.detail', $related->slug)"
 />
 </div>
 @endforeach
 </x-sections.grid>
 </x-sections.container>
 </x-sections.section>
 @endif
@endsection
