@extends('layouts.public')

@section('title', $resource->meta_title ?? $resource->title)

@push('seo')
 <x-seo
 :title="$resource->meta_title ?? $resource->title"
 :description="$resource->meta_description ?? $resource->short_description"
 :image="$resource->og_image ? Storage::disk('public')->url($resource->og_image) : ($resource->thumbnail ? Storage::disk('public')->url($resource->thumbnail) : null)"
 :canonical="$resource->canonical_url"
 :breadcrumbs="[['name' => 'Resources', 'url' => route('resources')], ['name' => $resource->title, 'url' => route('resources.detail', $resource)]]"
 :schema="['@type' => 'WebPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$resource->title"
 :subtitle="$resource->short_description"
 eyebrow="Resource"
 :meta="[
 $resource->file_type ? strtoupper($resource->file_type) : null,
 $resource->file_size ? number_format($resource->file_size / 1048576, 1) . ' MB' : null,
 ]"
 :images="$resource->thumbnail ? (str_starts_with($resource->thumbnail, 'http') ? $resource->thumbnail : Storage::disk('public')->url($resource->thumbnail)) : null"
 >
 @if($resource->file_path || $resource->external_url)
 <x-ui.button variant="white" :href="$resource->external_url ?? Storage::disk('public')->url($resource->file_path)" size="md" pill>
 Download Resource
 </x-ui.button>
 @endif
 </x-sections.hero>

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Resources' => route('resources'), $resource->title => '#']" class="mb-8" />

 <div class="prose-fet max-w-none">
 {!! $resource->description !!}
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
