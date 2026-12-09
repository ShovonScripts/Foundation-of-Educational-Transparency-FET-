@extends('layouts.public')

@section('title', $program->meta_title ?? $program->title)

@push('seo')
 <x-seo
 :title="$program->meta_title ?? $program->title"
 :description="$program->meta_description ?? $program->short_description"
 :image="$program->og_image ? Storage::disk('public')->url($program->og_image) : ($program->thumbnail ? Storage::disk('public')->url($program->thumbnail) : null)"
 :canonical="$program->canonical_url"
 :breadcrumbs="[['name' => 'Programs', 'url' => route('programs')], ['name' => $program->title, 'url' => route('programs.detail', $program)]]"
 :schema="['@type' => 'WebPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$program->title"
 :subtitle="$program->short_description"
 eyebrow="Program"
 :meta="[$program->updated_at ? 'Updated ' . $program->updated_at->format('M d, Y') : null]"
 :images="$program->thumbnail ? (str_starts_with($program->thumbnail, 'http') ? $program->thumbnail : Storage::disk('public')->url($program->thumbnail)) : null"
 />

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Programs' => route('programs'), $program->title => '#']" class="mb-8" />

 <div class="prose-fet max-w-none">
 {!! $program->description !!}
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
