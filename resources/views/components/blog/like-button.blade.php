@props([
 'blog',
 'isLiked' => false,
])

<form method="POST" action="{{ route('blog.like', $blog) }}" class="inline">
 @csrf
 <button type="submit"
 class="inline-flex items-center gap-1.5 text-sm font-medium transition-colors
 {{ $isLiked ? 'text-fet' : 'text-text-muted hover:text-fet' }}">
 <svg class="h-5 w-5" fill="{{ $isLiked ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
 d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
 </svg>
 <span>{{ $blog->likes_count }}</span>
 </button>
</form>
