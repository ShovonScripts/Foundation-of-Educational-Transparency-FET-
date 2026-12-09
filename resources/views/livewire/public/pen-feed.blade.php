<div class="flex flex-col gap-8 lg:flex-row">
    {{-- Left Sidebar: Stats (below feed on mobile, left on desktop) --}}
    <div class="order-2 w-full shrink-0 space-y-4 lg:order-1 lg:w-64">
        <div class="rounded-2xl border border-border-light/50 bg-white p-5 shadow-soft">
            <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-text-muted">Statistics</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-text-secondary">Total Posts</span>
                    <span class="text-lg font-bold text-fet">{{ $totalPosts }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-text-secondary">This Week</span>
                    <span class="text-lg font-bold text-fet">{{ $postsThisWeek }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-text-secondary">Today</span>
                    <span class="text-lg font-bold text-fet">{{ $postsToday }}</span>
                </div>
            </div>
        </div>

        {{-- Top Post This Week --}}
        <div class="rounded-2xl border border-border-light/50 bg-white p-5 shadow-soft">
            <h3 class="mb-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Top Post This Week</h3>
            @if($topPost)
                <p class="text-xs text-text-muted">{{ $topPost->user->name }}</p>
                <p class="mt-1 line-clamp-2 text-sm text-text-primary">{{ $topPost->body }}</p>
                <p class="mt-2 text-sm font-semibold text-fet">{{ $topPost->likes_count }} likes</p>
            @else
                <p class="text-sm text-text-muted">No posts this week</p>
            @endif
        </div>

        {{-- Top User This Week --}}
        <div class="rounded-2xl border border-border-light/50 bg-white p-5 shadow-soft">
            <h3 class="mb-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Top User This Week</h3>
            @if($topUser)
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-fet/10 text-sm font-bold text-fet">
                        {{ strtoupper(substr($topUser->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-text-primary">{{ $topUser->name }}</p>
                        <p class="text-xs text-text-muted">{{ $topUser->total_likes }} likes received</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-text-muted">No activity this week</p>
            @endif
        </div>

        {{-- Top User All Time --}}
        <div class="rounded-2xl border border-border-light/50 bg-white p-5 shadow-soft">
            <h3 class="mb-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Top User All Time</h3>
            @if($topUserAllTime)
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-sm font-bold text-amber-600">
                        {{ strtoupper(substr($topUserAllTime->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-text-primary">{{ $topUserAllTime->name }}</p>
                        <p class="text-xs text-text-muted">{{ $topUserAllTime->total_likes }} likes received</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-text-muted">No activity yet</p>
            @endif
        </div>
    </div>

    {{-- Middle: Feed (first on mobile) --}}
    <div class="order-1 min-w-0 max-w-2xl flex-1 lg:order-2">
        @if($flashMessage)
            <div role="status" class="mb-5 rounded-xl border border-fet/20 bg-fet/5 px-4 py-3 text-sm text-fet-dark">
                {{ $flashMessage }}
            </div>
        @endif

        {{-- Composer --}}
        @auth
            <div class="mb-5 rounded-2xl border border-border-light/50 bg-white p-5 shadow-soft">
                <form wire:submit="createPost">
                    <textarea
                        wire:model="body"
                        rows="3"
                        placeholder="Share your thoughts about positive education..."
                        aria-label="Share your thoughts about positive education"
                        class="w-full resize-none rounded-xl border border-border-light/50 bg-surface px-4 py-3 text-base text-text-primary placeholder-text-muted outline-none transition-colors focus:border-fet focus:ring-2 focus:ring-fet/10"
                        required
                    ></textarea>
                    @error('body')
                        <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-xs text-text-muted">Share your opinion — text only ({{ strlen($body) }}/5000)</p>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center rounded-xl bg-fet px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-fet-dark disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="createPost">Post</span>
                            <span wire:loading wire:target="createPost">Posting...</span>
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="mb-5 rounded-2xl border border-border-light/50 bg-white p-5 text-center shadow-soft">
                <p class="text-sm text-text-secondary">Please <a href="{{ route('login') }}" class="font-medium text-fet underline hover:text-fet-dark">log in</a> to share your thoughts.</p>
            </div>
        @endauth

        {{-- Posts Feed --}}
        <div class="space-y-5">
            @forelse($posts as $post)
                <div wire:key="pen-post-{{ $post->id }}" x-data="{ showComments: false }" class="rounded-2xl border border-border-light/50 bg-white p-5 shadow-soft">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-fet/10 text-sm font-bold text-fet">
                            {{ strtoupper(substr($post->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-text-primary">{{ $post->user->name }}</p>
                            <p class="text-xs text-text-muted">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <p class="mt-3 whitespace-pre-wrap text-sm leading-relaxed text-text-primary">{{ $post->body }}</p>
                    <div class="mt-3 flex items-center gap-4 border-t border-border-light/50 pt-3">
                        <button
                            type="button"
                            wire:click="toggleLike({{ $post->id }})"
                            wire:loading.attr="disabled"
                            class="inline-flex min-h-11 min-w-11 items-center gap-1.5 text-sm font-medium transition-colors {{ Auth::user() && $post->isLikedBy(Auth::user()) ? 'text-fet' : 'text-text-muted hover:text-fet' }}"
                        >
                            <svg class="h-4 w-4" fill="{{ Auth::user() && $post->isLikedBy(Auth::user()) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span>{{ $post->likes_count }}</span>
                        </button>
                        <button
                            type="button"
                            @click="showComments = !showComments"
                            class="inline-flex min-h-11 min-w-11 items-center gap-1.5 text-sm font-medium text-text-muted transition-colors hover:text-fet"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>{{ $post->comments_count }}</span>
                        </button>
                    </div>

                    {{-- Comments Section --}}
                    <div x-show="showComments" x-collapse.duration.200ms style="display: none;" class="mt-3 space-y-3 border-t border-border-light/50 pt-3">
                        @auth
                            <form wire:submit="addComment({{ $post->id }})" class="flex gap-2">
                                <input
                                    type="text"
                                    wire:model="commentInputs.{{ $post->id }}"
                                    placeholder="Write a comment..."
                                    aria-label="Write a comment"
                                    class="flex-1 rounded-xl border border-border-light/50 bg-surface px-4 py-2 text-base text-text-primary placeholder-text-muted outline-none transition-colors focus:border-fet focus:ring-2 focus:ring-fet/10"
                                    required
                                >
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center rounded-xl bg-fet px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-fet-dark disabled:opacity-60"
                                >
                                    Send
                                </button>
                            </form>
                            @error("commentInputs.{$post->id}")
                                <p role="alert" class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        @endauth
                        @foreach($post->comments as $comment)
                            <div wire:key="pen-comment-{{ $comment->id }}" class="flex items-start gap-3">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-fet/10 text-xs font-bold text-fet">
                                    {{ strtoupper(substr($comment->user->name, 0, 2)) }}
                                </div>
                                <div class="flex-1">
                                    <div class="rounded-xl bg-surface px-4 py-2.5">
                                        <p class="text-xs font-semibold text-text-primary">{{ $comment->user->name }}</p>
                                        <p class="mt-0.5 text-sm text-text-secondary">{{ $comment->body }}</p>
                                    </div>
                                    <p class="mt-0.5 px-1 text-[11px] text-text-muted">{{ $comment->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-border-light/50 bg-surface p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <p class="mt-4 text-base font-medium text-text-primary">No posts yet</p>
                    <p class="mt-1 text-sm text-text-muted">Be the first to share your thoughts about positive education.</p>
                </div>
            @endforelse
        </div>

        @if($totalPosts > $limit)
            <div class="mt-8 text-center">
                <button
                    type="button"
                    wire:click="loadMore"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded-full border border-border-light bg-white px-6 py-2.5 text-sm font-semibold text-text-primary shadow-soft transition-colors hover:border-fet/40 hover:text-fet"
                >
                    <span wire:loading.remove wire:target="loadMore">Load More Posts</span>
                    <span wire:loading wire:target="loadMore">Loading...</span>
                </button>
            </div>
        @endif
    </div>
</div>
