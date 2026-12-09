@extends('layouts.public')

@section('title', 'Books & Publications')

@push('seo')
 <x-seo
 title="Books & Publications"
 description="Browse books, reports, and publications by the Foundation of Educational Transparency on educational transparency and quality."
 :breadcrumbs="[['name' => 'Books', 'url' => route('books')]]"
 :schema="['@type' => 'CollectionPage']"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="listing"
 :title="config('fet.books.hero_title') ?? 'Books & Publications'"
 :subtitle="config('fet.books.hero_subtitle') ?? 'Explore our published works, research papers, and educational materials.'"
 :meta="[$books->total() . ' publication' . ($books->total() !== 1 ? 's' : '')]"
 :images="config('fet.books.hero_images')"
 />

 {{-- Books Grid --}}
 <x-sections.section background="surface">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.section-heading
 :title="config('fet.books.section_title') ?? 'Our Publications'"
 :subtitle="config('fet.books.section_subtitle') ?? 'Books, reports, and publications by FET.'"
 badge="Publications"
 />
 </div>
 <x-sections.grid :cols="4" gap="8">
 @forelse($books as $i => $book)
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $i * 80 }}ms">
 <x-cards.book-card
 :title="$book->title"
 :author="$book->author_name"
 :description="$book->short_description"
 :pages="$book->page_count"
 :cover="$book->cover_image ? (str_starts_with($book->cover_image, 'http') ? $book->cover_image : Storage::url($book->cover_image)) : null"
 :category="$book->category?->name"
 :downloadUrl="$book->pdf_file ? Storage::url($book->pdf_file) : null"
 :href="route('books.detail', $book->slug)"
 />
 </div>
 @empty
 <div class="col-span-full text-center py-16">
 <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-fet/10">
 <svg class="h-8 w-8 text-fet/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
 </div>
 <p class="text-base font-medium text-text-primary">No publications yet</p>
 <p class="mt-1 text-sm text-text-secondary">Our collection is being assembled. Check back soon!</p>
 </div>
 @endforelse
 </x-sections.grid>
 @if($books->hasPages())
 <div class="mt-12 animate animate-fade-up">
 <x-ui.pagination :paginator="$books" />
 </div>
 @endif
 </x-sections.container>
 </x-sections.section>

 {{-- CTA --}}
 <x-sections.section background="white">
 <x-sections.container>
 <div class="animate animate-fade-up">
 <x-sections.cta
 title="Publish with Us"
 subtitle="Are you an education researcher or writer? We welcome contributions."
 variant="green"
 >
 <x-ui.button variant="gradient-accent" href="{{ route('contact') }}" size="lg" pill>
 Submit Your Work
 </x-ui.button>
 </x-sections.cta>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
