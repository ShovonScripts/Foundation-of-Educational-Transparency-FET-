@extends('layouts.public')

@section('title', $videoNews->title)

@push('seo')
 <x-seo
 :title="$videoNews->title"
 :description="$videoNews->description"
 :image="$videoNews->thumbnail_url"
 :publishedTime="$videoNews->published_at?->toIso8601String()"
 :breadcrumbs="[['name' => 'Videos', 'url' => route('videos')], ['name' => $videoNews->title, 'url' => route('videos.show', $videoNews)]]"
 :schema="['@type' => 'VideoObject']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$videoNews->title"
 eyebrow="Video News"
 :meta="[
 $videoNews->published_at?->format('M d, Y'),
 $videoNews->channel_name,
 ]"
 :images="$videoNews->thumbnail_url ? [$videoNews->thumbnail_url] : null"
 />

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Videos' => route('videos'), $videoNews->title => '#']" class="mb-8" />

 {{-- Video Player --}}
 <div class="overflow-hidden rounded-2xl bg-black shadow-xl aspect-video">
 <iframe
 src="https://www.youtube-nocookie.com/embed/{{ $videoNews->youtube_id }}?autoplay=0&rel=0"
 class="h-full w-full"
 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
 allowfullscreen
 loading="lazy"
 ></iframe>
 </div>

 {{-- Meta bar --}}
 <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-text-secondary pb-6 border-b border-border-light">
 @if($videoNews->featured)
 <x-ui.badge variant="red" dot>Featured</x-ui.badge>
 @endif
 @if($videoNews->published_at)
 <span>{{ $videoNews->published_at->format('M d, Y') }}</span>
 @endif
 @if($videoNews->channel_name)
 <span>&middot;</span>
 <span class="font-medium text-text-primary">{{ $videoNews->channel_name }}</span>
 @endif
 <span class="ml-auto text-xs text-text-muted">{{ number_format($videoNews->view_count) }} views</span>
 </div>

 {{-- Title & Description --}}
 <div class="mt-6">
 <h2 class="text-2xl font-bold text-text-primary md:text-3xl">{{ $videoNews->title }}</h2>

 @if($videoNews->description)
 <div class="mt-4 text-base leading-relaxed text-text-secondary">
 {{ $videoNews->description }}
 </div>
 @endif
 </div>

 {{-- Share / Watch on YouTube --}}
 @php $youtubeIcon = '<svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>'; @endphp
 <div class="mt-8 flex flex-wrap gap-4">
 <x-ui.button
 variant="youtube"
 size="md"
 :href="'https://www.youtube.com/watch?v=' . $videoNews->youtube_id"
 target="_blank"
 rel="noopener noreferrer"
 :icon="$youtubeIcon"
 >
 Watch on YouTube
 </x-ui.button>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- Related Videos --}}
 @if($related->isNotEmpty())
 <x-sections.section background="surface">
 <x-sections.container>
 <x-sections.section-heading
 title="Related Videos"
 subtitle="More video news and updates."
 />
 <x-sections.grid :cols="3" gap="8">
 @foreach($related as $i => $item)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.video-card
 :title="$item->title"
 :youtubeId="$item->youtube_id"
 :thumbnail="$item->thumbnail_url"
 :date="$item->published_at?->format('M d, Y')"
 :href="route('videos.show', $item->slug)"
 />
 </div>
 @endforeach
 </x-sections.grid>
 </x-sections.container>
 </x-sections.section>
 @endif
@endsection
