@extends('layouts.public')

@section('title', 'Contact Us')

@push('seo')
 <x-seo
 title="Contact Us"
 description="Get in touch with the Foundation of Educational Transparency. Contact us for inquiries, partnerships, or more information."
 type="website"
 :breadcrumbs="[['name' => 'Contact', 'url' => route('contact')]]"
 :schema="['@type' => 'ContactPage']"
 />
@endpush
@section('meta_description', 'Get in touch with FET. Send us a message, find our contact information, or follow us on social media.')

@section('content')
 <x-sections.hero
 variant="utility"
 :title="config('fet.contact.hero_title') ?? 'Contact Us'"
 :subtitle="config('fet.contact.hero_subtitle') ?? 'Get in touch with FET. We\'d love to hear from you.'"
 :meta="[
 config('fet.contact.email') ? 'Email: ' . config('fet.contact.email') : null,
 config('fet.contact.phone') && config('fet.contact.phone') !== '+880-XXXXXXXX' ? 'Call: ' . config('fet.contact.phone') : null,
 config('fet.contact.office_hours') ? 'Office hours: ' . config('fet.contact.office_hours') : null,
 ]"
 :images="config('fet.contact.hero_images')"
 />

 {{-- Contact Section --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="grid gap-12 lg:grid-cols-2">
 {{-- Contact Form --}}
 <div class="animate animate-fade-up">
 <span class="badge-green mb-4 inline-block">Get in Touch</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary">Send Us a Message</h2>
 <p class="mt-3 text-text-secondary">Have a question, suggestion, or want to collaborate? Fill out the form and we'll get back to you.</p>

 <livewire:public.contact-form />
 </div>

 {{-- Contact Info --}}
 <div class="animate animate-slide-right space-y-6" style="--stagger-delay: 200ms">
 <span class="badge-orange mb-4 inline-block">Contact Information</span>
 <h2 class="text-3xl font-bold tracking-tight text-text-primary">Other Ways to Reach Us</h2>
 <p class="mt-3 text-text-secondary">Choose the option that works best for you.</p>

 <div class="space-y-4 mt-8">
 @if(config('fet.contact.address'))
 <div class="flex items-start gap-4 rounded-2xl bg-surface p-5 border border-border-light/50">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 </div>
 <div>
  <h4 class="text-sm font-semibold text-text-primary">Address</h4>
  <p class="mt-1 text-sm text-text-secondary whitespace-pre-line">{{ config('fet.contact.address') }}</p>
 </div>
 </div>
 @endif
 @if(config('fet.contact.phone') && config('fet.contact.phone') !== '+880-XXXXXXXX')
 <div class="flex items-start gap-4 rounded-2xl bg-surface p-5 border border-border-light/50">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-fet-accent/10 text-fet-accent">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
 </div>
 <div>
 <h4 class="text-sm font-semibold text-text-primary">Phone</h4>
 <a href="tel:{{ config('fet.contact.phone') }}" class="mt-1 text-sm text-fet hover:underline">{{ config('fet.contact.phone') }}</a>
 </div>
 </div>
 @endif
 @if(config('fet.contact.email'))
 <div class="flex items-start gap-4 rounded-2xl bg-surface p-5 border border-border-light/50">
 <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
 </div>
 <div>
 <h4 class="text-sm font-semibold text-text-primary">Email</h4>
 <a href="mailto:{{ config('fet.contact.email') }}" class="mt-1 text-sm text-fet hover:underline">{{ config('fet.contact.email') }}</a>
 </div>
 </div>
 @endif
 </div>

 {{-- Social --}}
 <div class="mt-8">
 <h4 class="text-sm font-semibold text-text-primary mb-4">Follow Us</h4>
 <div class="flex items-center gap-2">
 @foreach(config('fet.social') as $platform => $url)
 @if($url && $url !== '#')
 <x-layout.social-icon :href="$url" :label="ucfirst($platform)" variant="outline">
 <span class="text-xs font-bold uppercase">{{ substr($platform, 0, 2) }}</span>
 </x-layout.social-icon>
 @endif
 @endforeach
 </div>
 </div>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>

 {{-- FAQ --}}
 <x-sections.section background="surface">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 title="Frequently Asked Questions"
 subtitle="Quick answers to common questions."
 badge="FAQ"
 />
 </div>

 @forelse($faqs as $category => $grouped)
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
 @empty
 <p class="text-center py-8 text-text-secondary">No FAQs available yet.</p>
 @endforelse
 </x-sections.container>
 </x-sections.section>
@endsection
