<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\PenFeedPost;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Component;

class PenFeed extends Component
{
    #[Validate('required|string|max:5000')]
    public string $body = '';

    /** @var array<int, string> */
    public array $commentInputs = [];

    public int $limit = 20;

    public ?string $flashMessage = null;

    public function createPost(): void
    {
        if (! Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        $validated = $this->validateOnly('body');

        PenFeedPost::create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'status' => 'published',
        ]);

        $this->reset('body');
        $this->flashMessage = 'Post published to the PEN Feed.';
    }

    public function toggleLike(int $postId): void
    {
        if (! Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        $post = PenFeedPost::findOrFail($postId);
        $like = $post->likes()->where('user_id', Auth::id())->first();

        if ($like) {
            $like->delete();
        } else {
            $post->likes()->create(['user_id' => Auth::id()]);
        }
    }

    public function addComment(int $postId): void
    {
        if (! Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        $commentBody = trim($this->commentInputs[$postId] ?? '');
        if ($commentBody === '') {
            $this->addError("commentInputs.{$postId}", 'Please enter a comment.');

            return;
        }

        if (mb_strlen($commentBody) > 2000) {
            $this->addError("commentInputs.{$postId}", 'Comment may not be greater than 2000 characters.');

            return;
        }

        $post = PenFeedPost::findOrFail($postId);
        $post->comments()->create([
            'user_id' => Auth::id(),
            'body' => $commentBody,
        ]);

        unset($this->commentInputs[$postId]);
    }

    public function loadMore(): void
    {
        $this->limit += 20;
    }

    public function render()
    {
        $posts = PenFeedPost::where('status', 'published')
            ->select('id', 'user_id', 'body', 'status', 'created_at', 'updated_at')
            ->withCount(['likes', 'comments'])
            ->with([
                'user' => fn ($query) => $query->select('id', 'name'),
                'comments' => fn ($query) => $query->select('id', 'pen_feed_post_id', 'user_id', 'body', 'created_at')->with(['user' => fn ($userQuery) => $userQuery->select('id', 'name')]),
                'likes' => fn ($query) => $query->select('id', 'pen_feed_post_id', 'user_id')->with(['user' => fn ($userQuery) => $userQuery->select('id', 'name')]),
            ])
            ->latest()
            ->take($this->limit)
            ->get();

        $stats = PenFeedPost::where('status', 'published')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN created_at >= ? AND created_at <= ? THEN 1 ELSE 0 END) as this_week', [now()->startOfWeek(), now()->endOfWeek()])
            ->selectRaw('SUM(CASE WHEN DATE(created_at) = ? THEN 1 ELSE 0 END) as today', [today()])
            ->first();

        $totalPosts = (int) ($stats->total ?? 0);
        $postsThisWeek = (int) ($stats->this_week ?? 0);
        $postsToday = (int) ($stats->today ?? 0);

        $topPost = PenFeedPost::where('status', 'published')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->withCount('likes')
            ->with('user:id,name')
            ->orderBy('likes_count', 'desc')
            ->first();

        $topUser = User::select('users.id', 'users.name', DB::raw('count(pen_feed_likes.id) as total_likes'))
            ->join('pen_feed_posts', 'users.id', '=', 'pen_feed_posts.user_id')
            ->join('pen_feed_likes', 'pen_feed_posts.id', '=', 'pen_feed_likes.pen_feed_post_id')
            ->where('pen_feed_posts.status', 'published')
            ->whereBetween('pen_feed_posts.created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->groupBy('users.id', 'users.name')
            ->orderBy('total_likes', 'desc')
            ->first();

        $topUserAllTime = User::select('users.id', 'users.name', DB::raw('count(pen_feed_likes.id) as total_likes'))
            ->join('pen_feed_posts', 'users.id', '=', 'pen_feed_posts.user_id')
            ->join('pen_feed_likes', 'pen_feed_posts.id', '=', 'pen_feed_likes.pen_feed_post_id')
            ->where('pen_feed_posts.status', 'published')
            ->groupBy('users.id', 'users.name')
            ->orderBy('total_likes', 'desc')
            ->first();

        return view('livewire.public.pen-feed', compact(
            'posts',
            'totalPosts',
            'postsThisWeek',
            'postsToday',
            'topPost',
            'topUser',
            'topUserAllTime'
        ));
    }
}
