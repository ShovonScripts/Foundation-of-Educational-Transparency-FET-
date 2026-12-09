@extends('layouts.public')

@section('title', 'Our Mission & Vision')

@push('seo')
 <x-seo
 title="Our Mission & Vision"
 description="Learn about FET's mission to promote educational transparency and our vision for an equitable education system in Bangladesh."
 :breadcrumbs="[['name' => 'About', 'url' => route('about')], ['name' => 'Mission & Vision', 'url' => route('about.mission')]]"
 :schema="['@type' => 'WebPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.about.mission_title') ?? 'Our Mission & Vision'"
 subtitle="Understanding our purpose, goals, and the change we strive to create."
 :images="config('fet.about.hero_images')"
 />

 {{-- Mission --}}
 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <div class="text-center">
 <span class="badge-green mb-4 inline-block">Our Mission</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary md:text-4xl">What We Stand For</h2>
 </div>
 <div class="prose-fet mt-8 mx-auto max-w-3xl text-center">
 <p class="text-lg leading-relaxed">To promote educational transparency through research, advocacy, and community engagement across Bangladesh. We believe that transparent education systems create accountable institutions, empowered citizens, and a brighter future for all.</p>
 </div>
 </div>

 <div class="mt-16 grid gap-8 md:grid-cols-3">
 @php
 $goals = [
 ['num' => '01', 'title' => 'Research & Analysis', 'desc' => 'Conducting thorough research on educational practices, policies, and outcomes to identify areas for improvement.'],
 ['num' => '02', 'title' => 'Advocacy & Awareness', 'desc' => 'Raising awareness about the importance of transparency in education and advocating for policy reforms.'],
 ['num' => '03', 'title' => 'Community Engagement', 'desc' => 'Building a network of educators, students, and citizens committed to promoting educational transparency.'],
 ];
 @endphp
 @foreach($goals as $i => $goal)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 100 }}ms">
 <div class="rounded-2xl bg-surface p-8 text-center border border-border-light/50">
 <span class="text-5xl font-black gradient-text">{{ $goal['num'] }}</span>
 <h3 class="mt-4 text-xl font-semibold text-text-primary">{{ $goal['title'] }}</h3>
 <p class="mt-3 text-sm leading-relaxed text-text-secondary">{{ $goal['desc'] }}</p>
 </div>
 </div>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- Vision --}}
 <x-sections.section background="surface" pattern>
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <div class="text-center">
 <span class="badge-orange mb-4 inline-block">Our Vision</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary md:text-4xl">The Future We Envision</h2>
 </div>
 <div class="prose-fet mt-8 mx-auto max-w-3xl text-center">
 <p class="text-lg leading-relaxed">A transparent and equitable education system that empowers every citizen of Bangladesh. We envision a nation where every student has access to quality education, every educator is supported, and every institution is accountable.</p>
 </div>
 </div>

 <div class="mt-12 grid gap-6 md:grid-cols-2">
 @php
 $visionPoints = [
 ['title' => 'Equal Access', 'desc' => 'Every child in Bangladesh deserves access to quality education regardless of their background.'],
 ['title' => 'Informed Citizens', 'desc' => 'Education that empowers students with knowledge, critical thinking, and civic responsibility.'],
 ['title' => 'Accountable Institutions', 'desc' => 'Educational institutions that operate with transparency and are accountable to the communities they serve.'],
 ['title' => 'Sustainable Development', 'desc' => 'Building an education system that supports long-term national development and global competitiveness.'],
 ];
 @endphp
 @foreach($visionPoints as $i => $point)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 100 }}ms">
 <div class="flex items-start gap-4 rounded-2xl bg-white p-6 border border-border-light/50">
 <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fet-accent/10 text-fet-accent">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
 </div>
 <div>
 <h3 class="font-semibold text-text-primary">{{ $point['title'] }}</h3>
 <p class="mt-1 text-sm text-text-secondary">{{ $point['desc'] }}</p>
 </div>
 </div>
 </div>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- CTA --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.cta
 title="Support Our Vision"
 subtitle="Help us build a transparent and equitable education system for Bangladesh."
 variant="green"
 >
 <x-ui.button variant="gradient-accent" href="{{ route('contact') }}" size="lg" pill>
 Get Involved
 </x-ui.button>
 </x-sections.cta>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
