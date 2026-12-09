<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\PenArticle;

class PenController extends Controller
{
    public function index()
    {
        $articles = PenArticle::published()->latestPublished()
            ->select('id', 'title', 'slug', 'excerpt', 'content', 'featured_image', 'pen_category_id', 'published_at', 'author_id')
            ->with(['author:id,name', 'category:id,name'])
            ->paginate((int) config('fet.pen.per_page', 9));

        return view('pages.pen', compact('articles'));
    }

    public function show(PenArticle $article)
    {
        if ($article->status !== ContentStatus::Published) {
            abort(404);
        }

        $article->load(['author:id,name', 'category:id,name']);

        return view('pages.pen-detail', compact('article'));
    }
}
