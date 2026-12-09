@extends('admin.layouts.app')

@section('title', 'Preview Program')
@section('breadcrumb', 'Programs / Preview')

@section('content')
<div class="mx-auto max-w-4xl">
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h2 class="text-2xl font-bold tracking-tight text-gray-900 ">Preview</h2>
 <p class="mt-1 text-sm text-gray-500 ">Review how this program will look on the site.</p>
 </div>
 <div class="flex items-center gap-3">
 <a href="{{ route('admin.programs.edit', $program) }}"
 class="btn-ghost btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 Edit
 </a>
 <a href="{{ route('admin.programs.index') }}"
 class="btn-ghost btn-md inline-flex items-center gap-2">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Programs
 </a>
 </div>
 </div>

 <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 @if ($program->thumbnail)
 <div class="aspect-video w-full overflow-hidden bg-gray-100 ">
  <img src="{{ str_starts_with($program->thumbnail, 'http') ? $program->thumbnail : Storage::disk('public')->url($program->thumbnail) }}" alt="{{ $program->title }}"
  class="h-full w-full object-cover">
 </div>
 @endif

 <div class="p-8 lg:p-12">
 <div class="mb-6 flex items-center gap-3">
 @if ($program->icon)
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fet/10 text-lg text-fet">
 <i class="fas fa-{{ $program->icon }}"></i>
 </div>
 @endif
 <div>
 <h1 class="text-3xl font-bold tracking-tight text-gray-900 ">{{ $program->title }}</h1>
 @if ($program->short_description)
 <p class="mt-2 text-lg text-gray-600 ">{{ $program->short_description }}</p>
 @endif
 </div>
 </div>

 <div class="mb-8 flex flex-wrap items-center gap-4 text-sm text-gray-500 ">
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 {{ $program->created_at->format('M d, Y') }}
 </span>
 <span class="inline-flex items-center gap-1.5">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 {{ $program->updated_at->diffForHumans() }}
 </span>
 @if ($program->featured)
 <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 ">
 <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
 <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
 </svg>
 Featured
 </span>
 @endif
 <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 ">
 {{ $program->status->label() }}
 </span>
 </div>

 @if ($program->description)
 <div class="prose prose-gray max-w-none 
 prose-headings:font-bold prose-a:text-fet prose-a:no-underline hover:prose-a:underline
 prose-code:rounded prose-code:bg-gray-100 prose-code:px-1.5 prose-code:py-0.5 prose-code:text-sm :bg-gray-800
 prose-img:rounded-xl">
 {!! $program->description !!}
 </div>
 @endif
 </div>
 </article>
</div>
@endsection
