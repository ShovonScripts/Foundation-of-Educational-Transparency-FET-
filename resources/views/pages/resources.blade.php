@extends('layouts.public')

@section('title', 'Resources')

@push('seo')
 <x-seo
 title="Resources"
 description="Access research reports, guides, toolkits, and educational materials from FET."
 :breadcrumbs="[['name' => 'Resources', 'url' => route('resources')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.resources.hero_title') ?? 'Resources'"
 :subtitle="config('fet.resources.hero_subtitle') ?? 'Educational resources, reports, and downloads from FET.'"
 :meta="[$resources->total() . ' resource' . ($resources->total() !== 1 ? 's' : '')]"
 :images="config('fet.resources.hero_images')"
 />

 {{-- Resources List --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.resources.section_title') ?? 'Downloadable Resources'"
 :subtitle="config('fet.resources.section_subtitle') ?? 'Access our research reports, guides, and educational materials.'"
 badge="Resources"
 />
 </div>

 <div class="mx-auto max-w-3xl space-y-3">
 @forelse($resources as $i => $resource)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.resource-card
 :title="$resource->title"
 :description="$resource->short_description"
 :type="$resource->file_type"
 :fileSize="$resource->file_size ? number_format($resource->file_size / 1048576, 1) . ' MB' : null"
 :downloadCount="$resource->download_count"
 :href="route('resources.detail', $resource->slug)"
 />
 </div>
 @empty
 <div class="text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-8 w-8 text-fet/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
 </div>
 <p class="text-base font-medium text-text-primary">No resources yet</p>
 <p class="mt-1 text-sm text-text-secondary">Research reports and educational materials will be available here.</p>
 </div>
 @endforelse
 </div>
 @if($resources->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$resources" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>
@endsection
