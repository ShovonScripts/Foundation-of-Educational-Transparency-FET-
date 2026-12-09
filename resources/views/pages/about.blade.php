@extends('layouts.public')

@section('title', 'About Us')

@push('seo')
 <x-seo
 title="About Us"
 description="Learn about the Foundation of Educational Transparency (FET), our mission, vision, and core values."
 type="website"
 :breadcrumbs="[['name' => 'About', 'url' => route('about')]]"
 :schema="['@type' => 'AboutPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.about.hero_title') ?? 'About ' . config('fet.short_name')"
 :subtitle="config('fet.about.hero_subtitle') ?? 'Learn more about the Foundation of Educational Transparency, our mission, and vision.'"
 :images="config('fet.about.hero_images')"
 />

 {{-- Overview --}}
 <x-sections.section background="white" pattern>
 <x-sections.container>
 <div class="grid items-center gap-12 lg:grid-cols-2">
 <div class="animate animate-fade-up">
 <span class="badge-green mb-4 inline-block">Who We Are</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary md:text-4xl">A Movement Born in 2021</h2>
 <div class="prose-fet mt-6">
 <p>Founded in 2021, the Foundation of Educational Transparency (FET) began with a simple yet powerful idea — to make education not just a privilege, but a path toward a more transparent and humane society.</p>
 <p>What started as a small volunteer-driven initiative to promote reading and moral development has now evolved into a national movement for educational reform, cultural awareness, and skill empowerment.</p>
 <p>Over the years, FET has brought together educators, youth leaders, and social workers who share one vision — to nurture knowledge, ethics, and empathy as the foundation of national progress.</p>
 </div>
 <div class="mt-8 flex flex-wrap gap-4">
 <x-ui.button variant="primary" href="{{ route('about.mission') }}" size="md">Our Mission & Vision</x-ui.button>
 </div>
 </div>
 <div class="animate animate-slide-right" style="--stagger-delay: 200ms">
 <div class="relative">
 @php
 $overviewImage = config('fet.about.overview_image');
 $overviewImageUrl = $overviewImage
 ? (str_starts_with($overviewImage, 'http') ? $overviewImage : Storage::disk('public')->url($overviewImage))
 : null;
 @endphp
 @if($overviewImageUrl)
 <div class="aspect-[4/3] overflow-hidden rounded-3xl">
 <x-image :src="$overviewImageUrl" :alt="config('fet.about.overview_title') ?? 'About ' . config('fet.short_name')"
 class="h-full w-full object-cover" :lazy="true" sizes="(max-width: 767px) 100vw, 50vw" />
 </div>
 @else
 <div class="aspect-[4/3] rounded-3xl bg-gradient-to-br from-fet/10 to-fet/20 flex items-center justify-center">
 <svg class="h-24 w-24 text-fet/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
 </svg>
 </div>
 @endif
 <div class="absolute -bottom-4 -right-4 rounded-2xl bg-fet px-6 py-4 text-white shadow-elevated">
 <div class="text-2xl font-bold">5+</div>
 <div class="text-xs text-white/70">Years of Service</div>
 </div>
 </div>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- Values --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Our Core Values"
 subtitle="The principles that guide everything we do."
 badge="Values"
 />
 </div>
 <x-sections.grid :cols="3" gap="8">
 @php
 $values = [
 ['icon' => '<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'title' => 'Transparency', 'desc' => 'We believe in open, honest communication and accountability in all educational matters.'],
 ['icon' => '<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'title' => 'Innovation', 'desc' => 'We embrace innovative approaches to solve educational challenges and drive positive change.'],
 ['icon' => '<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'title' => 'Community', 'desc' => 'We build strong networks of educators, students, and advocates committed to reform.'],
 ['icon' => '<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', 'title' => 'Education', 'desc' => 'Quality education is a fundamental right. We work to make it accessible for all.'],
 ['icon' => '<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>', 'title' => 'Accountability', 'desc' => 'We hold ourselves and educational institutions accountable to the highest standards.'],
 ['icon' => '<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'title' => 'Global Reach', 'desc' => 'We connect local efforts with global best practices in educational transparency.'],
 ];
 @endphp
 @foreach($values as $i => $value)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-ui.card variant="default" hover>
 <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-fet/10 text-fet">
 {!! $value['icon'] !!}
 </div>
 <h3 class="mt-4 text-lg font-semibold text-text-primary">{{ $value['title'] }}</h3>
 <p class="mt-2 text-sm leading-relaxed text-text-secondary">{{ $value['desc'] }}</p>
 </x-ui.card>
 </div>
 @endforeach
 </x-sections.grid>
 </x-sections.container>
 </x-sections.section>

 {{-- Testimonials --}}
 <x-cards.testimonial-carousel
 :testimonials="$testimonials"
 title="What People Say"
 subtitle="Voices from our community and partners."
 badge="Testimonials"
 background="surface"
 :autoplay="true"
 :interval="5000"
 />

 {{-- Partners --}}
 @if($partners->isNotEmpty())
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up text-center">
 <x-sections.section-heading
 title="Our Partners"
 subtitle="Organizations that support our mission."
 badge="Partners"
 />
 </div>
 <div class="mt-10 grid grid-cols-2 gap-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
 @foreach($partners as $partner)
 <a href="{{ $partner->website_url ?? '#' }}" target="_blank" rel="noopener noreferrer"
 class="flex items-center justify-center rounded-2xl border border-border-light/50 bg-white p-6 transition-all duration-300 grayscale hover:grayscale-0 hover:border-fet/20 hover:shadow-soft hover:-translate-y-0.5">
 @if($partner->logo)
 <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
 class="h-10 w-auto max-w-full object-contain md:h-12" loading="lazy">
 @else
 <span class="text-sm font-semibold text-text-muted text-center">{{ $partner->name }}</span>
 @endif
 </a>
 @endforeach
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- FAQ --}}
 @if($faqs->isNotEmpty())
 <x-sections.section background="surface">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Frequently Asked Questions"
 subtitle="Quick answers to common questions."
 badge="FAQ"
 />
 </div>

 @foreach($faqs as $category => $grouped)
 <div class="animate animate-fade-up space-y-3" style="--stagger-delay: 200ms">
 @if($category)
 <h3 class="mt-8 mb-4 text-lg font-semibold text-text-primary">{{ $category }}</h3>
 @endif
 @foreach($grouped as $faq)
 <x-ui.accordion :title="$faq->question">
 {{ $faq->answer }}
 </x-ui.accordion>
 @endforeach
 </div>
 @endforeach

 <div class="mt-10 text-center animate animate-fade-up">
 <p class="text-sm text-text-secondary">
 Still have questions?
 <a href="{{ route('contact') }}" class="font-medium text-fet hover:underline">Contact us</a>
 </p>
 </div>
 </x-sections.container>
 </x-sections.section>
 @endif

 {{-- CTA --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.cta
 title="Join Our Mission"
 subtitle="Be part of the change. Together, we can transform education in Bangladesh."
 variant="accent"
 >
 <x-ui.button variant="white" href="{{ route('contact') }}" size="lg" pill>
 Contact Us
 </x-ui.button>
 </x-sections.cta>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
