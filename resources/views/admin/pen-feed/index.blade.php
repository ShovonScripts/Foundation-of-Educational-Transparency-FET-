@php
 $title = 'PEN Feed Management';
 $breadcrumbs = [['label' => 'PEN Feed', 'route' => 'admin.pen-feed.index']];
@endphp

@extends('admin.layouts.app')

@section('title', $title)
@section('breadcrumb', 'PEN Feed')

@section('content')
 <x-admin.page-header :title="$title" :breadcrumbs="$breadcrumbs" />

 <div class="card">
 <div class="card-body">
 <form method="GET" class="mb-6 flex flex-wrap items-center gap-3">
 <div class="flex-1 min-w-[200px]">
 <input type="text" name="search" placeholder="Search posts..." value="{{ request('search') }}"
 class="w-full rounded-xl border border-border-light/50 bg-white px-4 py-2.5 text-base outline-none focus:border-fet focus:ring-2 focus:ring-fet/10">
 </div>
 <select name="status" class="rounded-xl border border-border-light/50 bg-white px-4 py-2.5 text-base outline-none focus:border-fet focus:ring-2 focus:ring-fet/10">
 <option value="">All Status</option>
 <option value="published" @selected(request('status') === 'published')>Published</option>
 <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
 </select>
 <select name="trashed" class="rounded-xl border border-border-light/50 bg-white px-4 py-2.5 text-base outline-none focus:border-fet focus:ring-2 focus:ring-fet/10">
 <option value="">Active</option>
 <option value="1" @selected(request('trashed') === '1')>Deleted</option>
 </select>
 <x-ui.button variant="primary" size="sm" type="submit">Filter</x-ui.button>
 </form>

 <div class="overflow-x-auto">
 <table class="w-full text-sm">
 <thead>
 <tr class="border-b border-border-light/50 text-left">
 <th class="px-4 py-3 font-medium text-text-muted">Author</th>
 <th class="px-4 py-3 font-medium text-text-muted">Post</th>
 <th class="px-4 py-3 font-medium text-text-muted">Likes</th>
 <th class="px-4 py-3 font-medium text-text-muted">Comments</th>
 <th class="px-4 py-3 font-medium text-text-muted">Status</th>
 <th class="px-4 py-3 font-medium text-text-muted">Date</th>
 <th class="px-4 py-3 font-medium text-text-muted">Actions</th>
 </tr>
 </thead>
 <tbody>
 @forelse($posts as $post)
 <tr class="border-b border-border-light/50">
 <td class="px-4 py-3">
 <div class="flex items-center gap-2">
 <div class="flex h-8 w-8 items-center justify-center rounded-full bg-fet/10 text-xs font-bold text-fet">
 {{ strtoupper(substr($post->user->name, 0, 2)) }}
 </div>
 <span class="text-sm font-medium text-text-primary">{{ $post->user->name }}</span>
 </div>
 </td>
 <td class="px-4 py-3">
 <p class="max-w-xs truncate text-sm text-text-primary">{{ $post->body }}</p>
 </td>
 <td class="px-4 py-3 text-sm text-text-secondary">{{ $post->likes_count }}</td>
 <td class="px-4 py-3 text-sm text-text-secondary">{{ $post->comments_count }}</td>
 <td class="px-4 py-3">
 <x-admin-badge :variant="$post->status === 'published' ? 'success' : 'warning'">
  {{ $post->status }}
 </x-admin-badge>
 </td>
 <td class="px-4 py-3 text-sm text-text-secondary">{{ $post->created_at->format('M d, Y') }}</td>
 <td class="px-4 py-3">
 <div class="flex items-center gap-2">
 <form method="POST" action="{{ route('admin.pen-feed.destroy', $post) }}" x-data @submit.prevent="if(confirm('Delete this post?')) $el.submit()">
 @csrf
 @method('DELETE')
 <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">Delete</button>
 </form>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="7" class="px-4 py-12 text-center text-sm text-text-muted">No posts found.</td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 @if($posts->hasPages())
 <div class="mt-6">
 <x-ui.pagination :paginator="$posts" />
 </div>
 @endif
 </div>
 </div>
@endsection
