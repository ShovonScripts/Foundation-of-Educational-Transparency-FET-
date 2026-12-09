@props([
 'testimonials' => [],
 'title' => 'What People Say',
 'subtitle' => 'Voices from our community and partners.',
 'badge' => 'Testimonials',
 'background' => 'white',
 'autoplay' => true,
 'interval' => 5000,
])

@php
 $total = count($testimonials);
 $slides = $total > 1 ? $total : 1;
@endphp

@if($testimonials->isNotEmpty())
 <x-sections.section :background="$background">
 <x-sections.container>
 <div
 x-data="{
 current: 0,
 total: {{ $slides }},
 autoplay: {{ $autoplay ? 'true' : 'false' }},
 interval: {{ $interval }},
 timer: null,

init() {
  if (this.autoplay && this.total > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  this.timer = setInterval(() => this.next(), this.interval);
  }
  },

 prev() {
 this.current = this.current === 0 ? this.total - 1 : this.current - 1;
 },

 next() {
 this.current = this.current === this.total - 1 ? 0 : this.current + 1;
 },

 goTo(index) {
 this.current = index;
 },

 resetTimer() {
 if (this.autoplay && this.total > 1) {
 clearInterval(this.timer);
 this.timer = setInterval(() => this.next(), this.interval);
 }
 }
 }"
 x-init="init()"
 @mouseenter="if(autoplay) clearInterval(timer)"
 @mouseleave="if(autoplay) timer = setInterval(() => next(), interval)"
 class="relative"
 >
 <div class="mx-auto max-w-3xl">
 <div class="animate animate-fade-up text-center">
 <x-sections.section-heading
 :title="$title"
 :subtitle="$subtitle"
 :badge="$badge"
 />
 </div>

 <div class="relative mt-10 overflow-hidden">
 <div class="flex transition-all duration-500 ease-in-out"
 :style="'transform: translateX(-' + (current * 100) + '%)'">
 @foreach($testimonials as $testimonial)
 <div class="w-full shrink-0 px-4">
 <div class="mx-auto max-w-2xl text-center">
 <div class="mx-auto flex items-center justify-center">
 @if($testimonial->photo)
 <x-image src="{{ str_starts_with($testimonial->photo, 'http') ? $testimonial->photo : Storage::url($testimonial->photo) }}"
 :alt="$testimonial->name"
 class="h-16 w-16 rounded-full border-2 border-fet/20 object-cover shadow-sm" sizes="64px" />
 @else
 <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-fet/10 to-fet/20 text-xl font-bold text-fet">
 {{ substr($testimonial->name, 0, 1) }}
 </div>
 @endif
 </div>

 <svg class="mx-auto mt-6 h-8 w-8 text-fet/15" fill="currentColor" viewBox="0 0 24 24">
 <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
 </svg>

 <blockquote class="mt-4 text-lg leading-relaxed text-text-secondary italic">
 "{{ $testimonial->quote }}"
 </blockquote>

 <div class="mt-6">
 <p class="text-base font-semibold text-text-primary">{{ $testimonial->name }}</p>
 @if($testimonial->designation || $testimonial->organization)
 <p class="text-sm text-text-muted">
 {{ $testimonial->designation }}
 @if($testimonial->designation && $testimonial->organization)
 ,
 @endif
 {{ $testimonial->organization }}
 </p>
 @endif
 </div>
 </div>
 </div>
 @endforeach
 </div>
 </div>

 @if($total > 1)
 <div class="mt-8 flex items-center justify-center gap-3">
 <button @click="prev(); resetTimer()"
 class="flex h-10 w-10 items-center justify-center rounded-full border border-border-light bg-white text-text-muted transition-all hover:border-fet/30 hover:text-fet hover:shadow-soft"
 aria-label="Previous">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
 </svg>
 </button>

 <div class="flex items-center gap-2">
 @foreach($testimonials as $i => $testimonial)
 <button @click="goTo({{ $i }}); resetTimer()"
 class="flex h-8 items-center justify-center transition-all duration-300"
 :class="current === {{ $i }} ? 'w-10' : 'w-6'"
 :aria-label="'Go to testimonial ' + ({{ $i }} + 1)">
 <span class="block h-2 rounded-full transition-all duration-300"
 :class="current === {{ $i }} ? 'w-8 bg-fet' : 'w-2 bg-border-light hover:bg-fet/40'"></span>
 </button>
 @endforeach
 </div>

 <button @click="next(); resetTimer()"
 class="flex h-10 w-10 items-center justify-center rounded-full border border-border-light bg-white text-text-muted transition-all hover:border-fet/30 hover:text-fet hover:shadow-soft"
 aria-label="Next">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
 </svg>
 </button>
 </div>
 @endif
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endif