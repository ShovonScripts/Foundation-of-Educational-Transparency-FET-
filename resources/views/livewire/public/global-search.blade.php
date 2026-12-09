<div>
    <div class="mb-8">
        <div class="relative">
            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                type="text"
                wire:model.live.debounce.300ms="query"
                placeholder="Search blog, events, programs, books..."
                aria-label="Search"
                class="w-full rounded-2xl border border-border-light bg-white py-4 pl-12 pr-12 text-base text-text-primary placeholder-text-muted transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20"
                autofocus
            />
            <div wire:loading class="absolute right-4 top-1/2 -translate-y-1/2">
                <svg class="h-5 w-5 animate-spin text-fet" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-text-secondary">Type:</span>
                @foreach($types as $t)
                    @php $active = in_array($t, $selectedTypes, true); @endphp
                    <button
                        type="button"
                        wire:click="toggleType('{{ $t }}')"
                        class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-sm font-medium transition-colors cursor-pointer {{ $active ? 'border-fet bg-fet/10 text-fet-dark' : 'border-border-light bg-white text-text-secondary hover:border-fet/30' }}"
                    >
                        {{ $t }}
                    </button>
                @endforeach
            </div>

            <div class="flex w-full items-center gap-2 sm:ml-auto sm:w-auto">
                <label for="search-sort" class="text-sm font-medium text-text-secondary">Sort:</label>
                <select
                    id="search-sort"
                    wire:model.live="sort"
                    class="rounded-lg border border-border-light bg-white px-3 py-1.5 text-base text-text-primary focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/20"
                >
                    <option value="relevance">Most Relevant</option>
                    <option value="newest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="alpha">Alphabetical</option>
                </select>
            </div>
        </div>
    </div>

    @if(trim($query) !== '')
        <div class="mb-6 flex items-center justify-between text-sm text-text-secondary">
            <span>
                Found <strong>{{ $pagination['total'] }}</strong> result{{ $pagination['total'] !== 1 ? 's' : '' }} for "{{ $query }}"
            </span>
        </div>

        @if($results->isEmpty())
            <div class="rounded-2xl border border-border-light bg-gray-50 px-8 py-12 text-center">
                <svg class="mx-auto mb-4 h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-lg font-semibold text-text-primary">No results found</h3>
                <p class="mt-1 text-sm text-text-secondary">Try adjusting your search terms or filters.</p>
            </div>
        @else
            <div class="space-y-4" wire:loading.class="opacity-60 transition-opacity">
                @foreach($results as $item)
                    <a href="{{ $item['url'] }}" class="block rounded-2xl border border-border-light p-5 transition-all hover:border-fet/30 hover:shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="mb-1 flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-full bg-fet/10 px-2.5 py-0.5 text-xs font-medium text-fet-dark">
                                        {{ $item['type'] }}
                                    </span>
                                    @if($item['date'])
                                        <span class="text-xs text-text-muted">{{ $item['date'] }}</span>
                                    @endif
                                </div>
                                <h3 class="text-base font-semibold leading-snug text-text-primary">{!! $item['title'] !!}</h3>
                                <p class="mt-1 line-clamp-2 text-sm text-text-secondary">{!! $item['excerpt'] !!}</p>
                            </div>
                            <svg class="mt-1 h-4 w-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($pagination['last'] > 1)
                <nav class="mt-8 flex items-center justify-center gap-2">
                    @for($p = 1; $p <= $pagination['last']; $p++)
                        <button
                            type="button"
                            wire:click="goToPage({{ $p }})"
                            class="inline-flex h-10 min-w-10 items-center justify-center rounded-xl px-3.5 text-sm font-medium transition-colors {{ $p === $pagination['current'] ? 'bg-fet text-white shadow-sm' : 'border border-border-light bg-white text-text-secondary hover:border-fet/30 hover:text-fet' }}"
                        >
                            {{ $p }}
                        </button>
                    @endfor
                </nav>
            @endif
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-border-light bg-surface-secondary/50 px-8 py-12 text-center">
            <p class="text-base font-medium text-text-primary">Start typing to search across FET</p>
            <p class="mt-1 text-sm text-text-secondary">Instantly filter news, blog articles, programs, events, and more.</p>
        </div>
    @endif
</div>
