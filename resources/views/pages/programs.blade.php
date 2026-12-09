@extends('layouts.public')

@section('title', 'Our Programs')

@push('seo')
 <x-seo
 title="Our Programs"
 description="Explore programs and initiatives by FET designed to promote educational transparency in Bangladesh."
 :breadcrumbs="[['name' => 'Programs', 'url' => route('programs')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.programs.hero_title') ?? 'Our Programs'"
 :subtitle="config('fet.programs.hero_subtitle') ?? 'Explore our initiatives and programs designed to promote educational transparency.'"
 :meta="[$programs->total() . ' program' . ($programs->total() !== 1 ? 's' : '')]"
 :images="config('fet.programs.hero_images')"
 />

 {{-- Programs Overview --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.programs.section_title') ?? 'What We Do'"
 :subtitle="config('fet.programs.section_subtitle') ?? 'Our programs are designed to create lasting impact in Bangladesh\'s education sector.'"
 badge="Programs"
 />
 </div>
 <x-sections.grid :cols="3" gap="8">
 @forelse($programs as $i => $program)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
  <x-cards.program-card
  :title="$program->title"
  :description="$program->short_description"
  :image="$program->thumbnail ? (str_starts_with($program->thumbnail, 'http') ? $program->thumbnail : Storage::disk('public')->url($program->thumbnail)) : null"
  :icon="$program->icon"
  :href="route('programs.detail', $program->slug)"
  />
 </div>
 @empty
 <div class="col-span-full text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-8 w-8 text-fet/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
 </div>
 <p class="text-base font-medium text-text-primary">No programs yet</p>
 <p class="mt-1 text-sm text-text-secondary">Our programs are being developed. Check back soon!</p>
 </div>
 @endforelse
 </x-sections.grid>
 @if($programs->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$programs" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>

 {{-- CTA --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.cta
 title="Interested in Our Programs?"
 subtitle="Learn more about how you can participate or support our initiatives."
 variant="green"
 >
 <x-ui.button variant="gradient-accent" href="{{ route('contact') }}" size="lg" pill>
 Get in Touch
 </x-ui.button>
 </x-sections.cta>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
