@extends('layouts.public')

@section('title', $partner->name . ' - Partner')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
 {{-- Back link --}}
 <div class="mb-8">
 <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center gap-2 text-sm text-fet hover:text-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Partners
 </a>
 </div>

 {{-- Partner Card --}}
 <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 ">
 {{-- Header Section --}}
 <div class="bg-gradient-to-r from-fet to-fet-dark px-8 py-12 text-center sm:px-12">
 <div class="mx-auto flex flex-col items-center gap-6 sm:flex-row sm:text-left">
 <div class="flex-shrink-0">
 @if ($partner->logo)
 <img src="{{ str_starts_with($partner->logo, 'http') ? $partner->logo : Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
 class="h-32 w-32 rounded-2xl border-4 border-white/30 bg-white object-contain p-2 shadow-xl sm:h-40 sm:w-40">
 @else
 <div class="flex h-32 w-32 items-center justify-center rounded-2xl border-4 border-white/30 bg-white/10 text-4xl font-bold text-white sm:h-40 sm:w-40">
 {{ strtoupper(substr($partner->name, 0, 1)) }}
 </div>
 @endif
 </div>
 <div class="flex-1">
 <h1 class="text-3xl font-bold text-white sm:text-4xl">{{ $partner->name }}</h1>
 @php
 $typeVariants = [
 'sponsor' => 'bg-blue-500/20 text-blue-200',
 'partner' => 'bg-emerald-500/20 text-emerald-200',
 'collaborator' => 'bg-amber-500/20 text-amber-200',
 'affiliate' => 'bg-gray-500/20 text-gray-200',
 ];
 $typeClass = $typeVariants[$partner->type->value] ?? 'bg-gray-500/20 text-gray-200';
 @endphp
 <span class="mt-3 inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $typeClass }}">
 {{ $partner->type->label() }}
 </span>
 @if ($partner->website_url)
 <div class="mt-4">
 <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer"
 class="inline-flex items-center gap-2 text-sm text-white/70 hover:text-white">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
 </svg>
 {{ $partner->website_url }}
 </a>
 </div>
 @endif
 </div>
 </div>
 </div>

 {{-- Details Section --}}
 <div class="px-8 py-10 sm:px-12">
 @if ($partner->description)
 <h2 class="mb-4 text-xl font-bold text-gray-900 ">About</h2>
 <div class="prose prose-gray max-w-none ">
 <p class="text-base leading-relaxed text-gray-600 ">{{ $partner->description }}</p>
 </div>
 @else
 <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-6 py-10 text-center ">
 <svg class="mx-auto h-10 w-10 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
 </svg>
 <p class="mt-3 text-sm text-gray-500 ">No description provided.</p>
 </div>
 @endif

 {{-- Meta Info --}}
 <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-3">
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Type</h3>
 <p class="mt-2">
 @php
 $badgeVariants = [
 'sponsor' => 'bg-blue-50 text-blue-700 ',
 'partner' => 'bg-emerald-50 text-emerald-700 ',
 'collaborator' => 'bg-amber-50 text-amber-700 ',
 'affiliate' => 'bg-gray-50 text-gray-700 ',
 ];
 $badgeClass = $badgeVariants[$partner->type->value] ?? 'bg-gray-50 text-gray-700';
 @endphp
 <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
 {{ $partner->type->label() }}
 </span>
 </p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Status</h3>
 <p class="mt-2">
 @if ($partner->status->value === 'active')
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
 <p class="mt-2 text-sm font-medium text-gray-900 ">{{ $partner->sort_order }}</p>
 </div>
 @if ($partner->website_url)
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Website</h3>
 <p class="mt-2 text-sm font-medium text-gray-900 ">
 <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" class="text-fet hover:text-fet-dark">
 {{ $partner->website_url }}
 </a>
 </p>
 </div>
 @endif
 </div>
 </div>
 </div>
</div>
@endsection
