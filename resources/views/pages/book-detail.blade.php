@extends('layouts.public')

@section('title', $book->meta_title ?? $book->title)

@push('seo')
 <x-seo
 :title="$book->meta_title ?? $book->title"
 :description="$book->meta_description ?? $book->short_description"
 :image="$book->og_image ? Storage::url($book->og_image) : ($book->cover_image ? Storage::url($book->cover_image) : null)"
 :canonical="$book->canonical_url"
 type="website"
 :breadcrumbs="[['name' => 'Books', 'url' => route('books')], ['name' => $book->title, 'url' => route('books.detail', $book)]]"
 :schema="['@type' => 'Book',
 'additional' => [
 'author' => $book->author_name ? ['@type' => 'Person', 'name' => $book->author_name] : null,
 'publisher' => $book->publisher ? ['@type' => 'Organization', 'name' => $book->publisher] : null,
 'isbn' => $book->isbn,
 'numberOfPages' => $book->page_count,
 ]
 ]"
 />
@endpush

@section('content')
 <x-sections.hero
 variant="editorial"
 :title="$book->title"
 :subtitle="$book->short_description"
 eyebrow="Book &amp; Publication"
 :meta="[
 $book->author_name ? 'By ' . $book->author_name : null,
 $book->publisher,
 $book->publication_year,
 $book->page_count ? $book->page_count . ' pages' : null,
 ]"
 :images="$book->cover_image ? (str_starts_with($book->cover_image, 'http') ? $book->cover_image : Storage::url($book->cover_image)) : null"
 >
 @if($book->buy_link)
 <x-ui.button variant="white" :href="$book->buy_link" size="md" pill>Buy This Book</x-ui.button>
 @endif
 @if($book->pdf_file)
 <x-ui.button variant="white-outline" :href="str_starts_with($book->pdf_file, 'http') ? $book->pdf_file : Storage::url($book->pdf_file)" size="md" pill>Download PDF</x-ui.button>
 @endif
 </x-sections.hero>

 <x-sections.section background="white">
 <x-sections.container narrow>
 <div class="animate animate-fade-up">
 <x-ui.breadcrumb :items="['Books' => route('books'), $book->title => '#']" class="mb-8" />
 <div class="grid gap-8 md:grid-cols-3">
 <div class="md:col-span-1">
 @if($book->cover_image)
 <x-image :src="$book->cover_image" :alt="$book->title" class="w-full rounded-2xl shadow-elevated" :lazy="true" sizes="(max-width: 767px) 100vw, 300px" />
 @endif
 </div>
 <div class="md:col-span-2">
 <div class="flex flex-wrap gap-4 text-sm text-text-secondary mb-4">
 @if($book->author_name)
 <span>By {{ $book->author_name }}</span>
 @endif
 @if($book->publisher)
 <span>{{ $book->publisher }}</span>
 @endif
 @if($book->publication_year)
 <span>{{ $book->publication_year }}</span>
 @endif
 @if($book->page_count)
 <span>{{ $book->page_count }} pages</span>
 @endif
 @if($book->isbn)
 <span>ISBN: {{ $book->isbn }}</span>
 @endif
 </div>
 @php
 $buyIcon = '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>';
 $pdfIcon = '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>';
@endphp
 <div class="mb-6 flex flex-wrap gap-3">
 @if($book->buy_link)
 <x-ui.button variant="primary" size="md" :href="$book->buy_link" target="_blank" rel="noopener noreferrer" :icon="$buyIcon">
 Buy This Book
 </x-ui.button>
 @endif
 @if($book->pdf_file)
 <x-ui.button variant="outline" size="md" :href="str_starts_with($book->pdf_file, 'http') ? $book->pdf_file : Storage::url($book->pdf_file)" target="_blank" rel="noopener noreferrer" :icon="$pdfIcon">
 Download PDF
 </x-ui.button>
 @endif
 </div>
 <div class="prose-fet max-w-none">
 {!! $book->description !!}
 </div>
 </div>
 </div>
 </div>
 </x-sections.container>
 </x-sections.section>
@endsection
