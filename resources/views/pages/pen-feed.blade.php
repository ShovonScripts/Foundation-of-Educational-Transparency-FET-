@extends('layouts.public')

@section('title', 'PEN Feed - Positive Education for Nation')

@push('seo')
    <x-seo
        title="PEN Feed - Positive Education for Nation"
        description="Share your thoughts and opinions on positive education. Join the PEN community discussion."
        :breadcrumbs="[['name' => 'PEN', 'url' => route('pen')], ['name' => 'Feed', 'url' => route('pen.feed')]]"
        :schema="['@type' => 'CollectionPage']"
    />
@endpush

@section('content')
    <x-sections.hero
        variant="listing"
        :title="config('fet.pen.hero_title') ?? 'PEN Feed'"
        :subtitle="config('fet.pen.hero_subtitle') ?? 'Share your thoughts, opinions, and ideas about positive education.'"
        :images="config('fet.pen.hero_images')"
    />

    <x-sections.section background="white">
        <x-sections.container>
            <livewire:public.pen-feed />
        </x-sections.container>
    </x-sections.section>
@endsection
