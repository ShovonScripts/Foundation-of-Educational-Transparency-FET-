@extends('layouts.public')

@section('title', $album->meta_title ?? $album->title)

@push('seo')
 <x-seo
 :title="$album->meta_title ?? $album->title"
 :description="$album->meta_description ?? $album->description"
 :image="$album->og_image ? Storage::disk('public')->url($album->og_image) : ($album->cover_image ? Storage::disk('public')->url($album->cover_image) : null)"
 :canonical="$album->canonical_url"
 :breadcrumbs="[['name' => 'Gallery', 'url' => route('gallery')], ['name' => $album->title, 'url' => route('gallery.detail', $album)]]"
 :schema="['@type' => 'WebPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$album->title"
 :subtitle="$album->description"
 eyebrow="Gallery Album"
 :meta="[$album->published_at?->format('M d, Y')]"
 :images="$album->cover_image ? (str_starts_with($album->cover_image, 'http') ? $album->cover_image : Storage::disk('public')->url($album->cover_image)) : null"
 />

 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Gallery' => route('gallery'), $album->title => '#']" class="mb-8" />
 </div>
 <div class="columns-1 gap-4 sm:columns-2 lg:columns-3 xl:columns-4 space-y-4">
 @forelse($album->images as $i => $image)
 <div class="animate animate-fade-up break-inside-avoid" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.gallery-card
 :image="$image->image_path"
 :title="$image->caption ?? $album->title"
 :date="$album->published_at?->format('Y')"
 />
 </div>
 @empty
 <div class="col-span-full text-center py-12 text-text-secondary">
 <p>No images in this album yet.</p>
 </div>
 @endforelse
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
