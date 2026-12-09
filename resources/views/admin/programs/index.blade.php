@extends('admin.layouts.app')

@section('title', 'Programs')
@section('breadcrumb', 'Programs')

@php
 use App\Enums\ContentStatus;
@endphp

@section('content')
<div class="mx-auto max-w-7xl">
 <div class="mb-8 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight text-gray-900 ">Programs</h1>
 <p class="mt-1 text-sm text-gray-500 ">Manage your programs and initiatives.</p>
 </div>
 <a href="{{ route('admin.programs.create') }}"
 class="btn inline-flex items-center gap-2.5 rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 Create Program
 </a>
 </div>

 <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm ">
 <div class="overflow-x-auto">
 <table class="min-w-full divide-y divide-gray-200 ">
 <thead>
 <tr class="bg-gray-50/80 ">
 <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Program</th>
 <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Status</th>
 <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 ">Last Updated</th>
 <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 ">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100 ">
 @forelse ($programs as $program)
 <tr class="group transition-colors hover:bg-gray-50/50 :bg-gray-800/30">
 <td class="px-6 py-4">
 <div class="flex items-center gap-3">
 @if ($program->icon)
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fet/10 text-fet">
 <i class="fas fa-{{ $program->icon }}"></i>
 </div>
 @else
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-400 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
 </svg>
 </div>
 @endif
 <div>
 <a href="{{ route('admin.programs.preview', $program) }}" class="font-medium text-gray-900 transition-colors hover:text-fet :text-fet">
 {{ $program->title }}
 </a>
 @if ($program->short_description)
 <p class="mt-0.5 text-xs text-gray-500 line-clamp-1">{{ $program->short_description }}</p>
 @endif
 </div>
 </div>
 </td>
 <td class="px-6 py-4">
 <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium
 @switch($program->status)
 @case(ContentStatus::Published) bg-green-50 text-green-700 @break
 @case(ContentStatus::Draft) bg-gray-100 text-gray-600 @break
 @case(ContentStatus::Archived) bg-red-50 text-red-600 @break
 @default bg-gray-100 text-gray-600 @endswitch">
 <span class="h-1.5 w-1.5 rounded-full
 @switch($program->status)
 @case(ContentStatus::Published) bg-green-500 @break
 @case(ContentStatus::Draft) bg-gray-400 @break
 @case(ContentStatus::Archived) bg-red-500 @break
 @default bg-gray-400 @endswitch">
 </span>
 {{ $program->status->label() }}
 </span>
 @if ($program->featured)
 <span class="ml-1.5 inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ">
 Featured
 </span>
 @endif
 </td>
 <td class="px-6 py-4 text-sm text-gray-500 ">
 {{ $program->updated_at->diffForHumans() }}
 </td>
 <td class="px-6 py-4 text-right">
 <div class="flex items-center justify-end gap-1">
 <a href="{{ route('admin.programs.preview', $program) }}"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 :bg-gray-800 :text-gray-300"
 title="Preview">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
 </svg>
 </a>
 <a href="{{ route('admin.programs.edit', $program) }}"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 :bg-gray-800 :text-gray-300"
 title="Edit">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
 </svg>
 </a>
 <form method="POST" action="{{ route('admin.programs.destroy', $program) }}"
 x-data @submit.prevent="if(confirm('Delete this program? This cannot be undone.')) $el.submit()"
 class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600 :bg-red-900/20 :text-red-600"
 title="Delete">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 </button>
 </form>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="4" class="px-6 py-16 text-center">
 <div class="mx-auto flex max-w-sm flex-col items-center">
 <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 ">
 <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
 </svg>
 </div>
 <h3 class="text-sm font-semibold text-gray-900 ">No programs yet</h3>
 <p class="mt-1 text-sm text-gray-500 ">Get started by creating your first program.</p>
 <a href="{{ route('admin.programs.create') }}"
 class="btn mt-4 inline-flex items-center gap-2 rounded-xl bg-fet px-4 py-2 text-sm font-semibold text-white hover:bg-fet-dark">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
 </svg>
 Create Program
 </a>
 </div>
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 @if ($programs->hasPages())
 <div class="border-t border-gray-100 px-6 py-4 ">
 {{ $programs->links() }}
 </div>
 @endif
 </div>
</div>
@endsection
