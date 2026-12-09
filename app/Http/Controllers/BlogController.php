<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::published()->latestPublished()
            ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'blog_category_id', 'published_at', 'author_id')
            ->with(['author:id,name', 'category:id,name'])
            ->paginate((int) config('fet.blog.per_page', 9));

        return view('pages.blog', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        if ($blog->status !== ContentStatus::Published) {
            abort(404);
        }

        $blog->loadCount(['likes', 'comments']);
        $blog->load(['author:id,name', 'category:id,name', 'tags:id,name']);

        $comments = $blog->comments()
            ->with('user:id,name')
            ->latest()
            ->get();

        $isLiked = Auth::check() && $blog->isLikedBy(Auth::user());

        return view('pages.blog-post', compact('blog', 'comments', 'isLiked'));
    }

    public function toggleLike(Blog $blog): RedirectResponse
    {
        $user = Auth::user();

        if ($blog->isLikedBy($user)) {
            $blog->likes()->where('user_id', $user->id)->delete();
        } else {
            $blog->likes()->create(['user_id' => $user->id]);
        }

        return redirect()->back();
    }

    public function storeComment(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $blog->comments()->create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return redirect()->back();
    }
}
