<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\PenFeedPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenFeedController extends Controller
{
    public function index()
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
            ->paginate(20);

        $stats = PenFeedPost::where('status', 'published')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN created_at >= ? AND created_at <= ? THEN 1 ELSE 0 END) as this_week', [now()->startOfWeek(), now()->endOfWeek()])
            ->selectRaw('SUM(CASE WHEN DATE(created_at) = ? THEN 1 ELSE 0 END) as today', [today()])
            ->first();

        $totalPosts = $stats->total;
        $postsThisWeek = $stats->this_week;
        $postsToday = $stats->today;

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

        return view('pages.pen-feed', compact(
            'posts', 'totalPosts', 'postsThisWeek', 'postsToday', 'topPost', 'topUser', 'topUserAllTime'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:5000',
        ]);

        $post = PenFeedPost::create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return redirect()->route('pen.feed')->with('success', 'Post created successfully.');
    }

    public function toggleLike(PenFeedPost $post)
    {
        $user = Auth::user();
        $like = $post->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
        } else {
            $post->likes()->create(['user_id' => $user->id]);
        }

        return redirect()->back();
    }

    public function storeComment(Request $request, PenFeedPost $post)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $post->comments()->create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return redirect()->back();
    }
}
