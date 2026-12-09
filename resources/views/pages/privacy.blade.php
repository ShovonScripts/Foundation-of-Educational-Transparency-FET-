@extends('layouts.public')

@section('title', 'Privacy Policy')

@push('seo')
 <x-seo
 title="Privacy Policy"
 :description="config('fet.description', 'Read the Foundation of Educational Transparency (FET) privacy policy covering data collection, use, and protection.')"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="utility"
 title="Privacy Policy"
 subtitle="How we collect, use, and protect your information."
 />

 <x-sections.section background="surface" padding="sm">
 <x-sections.container narrow>
 <div class="rounded-3xl bg-white shadow-card ring-1 ring-black/5 p-8 md:p-12 space-y-8">
 <p class="text-sm text-text-secondary">
 Effective date: {{ date('F j, Y') }}
 </p>

 <div class="space-y-6 text-sm leading-relaxed text-text-secondary">
 <section>
 <h2 class="text-lg font-semibold text-text-primary">1. Information We Collect</h2>
 <p class="mt-3">
 We collect information you provide directly, including your name, email address, and any message content
 you submit through our contact form, newsletter subscription, or public feed. When you create an account,
 we also store a username and password (secured using standard password hashing).
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">2. How We Use Your Information</h2>
 <p class="mt-3">
 We use your information to respond to your inquiries, send the newsletter you request, manage your account,
 and improve our services. We do not sell, rent, or trade your personal information to third parties.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">3. Data Retention</h2>
 <p class="mt-3">
 We retain your information only as long as necessary to fulfill the purposes described in this policy or as
 required by law. You may request deletion of your account and associated data at any time.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">4. Cookies</h2>
 <p class="mt-3">
 We use essential cookies to keep you signed in and to protect against cross-site request forgery. We do not
 use advertising or tracking cookies.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">5. Your Rights</h2>
 <p class="mt-3">
 You may access, correct, or delete your personal information, and you may opt out of the newsletter at any
 time using the unsubscribe link in each email.
 </p>
 </section>

 <section>
 <h2 class="text-lg font-semibold text-text-primary">6. Contact Us</h2>
 <p class="mt-3">
 Questions about this policy? Reach us at
 <a href="mailto:{{ config('fet.contact.email') }}" class="font-medium text-fet hover:text-fet-dark">{{ config('fet.contact.email') }}</a>.
 </p>
 </section>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection