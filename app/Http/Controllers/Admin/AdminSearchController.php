<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Book;
use App\Models\Event;
use App\Models\Faq;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;

class AdminSearchController extends Controller
{
    protected array $sources = [];

    public function __construct()
    {
        $this->sources = [
            'Pages' => [
                'model' => Page::class,
                'route' => 'admin.pages',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Programs' => [
                'model' => Program::class,
                'route' => 'admin.programs',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Events' => [
                'model' => Event::class,
                'route' => 'admin.events',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Blog' => [
                'model' => Blog::class,
                'route' => 'admin.blog',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Blog Categories' => [
                'model' => BlogCategory::class,
                'route' => 'admin.blog-categories',
                'label' => 'name',
                'statusField' => 'status',
            ],
            'Blog Tags' => [
                'model' => BlogTag::class,
                'route' => 'admin.blog-tags',
                'label' => 'name',
                'statusField' => 'status',
            ],
            'PEN Articles' => [
                'model' => PenArticle::class,
                'route' => 'admin.pen',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Books' => [
                'model' => Book::class,
                'route' => 'admin.books',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Resources' => [
                'model' => Resource::class,
                'route' => 'admin.resources',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Gallery Albums' => [
                'model' => GalleryAlbum::class,
                'route' => 'admin.gallery',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'FET News' => [
                'model' => FetNews::class,
                'route' => 'admin.news',
                'label' => 'title',
                'statusField' => 'status',
            ],
            'Partners' => [
                'model' => Partner::class,
                'route' => 'admin.partners',
                'label' => 'name',
                'statusField' => 'status',
            ],
            'Testimonials' => [
                'model' => Testimonial::class,
                'route' => 'admin.testimonials',
                'label' => 'name',
                'statusField' => 'status',
            ],
            'FAQs' => [
                'model' => Faq::class,
                'route' => 'admin.faqs',
                'label' => 'question',
                'statusField' => 'status',
            ],
            'Users' => [
                'model' => User::class,
                'route' => 'admin.users',
                'label' => 'name',
                'statusField' => null,
            ],
        ];
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        if (mb_strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $keyword = $query;
        $results = [];

        foreach ($this->sources as $module => $source) {
            $model = $source['model'];
            $labelField = $source['label'];
            $routePrefix = $source['route'];
            $statusField = $source['statusField'];

            $qb = $model::query();

            $searchableFields = $this->getSearchableFields($model);

            $qb->where(function ($q) use ($searchableFields, $keyword) {
                foreach ($searchableFields as $field) {
                    $q->orWhere($field, 'LIKE', "%{$keyword}%");
                }
            });

            if ($statusField) {
                $records = $qb->select('id', $labelField, $statusField, 'updated_at')
                    ->take(5)
                    ->get();
            } else {
                $records = $qb->select('id', $labelField, 'updated_at')
                    ->take(5)
                    ->get();
            }

            foreach ($records as $record) {
                $label = $record->$labelField;

                $results[] = [
                    'id' => $record->id,
                    'title' => $this->highlight($label, $keyword),
                    'module' => $module,
                    'status' => $statusField ? $this->getStatusBadge($record->$statusField) : null,
                    'updated_at' => $record->updated_at?->diffForHumans(),
                    'url_edit' => $statusField !== null
                        ? route("{$routePrefix}.edit", $record)
                        : route("{$routePrefix}.show", $record),
                    'url_view' => in_array($routePrefix, [
                        'admin.pages', 'admin.programs', 'admin.events',
                        'admin.blog', 'admin.pen', 'admin.books',
                        'admin.resources', 'admin.gallery', 'admin.news',
                        'admin.partners', 'admin.testimonials',
                        'admin.faqs',
                    ]) && method_exists($record, 'getRouteKeyName')
                        ? route("{$routePrefix}.preview", $record)
                        : null,
                ];
            }
        }

        $grouped = collect($results)->groupBy('module')->sortKeys()->toArray();

        return response()->json(['results' => $grouped]);
    }

    protected function getSearchableFields(string $model): array
    {
        $fillable = (new $model)->getFillable();
        $textFields = array_filter($fillable, fn ($f) => in_array($f, [
            'title', 'name', 'question', 'short_description', 'excerpt',
            'description', 'content', 'meta_title', 'meta_description',
            'email', 'designation', 'organization', 'bio', 'news_source',
            'publisher', 'author_name',
        ]));

        return array_values($textFields) ?: ['id'];
    }

    protected function highlight($text, $keyword): string
    {
        $keyword = preg_quote($keyword, '/');

        return preg_replace("/{$keyword}/i", '<mark class="bg-yellow-200 rounded px-0.5">$0</mark>', e($text));
    }

    protected function getStatusBadge($status): string
    {
        if (is_string($status)) {
            return $status;
        }
        if (is_object($status)) {
            if ($status instanceof \BackedEnum) {
                return $status->value;
            }
            if (method_exists($status, 'value')) {
                return $status->value;
            }
        }

        return (string) $status;
    }
}
