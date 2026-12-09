@props([
    'title' => 'Stay Updated',
    'subtitle' => 'Get the latest updates and news delivered to your inbox.',
    'buttonText' => 'Subscribe',
])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-3xl bg-gradient-to-br from-fet to-fet-dark p-8 md:p-12']) }}>
    {{-- Decorations --}}
    <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-fet-light/15 blur-[80px] animate-float-slow"></div>
    <div class="pointer-events-none absolute -bottom-16 -left-16 h-36 w-36 rounded-full bg-fet-accent-light/10 blur-[80px] animate-float" style="animation-delay: -2s"></div>
    <div class="pointer-events-none absolute inset-0 bg-dot-pattern opacity-[0.03]"></div>

    <div class="relative mx-auto max-w-lg text-center">
        <div class="animate animate-fade-up">
            <h3 class="text-2xl font-bold text-white md:text-3xl">{{ $title }}</h3>
            <p class="mt-3 text-white/70">{{ $subtitle }}</p>
        </div>

        <livewire:public.newsletter-subscribe :button-text="$buttonText" />
    </div>
</div>
