@extends('layouts.public')

@section('title', $newsItem->meta_title ?? $newsItem->title)

@push('seo')
 <x-seo
 :title="$newsItem->meta_title ?? $newsItem->title"
 :description="$newsItem->meta_description ?? $newsItem->excerpt"
 :image="$newsItem->og_image ? Storage::disk('public')->url($newsItem->og_image) : ($newsItem->featured_image ? Storage::disk('public')->url($newsItem->featured_image) : null)"
 :canonical="$newsItem->canonical_url"
 :publishedTime="$newsItem->published_at?->toIso8601String()"
 :breadcrumbs="[['name' => 'News', 'url' => route('news')], ['name' => $newsItem->title, 'url' => route('news.detail', $newsItem)]]"
 :schema="['@type' => 'NewsArticle']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$newsItem->title"
 :subtitle="$newsItem->excerpt"
 eyebrow="News"
 :meta="[
 $newsItem->published_at?->format('M d, Y'),
 $newsItem->news_source,
 ]"
 :images="$newsItem->featured_image ? (str_starts_with($newsItem->featured_image, 'http') ? $newsItem->featured_image : Storage::url($newsItem->featured_image)) : null"
 />

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['News' => route('news'), $newsItem->title => '#']" class="mb-8" />

 {{-- Meta bar --}}
 <div class="flex flex-wrap items-center gap-3 text-sm text-text-secondary mb-8 pb-8 border-b border-border-light">
 @if($newsItem->featured)
 <x-ui.badge variant="green" dot>Featured</x-ui.badge>
 @endif
 <span>{{ $newsItem->published_at?->format('M d, Y') }}</span>
 @if($newsItem->news_source)
 <span>&middot;</span>
 <span>{{ $newsItem->news_source }}</span>
 @endif
 <span class="ml-auto text-xs text-text-muted">{{ number_format($newsItem->view_count) }} views</span>
 </div>

 {{-- Author --}}
 @if($newsItem->author)
 <div class="flex items-center gap-3 mb-8">
 <div class="flex h-10 w-10 items-center justify-center rounded-full bg-fet/10 text-sm font-bold text-fet">
 {{ strtoupper(substr($newsItem->author->name, 0, 1)) }}
 </div>
 <div>
 <p class="text-sm font-semibold text-text-primary">{{ $newsItem->author->name }}</p>
 <p class="text-xs text-text-muted">Author</p>
 </div>
 </div>
 @endif

 {{-- Content --}}
 <div class="prose-fet max-w-none">
 {!! $newsItem->content !!}
 </div>

 {{-- Source link --}}
 @if($newsItem->source_url)
 @php $sourceIcon = '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>'; @endphp
 <div class="mt-10 flex justify-center">
 <x-ui.button
 variant="primary"
 size="lg"
 :href="$newsItem->source_url"
 target="_blank"
 rel="noopener noreferrer"
 :icon="$sourceIcon"
 >
 Read Original Article
 </x-ui.button>
 </div>
 <p class="mt-3 text-center text-xs text-text-muted">
 Published in <span class="font-medium">{{ $newsItem->news_source ?? 'external media' }}</span>
 </p>
 @endif
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
