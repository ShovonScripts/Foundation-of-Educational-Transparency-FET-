@extends('layouts.public')

@section('title', $faq->question . ' - FAQ')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.faqs.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to FAQs
 </a>
 </div>

 {{-- FAQ Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 ">
 <div class="px-8 py-10 sm:px-12">
 <div class="flex items-start gap-4">
 <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fet/10 text-fet">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 </div>
 <div class="flex-1 min-w-0">
 <h1 class="text-xl font-bold text-gray-900 sm:text-2xl">{{ $faq->question }}</h1>
 @if ($faq->category)
 <span class="mt-2 inline-flex items-center rounded-full bg-fet/10 px-3 py-1 text-xs font-medium text-fet">
 {{ $faq->category }}
 </span>
 @endif
 </div>
 </div>

 <div class="mt-8 border-t border-gray-100 pt-8 ">
 <div class="prose prose-gray max-w-none ">
 <p class="text-base leading-relaxed text-gray-600 ">{{ $faq->answer }}</p>
 </div>
 </div>

 {{-- Meta Info --}}
 <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2">
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Status</h3>
 <p class="mt-2">
 @if ($faq->status->value === 'active')
 <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700 ">
 <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
 Active
 </span>
 @else
 <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600 ">
 <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
 Inactive
 </span>
 @endif
 </p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Sort Order</h3>
 <p class="mt-2 text-sm font-medium text-gray-900 ">{{ $faq->sort_order }}</p>
 </div>
 </div>
 </div>
 </div>
</div>
@endsection
