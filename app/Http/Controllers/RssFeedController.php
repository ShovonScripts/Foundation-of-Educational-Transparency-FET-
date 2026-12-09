<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\PenArticle;
use Illuminate\Support\Facades\Cache;

class RssFeedController extends Controller
{
    public function index()
    {
        $feed = Cache::remember('rss_feed', 1800, function () {
            $blogs = Blog::published()->latestPublished()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at', 'author_id')
                ->with('author:id,name')
                ->take(20)
                ->get();

            $penArticles = PenArticle::published()->latestPublished()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at', 'author_id')
                ->with('author:id,name')
                ->take(20)
                ->get();

            $items = collect();
            $items = $items->merge($blogs->map(fn ($b) => [
                'title' => $b->title,
                'link' => route('blog.post', $b),
                'description' => $b->excerpt ?: $b->title,
                'pubDate' => $b->published_at?->toRssString() ?: $b->created_at->toRssString(),
                'author' => $b->author?->name ?? 'FET',
                'category' => 'Blog',
            ]));
            $items = $items->merge($penArticles->map(fn ($p) => [
                'title' => $p->title,
                'link' => route('pen.detail', $p),
                'description' => $p->excerpt ?: $p->title,
                'pubDate' => $p->published_at?->toRssString() ?: $p->created_at->toRssString(),
                'author' => $p->author?->name ?? 'FET',
                'category' => 'PEN Article',
            ]));

            $items = $items->sortByDesc('pubDate')->take(20);

            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">';
            $xml .= '<channel>';
            $xml .= '<title>'.e(config('fet.name')).'</title>';
            $xml .= '<link>'.e(config('app.url')).'</link>';
            $xml .= '<description>'.e(config('fet.description')).'</description>';
            $xml .= '<language>en</language>';
            $xml .= '<atom:link href="'.e(route('rss')).'" rel="self" type="application/rss+xml"/>';
            $xml .= '<lastBuildDate>'.now()->toRssString().'</lastBuildDate>';

            foreach ($items as $item) {
                $xml .= '<item>';
                $xml .= '<title>'.e($item['title']).'</title>';
                $xml .= '<link>'.e($item['link']).'</link>';
                $xml .= '<description>'.e($item['description']).'</description>';
                $xml .= '<pubDate>'.$item['pubDate'].'</pubDate>';
                $xml .= '<author>'.e($item['author']).'</author>';
                $xml .= '<category>'.e($item['category']).'</category>';
                $xml .= '<guid>'.e($item['link']).'</guid>';
                $xml .= '</item>';
            }

            $xml .= '</channel>';
            $xml .= '</rss>';

            return $xml;
        });

        return response($feed, 200, ['Content-Type' => 'application/rss+xml; charset=utf-8']);
    }
}
