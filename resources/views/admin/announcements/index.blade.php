@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('breadcrumb', 'Announcements')

@section('content')
<div x-data="announcementList()" x-init="init()">
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 ">Announcements</h1>
            <p class="mt-1 text-sm text-gray-500 ">Manage the scrolling announcement bar on the public site.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.announcements.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-fet px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Announcement
            </a>
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700 ">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="ml-auto">&times;</button>
        </div>
    @endif

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.announcements.index') }}" x-ref="filterForm"
        class="mb-6 space-y-4 rounded-xl border border-gray-200 bg-white p-4 ">
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[200px] flex-1">
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search announcements..."
                    @input.debounce.300ms="$refs.filterForm.submit()"
                    class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
            </div>
            <div class="flex items-center gap-4 ml-auto">
                <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 ">
                    <input type="checkbox" name="trashed" value="1" @checked(request()->boolean('trashed')) @change="$refs.filterForm.submit()"
                        class="rounded border-gray-300 text-fet focus:ring-fet/30">
                    Trashed
                </label>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white ">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="bg-gray-50 ">
                    <tr>
                        <th scope="col" class="w-10 px-4 py-3"></th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Content</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Link</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 ">Order</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 ">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 ">
                    @forelse ($announcements as $item)
                        <tr class="transition hover:bg-gray-50 :bg-gray-700/50">
                            <td class="px-4 py-3">
                                <span class="inline-flex h-2 w-2 rounded-full {{ $item->is_active ? 'bg-emerald-400' : 'bg-gray-300' }}"></span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900 ">{{ $item->content }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 ">
                                {{ $item->link ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($item->is_active)
                                    <x-admin-badge variant="success">Active</x-admin-badge>
                                @else
                                    <x-admin-badge variant="warning">Inactive</x-admin-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-gray-500 ">
                                {{ $item->sort_order }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.announcements.edit', $item) }}"
                                        class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
                                        title="Edit">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    @if ($item->trashed())
                                        <form method="POST" action="{{ route('admin.announcements.restore', $item->id) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="rounded-lg p-1.5 text-green-600 transition hover:bg-green-50 hover:text-green-600 :bg-green-900/20"
                                                title="Restore">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}"
                                            x-data @submit.prevent="if(confirm('Move this announcement to trash?')) $el.submit()" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="rounded-lg p-1.5 text-red-600 transition hover:bg-red-50 hover:text-red-600 :bg-red-900/20"
                                                title="Delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-900 ">No announcements found</h3>
                                <p class="mt-2 text-sm text-gray-500 ">
                                    @if(request()->anyFilled(['search']))
                                        Try adjusting your search.
                                    @else
                                        Add your first announcement to show in the ticker bar.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $announcements->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('alpine:init', () => {
    Alpine.data('announcementList', () => ({
        selected: [],
        init() {},
        toggleAll(checked) {
            this.selected = checked
                ? @json($announcements->pluck('id')->map(fn($id) => (int) $id))
                : [];
        },
    }));
});
</script>
@endpush
