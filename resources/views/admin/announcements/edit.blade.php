@extends('admin.layouts.app')

@section('title', 'Edit Announcement')
@section('breadcrumb', 'Announcements / Edit Announcement')

@section('content')
<div class="mx-auto max-w-3xl">
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 ">Edit Announcement</h1>
            <p class="mt-1 text-sm text-gray-500 ">Update this announcement.</p>
        </div>
        <a href="{{ route('admin.announcements.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Announcements
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
            <div class="mb-2 font-medium">Please fix the following errors:</div>
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- Content --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Announcement Details</h2>
                <div class="space-y-4">
                    <div>
                        <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 ">Content</label>
                        <textarea id="content" name="content" rows="2"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
                            placeholder="e.g. Registration is now open for our upcoming conference!" required>{{ old('content', $announcement->content) }}</textarea>
                    </div>

                    <div>
                        <label for="link" class="mb-1.5 block text-sm font-medium text-gray-700 ">Link (optional)</label>
                        <input type="url" id="link" name="link" value="{{ old('link', $announcement->link) }}"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
                            placeholder="https://example.com/event">
                    </div>
                </div>
            </div>

            {{-- Publishing --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Publishing</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="sort_order" class="mb-1.5 block text-sm font-medium text-gray-700 ">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $announcement->sort_order) }}"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 "
                            min="0">
                    </div>
                    <div class="flex items-end pb-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->is_active))
                                class="rounded border-gray-300 text-fet focus:ring-fet/30">
                            <span class="text-sm font-medium text-gray-700 ">Active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sticky Save Bar --}}
        <div class="sticky bottom-0 mt-6 rounded-xl border border-gray-200 bg-white/90 px-6 py-4 shadow-lg backdrop-blur ">
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.announcements.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 :text-white">Cancel</a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-fet px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Update Announcement
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
