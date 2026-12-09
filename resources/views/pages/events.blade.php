@extends('layouts.public')

@section('title', 'Events')

@push('seo')
 <x-seo
 title="Events"
 description="Stay updated with upcoming events, workshops, and community gatherings by FET."
 :breadcrumbs="[['name' => 'Events', 'url' => route('events')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.events.hero_title') ?? 'Events'"
 :subtitle="config('fet.events.hero_subtitle') ?? 'Stay updated with our upcoming events, workshops, and community gatherings.'"
 :meta="[$events->total() . ' upcoming event' . ($events->total() !== 1 ? 's' : '')]"
 :images="config('fet.events.hero_images')"
 />

 {{-- Events List --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.events.section_title') ?? 'Upcoming Events'"
 :subtitle="config('fet.events.section_subtitle') ?? 'Join us at our upcoming events and be part of the conversation.'"
 badge="Events"
 />
 </div>

 <x-sections.grid :cols="3" gap="8">
 @forelse($events as $i => $event)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.event-card
 :title="$event->title"
 :description="$event->short_description"
 :date="$event->start_date"
 :time="$event->start_date?->format('g:i A') . ' - ' . $event->end_date?->format('g:i A')"
 :location="$event->venue"
 :featured="$event->featured"
 :image="$event->thumbnail"
 :href="route('events.detail', $event->slug)"
 />
 </div>
 @empty
 <div class="col-span-full text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-8 w-8 text-fet/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 </div>
 <p class="text-base font-medium text-text-primary">No upcoming events</p>
 <p class="mt-1 text-sm text-text-secondary">Check back soon for upcoming programs and gatherings.</p>
 </div>
 @endforelse
  </x-sections.grid>
  @if($events->hasPages())
  <div class="mt-12 animate animate-fade-up">
  <x-ui.pagination :paginator="$events" />
  </div>
  @endif
  </x-sections.container>
  </x-sections.section>
@endsection
