<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\FetNews;

class NewsController extends Controller
{
    public function index()
    {
        $news = FetNews::published()->latestPublished()
            ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'news_source', 'source_url', 'published_at', 'featured', 'is_external')
            ->with('author:id,name')
            ->paginate((int) config('fet.news.per_page', 9));

        return view('pages.news', compact('news'));
    }

    public function show(FetNews $newsItem)
    {
        if ($newsItem->status !== ContentStatus::Published) {
            abort(404);
        }

        if ($newsItem->is_external && $newsItem->source_url) {
            $newsItem->increment('view_count');

            return redirect()->away($newsItem->source_url);
        }

        $newsItem->load('author:id,name');
        $newsItem->increment('view_count');

        return view('pages.news-detail', compact('newsItem'));
    }
}
