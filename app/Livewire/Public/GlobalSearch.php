<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;

class GlobalSearch extends Component
{
    #[Url(as: 'q')]
    public string $query = '';

    #[Url(as: 'type')]
    public array $selectedTypes = [];

    #[Url]
    public string $sort = 'relevance';

    public int $page = 1;

    public int $perPage = 10;

    public function mount(string $query = '', array|string|null $type = null, string $sort = 'relevance'): void
    {
        if ($this->query === '' && $query !== '') {
            $this->query = $query;
        }

        if ($this->selectedTypes === []) {
            if (is_array($type) && $type !== []) {
                $this->selectedTypes = array_values(array_filter($type));
            } elseif (is_string($type) && $type !== '') {
                $this->selectedTypes = explode(',', $type);
            } else {
                $this->selectedTypes = array_keys($this->searchables());
            }
        }

        if ($this->sort === 'relevance' && $sort !== 'relevance') {
            $this->sort = $sort;
        }
    }

    public function updatedQuery(): void
    {
        $this->page = 1;
    }

    public function updatedSort(): void
    {
        $this->page = 1;
    }

    public function toggleType(string $typeKey): void
    {
        if (in_array($typeKey, $this->selectedTypes, true)) {
            $this->selectedTypes = array_values(array_diff($this->selectedTypes, [$typeKey]));
        } else {
            $this->selectedTypes[] = $typeKey;
        }

        $this->page = 1;
    }

    public function selectAllTypes(): void
    {
        $this->selectedTypes = array_keys($this->searchables());
        $this->page = 1;
    }

    public function goToPage(int $page): void
    {
        $this->page = max(1, $page);
    }

    protected function searchables(): array
    {
        return [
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

    protected function performSearch(): Collection
    {
        $query = trim($this->query);
        if ($query === '') {
            return collect();
        }

        $searchables = $this->searchables();
        $activeTypes = $this->selectedTypes !== [] ? $this->selectedTypes : array_keys($searchables);
        $results = collect();

        foreach ($searchables as $key => $source) {
            if (! in_array($key, $activeTypes, true)) {
                continue;
            }

            $model = $source['model'];
            $qb = ($source['query'])($model::query());
            $qb->where(function ($q) use ($source, $query) {
                foreach ($source['fields'] as $field) {
                    $q->orWhere($field, 'LIKE', "%{$query}%");
                }
            });

            $records = $qb->select('*')
                ->orderBy($source['dateField'], 'desc')
                ->take(10)
                ->get();

            foreach ($records as $record) {
                $excerpt = $record->excerpt ?? $record->short_description ?? str(strip_tags((string) $record->description))->limit(200);
                $excerpt = strip_tags((string) $excerpt);

                $results->push([
                    'type' => $key,
                    'title' => $this->highlight($record->title, $query),
                    'excerpt' => $this->highlight($excerpt, $query),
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

        if ($this->sort !== 'relevance' && isset($sortMap[$this->sort])) {
            return $results->sort(fn ($a, $b) => $sortMap[$this->sort]($a, $b));
        }

        return $results->sortByDesc(fn ($item) => $this->relevanceScore($item, $query));
    }

    protected function highlight(string $text, string $keyword): string
    {
        $quoted = preg_quote($keyword, '/');

        return (string) preg_replace("/{$quoted}/i", '<mark class="bg-yellow-200 rounded px-0.5">$0</mark>', e($text));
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

    public function render()
    {
        $allResults = $this->performSearch();
        $total = $allResults->count();
        $lastPage = max(1, (int) ceil($total / $this->perPage));
        $currentPage = min($this->page, $lastPage);
        $items = $allResults->forPage($currentPage, $this->perPage)->values();

        return view('livewire.public.global-search', [
            'results' => $items,
            'types' => array_keys($this->searchables()),
            'pagination' => [
                'current' => $currentPage,
                'last' => $lastPage,
                'total' => $total,
            ],
        ]);
    }
}
