@extends('layouts.public')

@section('title', 'Video News')

@push('seo')
 <x-seo
 title="Video News"
 description="Watch video news and coverage featuring FET."
 :breadcrumbs="[['name' => 'Videos', 'url' => route('videos')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 title="Video News"
 subtitle="Watch video news and coverage featuring FET."
 :meta="[$videos->total() . ' video' . ($videos->total() !== 1 ? 's' : '')]"
 />

 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Latest Videos"
 subtitle="Recent video news and updates."
 badge="Videos"
 />
 </div>

 <x-sections.grid :cols="3" gap="8">
 @forelse($videos as $i => $item)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.video-card
 :title="$item->title"
 :youtubeId="$item->youtube_id"
 :thumbnail="$item->thumbnail_url"
 :channelName="$item->channel_name"
 :date="$item->published_at?->format('M d, Y')"
 :href="route('videos.show', $item->slug)"
 />
 </div>
 @empty
 <div class="col-span-3 text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 ">
 <svg class="h-8 w-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
 <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
 </svg>
 </div>
 <p class="text-base font-medium text-text-primary">No videos yet</p>
 <p class="mt-1 text-sm text-text-secondary">Video news and updates will appear here.</p>
 </div>
 @endforelse
 </x-sections.grid>

 @if($videos->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$videos" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>
@endsection
