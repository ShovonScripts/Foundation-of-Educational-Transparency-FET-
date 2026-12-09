<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SearchController extends Controller
{
    protected array $searchables = [];

    public function __construct()
    {
        $this->searchables = [
            'Blog' => [
                'model' => Blog::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'excerpt', 'content'],
                'route' => 'blog.post',
                'param' => 'blog',
                'dateField' => 'published_at',
            ],
            'PEN' => [
                'model' => PenArticle::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'excerpt', 'content'],
                'route' => 'pen.detail',
                'param' => 'article',
                'dateField' => 'published_at',
            ],
            'Programs' => [
                'model' => Program::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'short_description', 'description'],
                'route' => 'programs.detail',
                'param' => 'program',
                'dateField' => 'published_at',
            ],
            'Events' => [
                'model' => Event::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'short_description', 'description'],
                'route' => 'events.detail',
                'param' => 'event',
                'dateField' => 'start_date',
            ],
            'Books' => [
                'model' => Book::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'short_description', 'description', 'author_name'],
                'route' => 'books.detail',
                'param' => 'book',
                'dateField' => 'published_at',
            ],
            'Resources' => [
                'model' => Resource::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'short_description', 'description'],
                'route' => 'resources.detail',
                'param' => 'resource',
                'dateField' => 'published_at',
            ],
            'Gallery' => [
                'model' => GalleryAlbum::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'description'],
                'route' => 'gallery.detail',
                'param' => 'album',
                'dateField' => 'published_at',
            ],
            'News' => [
                'model' => FetNews::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'excerpt', 'content'],
                'route' => 'news.detail',
                'param' => 'newsItem',
                'dateField' => 'published_at',
            ],
            'Pages' => [
                'model' => Page::class,
                'query' => fn ($q) => $q->where('status', 'published'),
                'fields' => ['title', 'short_description', 'content'],
                'route' => null,
                'param' => null,
                'dateField' => 'published_at',
            ],
        ];
    }

    public function index(Request $request)
    {
        $query = $request->get('q', '');
        $type = $request->get('type');
        $sort = $request->get('sort', 'relevance');
        $category = $request->get('category');

        $results = collect();
        if (is_array($type)) {
            $selectedTypes = array_values(array_filter($type));
        } elseif (is_string($type) && $type !== '') {
            $selectedTypes = explode(',', $type);
        } else {
            $selectedTypes = array_keys($this->searchables);
        }

        foreach ($this->searchables as $key => $source) {
            if (! in_array($key, $selectedTypes)) {
                continue;
            }

            $model = $source['model'];
            $qb = $model::query();
            $qb = ($source['query'])($qb);

            if ($query) {
                $qb->where(function ($q) use ($source, $query) {
                    foreach ($source['fields'] as $field) {
                        $q->orWhere($field, 'LIKE', "%{$query}%");
                    }
                });
            }

            $records = $qb->select('*')
                ->orderBy($source['dateField'], 'desc')
                ->take(10)
                ->get();

            foreach ($records as $record) {
                $excerpt = $record->excerpt ?? $record->short_description ?? str(strip_tags((string) $record->description))->limit(200);
                $excerpt = strip_tags((string) $excerpt);

                $results->push([
                    'type' => $key,
                    'title' => $query ? $this->highlight($record->title, $query) : e($record->title),
                    'excerpt' => $query ? $this->highlight($excerpt, $query) : e($excerpt),
                    'url' => $source['route'] && $source['param']
                        ? route($source['route'], [$source['param'] => $record->slug])
                        : '#',
                    'date' => $record->{$source['dateField']}?->format('M d, Y'),
                    'date_raw' => $record->{$source['dateField']}?->toIso8601String(),
                ]);
            }
        }

        $sortMap = [
            'newest' => fn ($a, $b) => ($b['date_raw'] ?? '') <=> ($a['date_raw'] ?? ''),
            'oldest' => fn ($a, $b) => ($a['date_raw'] ?? '') <=> ($b['date_raw'] ?? ''),
            'alpha' => fn ($a, $b) => strcasecmp(strip_tags($a['title']), strip_tags($b['title'])),
        ];

        if ($sort !== 'relevance' && isset($sortMap[$sort])) {
            $results = $results->sort(fn ($a, $b) => $sortMap[$sort]($a, $b));
        } elseif ($query) {
            $results = $results->sortByDesc(fn ($item) => $this->relevanceScore($item, $query));
        } else {
            $results = $results->sortByDesc(fn ($item) => $item['date_raw'] ?? '');
        }

        $perPage = 10;
        $page = $request->get('page', 1);
        $total = $results->count();
        $items = $results->forPage($page, $perPage)->values();

        return view('search', [
            'results' => $items,
            'query' => $query,
            'type' => $type,
            'sort' => $sort,
            'category' => $category,
            'types' => array_keys($this->searchables),
            'pagination' => [
                'current' => (int) $page,
                'last' => max(1, (int) ceil($total / $perPage)),
                'total' => $total,
            ],
        ]);
    }

    public function suggestions(Request $request)
    {
        $query = $request->get('q', '');
        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'search_suggestions_'.md5($query);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($query) {
            $suggestions = collect();

            foreach ($this->searchables as $key => $source) {
                $model = $source['model'];
                $qb = $model::query();
                $qb = ($source['query'])($qb);

                $qb->where(function ($q) use ($source, $query) {
                    $q->where($source['fields'][0], 'LIKE', "%{$query}%");
                });

                $records = $qb->select('id', 'title', 'slug', $source['dateField'])
                    ->take(3)
                    ->get();

                foreach ($records as $record) {
                    $suggestions->push([
                        'title' => $record->title,
                        'url' => $source['route'] && $source['param']
                            ? route($source['route'], [$source['param'] => $record->slug])
                            : '#',
                        'type' => $key,
                    ]);
                }
            }

            return $suggestions->take(8)->values();
        });
    }

    protected function highlight($text, $keyword): string
    {
        $keyword = preg_quote($keyword, '/');

        return preg_replace("/{$keyword}/i", '<mark class="bg-yellow-200 rounded px-0.5">$0</mark>', e($text));
    }

    protected function relevanceScore(array $item, string $query): int
    {
        $title = strip_tags($item['title']);
        $excerpt = strip_tags($item['excerpt']);
        $score = 0;

        if (str_starts_with(mb_strtolower($title), mb_strtolower($query))) {
            $score += 100;
        }
        if (str_contains(mb_strtolower($title), mb_strtolower($query))) {
            $score += 50;
        }
        if (str_contains(mb_strtolower($excerpt), mb_strtolower($query))) {
            $score += 25;
        }

        return $score;
    }
}
