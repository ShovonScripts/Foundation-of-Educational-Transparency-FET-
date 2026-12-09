@props([
    'title' => '',
    'subtitle' => '',
    'breadcrumbs' => [],
])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        @if (! empty($breadcrumbs))
            <nav class="mb-1 flex items-center gap-1.5 text-xs font-medium text-gray-500">
                <a href="{{ route('admin.dashboard') }}" class="transition hover:text-fet">Dashboard</a>
                @foreach ($breadcrumbs as $crumb)
                    <svg class="h-3.5 w-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    @if (isset($crumb['route']) && $loop->last)
                        <a href="{{ route($crumb['route']) }}" class="text-gray-900 transition hover:text-fet">{{ $crumb['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'text-gray-900' : '' }}">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-gray-500">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="flex items-center gap-3">
        {{ $slot }}
    </div>
</div>
