@extends('layouts.public')

@section('title', 'Gallery')

@push('seo')
 <x-seo
 title="Gallery"
 description="Browse photos from FET events, programs, and community activities."
 :breadcrumbs="[['name' => 'Gallery', 'url' => route('gallery')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.gallery.hero_title') ?? 'Photo Gallery'"
 :subtitle="config('fet.gallery.hero_subtitle') ?? 'Moments from our events, programs, and community activities.'"
 :meta="[$albums->total() . ' album' . ($albums->total() !== 1 ? 's' : '')]"
 :images="config('fet.gallery.hero_images')"
 />

 {{-- Gallery Grid --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.gallery.section_title') ?? 'Our Gallery'"
 :subtitle="config('fet.gallery.section_subtitle') ?? 'Browse through photos from our events and activities.'"
 badge="Gallery"
 />
 </div>

 <div class="columns-1 gap-4 sm:columns-2 lg:columns-3 xl:columns-4 space-y-4">
 @forelse($albums as $i => $album)
 <div class="animate animate-fade-up break-inside-avoid" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.gallery-card
 :image="$album->cover_image"
 :title="$album->title"
 :category="$album->images_count ? $album->images_count . ' photos' : null"
 :date="$album->published_at?->format('Y')"
 :href="route('gallery.detail', $album->slug)"
 />
 </div>
 @empty
 <div class="text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-8 w-8 text-fet/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 </div>
 <p class="text-base font-medium text-text-primary">No gallery albums yet</p>
 <p class="mt-1 text-sm text-text-secondary">Photos from our events and activities will appear here.</p>
 </div>
 @endforelse
 </div>
 @if($albums->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$albums" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>

 {{-- CTA --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.cta
 title="Want to See More?"
 subtitle="Follow us on social media for more photos and updates."
 variant="green"
 >
 <x-ui.button variant="white" href="{{ config('fet.social.facebook', '#') }}" size="lg" pill>
 Follow on Facebook
 </x-ui.button>
 </x-sections.cta>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
