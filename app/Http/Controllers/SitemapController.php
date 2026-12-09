<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = Cache::remember('sitemap_xml', 3600, function () {
            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

            $staticPages = [
                ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => route('about.mission'), 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['loc' => route('programs'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('events'), 'priority' => '0.7', 'changefreq' => 'daily'],
                ['loc' => route('blog'), 'priority' => '0.8', 'changefreq' => 'daily'],
                ['loc' => route('pen'), 'priority' => '0.7', 'changefreq' => 'daily'],
                ['loc' => route('books'), 'priority' => '0.6', 'changefreq' => 'weekly'],
                ['loc' => route('news'), 'priority' => '0.7', 'changefreq' => 'daily'],
                ['loc' => route('videos'), 'priority' => '0.6', 'changefreq' => 'weekly'],
                ['loc' => route('gallery'), 'priority' => '0.5', 'changefreq' => 'weekly'],
                ['loc' => route('resources'), 'priority' => '0.6', 'changefreq' => 'weekly'],
                ['loc' => route('contact'), 'priority' => '0.6', 'changefreq' => 'yearly'],
                ['loc' => route('privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
                ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ];

            foreach ($staticPages as $page) {
                $xml .= '<url>';
                $xml .= '<loc>'.e($page['loc']).'</loc>';
                $xml .= '<priority>'.$page['priority'].'</priority>';
                $xml .= '<changefreq>'.$page['changefreq'].'</changefreq>';
                $xml .= '</url>';
            }

            $this->appendChunked($xml, Program::class, 'programs.detail', '0.7', 'monthly');
            $this->appendChunked($xml, Event::class, 'events.detail', '0.6', 'monthly');
            $this->appendChunked($xml, Blog::class, 'blog.post', '0.8', 'monthly');
            $this->appendChunked($xml, PenArticle::class, 'pen.detail', '0.7', 'monthly');
            $this->appendChunked($xml, Book::class, 'books.detail', '0.6', 'monthly');
            $this->appendChunked($xml, FetNews::class, 'news.detail', '0.6', 'monthly');
            $this->appendChunked($xml, GalleryAlbum::class, 'gallery.detail', '0.5', 'monthly');
            $this->appendChunked($xml, Resource::class, 'resources.detail', '0.5', 'monthly');

            $xml .= '</urlset>';

            return $xml;
        });

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function appendChunked(string &$xml, string $modelClass, string $routeName, string $priority, string $changefreq): void
    {
        $modelClass::published()->select('slug', 'updated_at')->chunk(500, function ($items) use (&$xml, $routeName, $priority, $changefreq) {
            foreach ($items as $item) {
                $xml .= '<url><loc>'.e(route($routeName, $item)).'</loc><priority>'.$priority.'</priority><changefreq>'.$changefreq.'</changefreq><lastmod>'.$item->updated_at->toW3cString().'</lastmod></url>';
            }
        });
    }
}
