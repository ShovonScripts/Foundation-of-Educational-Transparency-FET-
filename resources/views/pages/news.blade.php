@extends('layouts.public')

@section('title', 'FET News')

@push('seo')
 <x-seo
 title="FET News"
 description="Latest news, announcements, and updates from the Foundation of Educational Transparency."
 :breadcrumbs="[['name' => 'News', 'url' => route('news')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.news.hero_title') ?? 'FET News'"
 :subtitle="config('fet.news.hero_subtitle') ?? 'Latest news, announcements, and updates from the Foundation of Educational Transparency.'"
 :meta="[$news->total() . ' news item' . ($news->total() !== 1 ? 's' : '')]"
 :images="config('fet.news.hero_images')"
 />

 {{-- News List --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.news.section_title') ?? 'Latest News'"
 :subtitle="config('fet.news.section_subtitle') ?? 'Stay informed with the latest updates from FET.'"
 badge="News"
 />
 </div>
 <x-sections.grid :cols="3" gap="8">
 @forelse($news as $i => $item)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.news-card
 :title="$item->title"
 :excerpt="$item->excerpt"
 :date="$item->published_at?->format('M d, Y')"
 :source="$item->news_source"
 :isNew="$item->featured"
 :isExternal="$item->is_external"
 :image="$item->featured_image ? (str_starts_with($item->featured_image, 'http') ? $item->featured_image : Storage::url($item->featured_image)) : null"
 :href="$item->is_external && $item->source_url ? $item->source_url : route('news.detail', $item->slug)"
 />
 </div>
 @empty
 <div class="col-span-full text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-8 w-8 text-fet/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
 </div>
 <p class="text-base font-medium text-text-primary">No news yet</p>
 <p class="mt-1 text-sm text-text-secondary">Latest updates and announcements will appear here.</p>
 </div>
 @endforelse
 </x-sections.grid>
 @if($news->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$news" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>

@endsection
