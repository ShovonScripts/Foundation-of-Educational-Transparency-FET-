@extends('layouts.public')

@section('title', 'Terms of Service')

@push('seo')
 <x-seo
 title="Terms of Service"
 :description="config('fet.description', 'Read the Foundation of Educational Transparency (FET) terms of service governing the use of our website and services.')"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="utility"
 title="Terms of Service"
 subtitle="The terms that govern your use of our website."
 />

 <x-sections.section background="surface" padding="sm">
 <x-sections.container narrow>
 <div class="rounded-3xl bg-white shadow-card ring-1 ring-black/5 p-8 md:p-12 space-y-8">
 <p class="text-sm text-text-secondary">
 Effective date: {{ date('F j, Y') }}
 </p>

 <div class="space-y-6 text-sm leading-relaxed text-text-secondary">
 <section>
 <h2 class="text-lg font-semibold text-text-primary">1. Acceptance of Terms</h2>
 <p class="mt-3">
 By accessing or using this website, you agree to be bound by these terms. If you do not agree, please do
 not use the site.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">2. Acceptable Use</h2>
 <p class="mt-3">
 Content you submit to the public feed must be truthful, respectful, and lawful. You agree not to post
 defamatory, harassing, obscene, or misleading content, and not to infringe on the rights of others.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">3. Content Ownership</h2>
 <p class="mt-3">
 By posting content to our public feed, you grant us a non-exclusive license to display and distribute it on
 this website. You retain ownership of your content.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">4. No Warranty</h2>
 <p class="mt-3">
 Our website and content are provided on an "as is" basis without warranties of any kind. We do not guarantee
 that the site will be uninterrupted or error-free.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">5. Limitation of Liability</h2>
 <p class="mt-3">
 To the maximum extent permitted by law, we are not liable for any damages arising from your use of this
 website or reliance on its content.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">6. Changes to These Terms</h2>
 <p class="mt-3">
 We may update these terms from time to time. Continued use of the site after changes are posted constitutes
 acceptance of the revised terms.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">7. Contact Us</h2>
 <p class="mt-3">
 Questions about these terms? Reach us at
 <a href="mailto:{{ config('fet.contact.email') }}" class="font-medium text-fet hover:text-fet-dark">{{ config('fet.contact.email') }}</a>.
 </p>
 </section>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection