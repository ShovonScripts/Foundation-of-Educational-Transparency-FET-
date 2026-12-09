@extends('layouts.public')

@section('title', 'Blog')

@push('seo')
 <x-seo
 title="Blog"
 description="Read the latest articles, insights, and updates on educational transparency from FET."
 :breadcrumbs="[['name' => 'Blog', 'url' => route('blog')]]"
 :schema="['@type' => 'Blog']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.blog.hero_title') ?? 'Our Blog'"
 :subtitle="config('fet.blog.hero_subtitle') ?? 'Read our latest articles, insights, and updates on educational transparency.'"
 :meta="[$blogs->total() . ' article' . ($blogs->total() !== 1 ? 's' : '')]"
 :images="config('fet.blog.hero_images')"
 />

 {{-- Blog Posts --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.blog.section_title') ?? 'Latest Articles'"
 :subtitle="config('fet.blog.section_subtitle') ?? 'Insights and analysis on educational transparency.'"
 badge="Blog"
 />
 </div>
 <x-sections.grid :cols="3" gap="8">
 @forelse($blogs as $i => $post)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.blog-card
 :title="$post->title"
 :excerpt="$post->excerpt"
 :date="$post->published_at?->format('M d, Y')"
 :author="$post->author?->name"
 :category="$post->category?->name"
 :image="$post->featured_image"
 :href="route('blog.post', $post->slug)"
 />
 </div>
 @empty
 <div class="col-span-full text-center py-12 text-text-secondary">
 <p>No blog posts published yet. Check back soon!</p>
 </div>
 @endforelse
 </x-sections.grid>

 {{-- Pagination --}}
 @if($blogs->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$blogs" />
 </div>
 @endif
  </x-sections.container>
  </x-sections.section>
@endsection
