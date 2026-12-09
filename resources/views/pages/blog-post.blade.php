@extends('layouts.public')

@section('title', $blog->meta_title ?? $blog->title)

@push('seo')
 <x-seo
 :title="$blog->meta_title ?? $blog->title"
 :description="$blog->meta_description ?? $blog->excerpt"
 :image="$blog->og_image ? Storage::disk('public')->url($blog->og_image) : ($blog->featured_image ? Storage::disk('public')->url($blog->featured_image) : null)"
 :canonical="$blog->canonical_url"
 type="article"
 :publishedTime="$blog->published_at?->toIso8601String()"
 :modifiedTime="$blog->updated_at->toIso8601String()"
 :authorName="$blog->author?->name"
 :sectionTags="$blog->category?->name"
 :breadcrumbs="[['name' => 'Blog', 'url' => route('blog')], ['name' => $blog->title, 'url' => route('blog.post', $blog)]]"
 :schema="['@type' => 'Article']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$blog->title"
 :subtitle="$blog->excerpt"
 :eyebrow="$blog->category?->name ?? 'Article'"
 :meta="[
 $blog->author?->name ? 'By ' . $blog->author->name : null,
 $blog->published_at?->format('M d, Y'),
 ]"
 :images="$blog->featured_image ? (str_starts_with($blog->featured_image, 'http') ? $blog->featured_image : Storage::disk('public')->url($blog->featured_image)) : null"
 />

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Blog' => route('blog'), $blog->title => '#']" class="mb-8" />
 <article class="prose-fet">
 <div class="flex items-center gap-4 text-sm text-text-muted mb-8 pb-8 border-b border-border-light">
 <span>By {{ $blog->author?->name ?? 'Unknown' }}</span>
 <span>{{ $blog->published_at?->format('M d, Y') }}</span>
 <span>{{ $blog->category?->name }}</span>
 </div>

 <div class="prose-fet max-w-none">
 {!! $blog->content !!}
 </div>
 <div class="mt-8 flex items-center gap-6 border-t border-border-light pt-6">
 @auth
 <x-blog.like-button :blog="$blog" :isLiked="$isLiked" />
 @else
 <a href="{{ route('login') }}"
 class="inline-flex items-center gap-1.5 text-sm font-medium text-text-muted transition-colors hover:text-fet">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
 d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
 </svg>
 <span>{{ $blog->likes_count }}</span>
 </a>
 @endauth
 <x-blog.share-buttons :title="$blog->title" :url="route('blog.post', $blog)" />
 </div>
 <div class="mt-8 border-t border-border-light pt-6" x-data="{ showComments: false }">
 <button @click="showComments = !showComments"
 class="inline-flex items-center gap-1.5 text-sm font-medium text-text-muted transition-colors hover:text-fet">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
 d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
 </svg>
 <span>Comments ({{ $blog->comments_count }})</span>
 </button>
 <div x-show="showComments" x-collapse.duration.200ms class="mt-4" style="display: none;">
 <x-blog.comments-section :blog="$blog" :comments="$comments" />
 </div>
 </div>
 </article>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
