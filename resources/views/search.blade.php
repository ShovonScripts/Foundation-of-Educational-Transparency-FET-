@extends('layouts.public')

@section('title', $query ? "Search: {$query}" : 'Search')

@section('content')
    <x-sections.hero
        variant="utility"
        :title="$query ? 'Search Results' : 'Search'"
        :subtitle="$query ? 'Showing results for \"' . e($query) . '\"' : 'Search across all content'"
    />

    <x-sections.section background="white">
        <x-sections.container narrow>
            <div class="animate animate-fade-up">
                <livewire:public.global-search :query="$query" :type="$type" :sort="$sort" />
            </div>
        </x-sections.container>
    </x-sections.section>
@endsection
