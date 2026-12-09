@props([
 'blog',
 'comments',
])

<div class="space-y-4">
 @auth
 <form method="POST" action="{{ route('blog.comment', $blog) }}" class="flex gap-3">
 @csrf
 <input type="text" name="body" placeholder="Write a comment..." aria-label="Write a comment"
 class="flex-1 rounded-xl border border-border-light/50 bg-surface px-4 py-2.5 text-base text-text-primary placeholder-text-muted outline-none transition-colors focus:border-fet focus:ring-2 focus:ring-fet/10"
 required>
 <x-ui.button type="submit" variant="primary" size="sm">Send</x-ui.button>
 </form>
 @else
 <p class="text-sm text-text-muted">
 <a href="{{ route('login') }}" class="font-medium text-fet hover:underline">Sign in</a> to leave a comment.
 </p>
 @endauth

 @if($comments->isNotEmpty())
 <div class="space-y-3">
 @foreach($comments as $comment)
 <div class="flex items-start gap-3">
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
 @else
 <p class="py-2 text-sm text-text-muted">No comments yet.</p>
 @endif
</div>
