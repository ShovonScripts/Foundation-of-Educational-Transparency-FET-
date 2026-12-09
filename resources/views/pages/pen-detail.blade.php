@extends('layouts.public')

@section('title', $article->meta_title ?? $article->title)

@push('seo')
 <x-seo
 :title="$article->meta_title ?? $article->title"
 :description="$article->meta_description ?? $article->excerpt"
 :image="$article->og_image ? Storage::disk('public')->url($article->og_image) : ($article->featured_image ? Storage::disk('public')->url($article->featured_image) : null)"
 :canonical="$article->canonical_url"
 type="article"
 :publishedTime="$article->published_at?->toIso8601String()"
 :authorName="$article->author?->name"
 :sectionTags="$article->category?->name"
 :breadcrumbs="[['name' => 'PEN', 'url' => route('pen')], ['name' => $article->title, 'url' => route('pen.detail', $article)]]"
 :schema="['@type' => 'Article']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$article->title"
 :subtitle="$article->excerpt"
 :eyebrow="$article->category?->name ?? 'PEN Article'"
 :meta="[
 $article->author?->name ? 'By ' . $article->author->name : null,
 $article->published_at?->format('M d, Y'),
 ]"
 :images="$article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : Storage::disk('public')->url($article->featured_image)) : null"
 />

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['PEN' => route('pen'), $article->title => '#']" class="mb-8" />
 <div class="flex flex-wrap gap-4 text-sm text-text-secondary mb-8 pb-8 border-b border-border-light">
 <span>By {{ $article->author?->name ?? 'Unknown' }}</span>
 <span>{{ $article->published_at?->format('M d, Y') }}</span>
 @if($article->category)
 <span>{{ $article->category->name }}</span>
 @endif
 </div>

 <div class="prose-fet max-w-none">
 {!! $article->content !!}
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
