<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PartnerType;
use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\FetVideoNews;
use App\Models\GalleryAlbum;
use App\Models\Partner;
use App\Models\PenArticle;
use App\Models\PenFeedPost;
use App\Models\Program;
use App\Models\Resource;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $ttl = (int) config('fet.cache_ttl', 3600);
        $secondaryTtl = $ttl * 2;

        $programsLimit = (int) config('fet.homepage.featured_programs_count', 6);
        $eventsLimit = (int) config('fet.homepage.events_count', 4);
        $blogLimit = (int) config('fet.homepage.blog_count', 4);
        $penLimit = (int) config('fet.homepage.pen_count', 4);

        $primary = Cache::remember('homepage_primary', $ttl, function () use ($programsLimit, $eventsLimit, $blogLimit) {
            $sliders = Slider::active()->ordered()->get();

            $programs = Program::published()->latestPublished()
                ->select('id', 'title', 'slug', 'short_description', 'thumbnail', 'icon', 'published_at')
                ->take($programsLimit)
                ->get();

            $events = Event::published()->upcoming()
                ->select('id', 'title', 'slug', 'short_description', 'thumbnail', 'start_date', 'end_date', 'venue', 'featured')
                ->orderBy('start_date')
                ->take($eventsLimit)
                ->get();

            $blogs = Blog::published()->latestPublished()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at', 'author_id', 'blog_category_id')
                ->with([
                    'author' => fn ($query) => $query->select('id', 'name'),
                    'category' => fn ($query) => $query->select('id', 'name'),
                ])
                ->take($blogLimit)
                ->get();

            $news = FetNews::published()->latestPublished()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'news_source', 'published_at', 'featured')
                ->take(4)
                ->get();

            return compact('sliders', 'programs', 'events', 'blogs', 'news');
        });

        $secondary = Cache::remember('homepage_secondary', $secondaryTtl, function () use ($penLimit) {
            $penArticles = PenArticle::published()->latestPublished()
                ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at', 'author_id', 'pen_category_id')
                ->with([
                    'author' => fn ($query) => $query->select('id', 'name'),
                    'category' => fn ($query) => $query->select('id', 'name'),
                ])
                ->take($penLimit)
                ->get();

            $penFeedPosts = PenFeedPost::where('status', 'published')
                ->withCount(['likes', 'comments'])
                ->with(['user' => fn ($query) => $query->select('id', 'name')])
                ->latest()
                ->take(5)
                ->get();

            $books = Book::published()->latestPublished()
                ->select('id', 'title', 'slug', 'short_description', 'cover_image', 'author_name', 'published_at')
                ->take(6)
                ->get();

            $galleryAlbums = GalleryAlbum::published()->latestPublished()
                ->select('id', 'title', 'slug', 'description', 'cover_image', 'published_at')
                ->take(8)
                ->get();

            $resources = Resource::published()->latestPublished()
                ->select('id', 'title', 'slug', 'short_description', 'file_type', 'file_size', 'download_count', 'thumbnail', 'external_url', 'published_at')
                ->take(6)
                ->get();

            $videos = FetVideoNews::published()->latestPublished()
                ->select('id', 'title', 'slug', 'youtube_id', 'thumbnail_url', 'channel_name', 'published_at')
                ->limit(20)
                ->get();

            $testimonials = Testimonial::published()->ordered()->latest('created_at')->featured()
                ->select('id', 'name', 'designation', 'organization', 'quote', 'photo')
                ->take(6)
                ->get();

            $partners = Partner::active()->ordered()
                ->whereNotIn('type', [PartnerType::Media, PartnerType::Collaborator])
                ->select('id', 'name', 'logo', 'website_url')
                ->get();

            $collaborators = Partner::active()->ordered()
                ->where('type', PartnerType::Collaborator)
                ->select('id', 'name', 'logo', 'website_url')
                ->get();

            $mediaLogos = Partner::active()->ordered()
                ->where('type', PartnerType::Media)
                ->select('id', 'name', 'logo', 'website_url')
                ->get();

            return compact(
                'penArticles', 'penFeedPosts', 'books', 'galleryAlbums', 'resources',
                'videos', 'testimonials', 'partners', 'collaborators', 'mediaLogos'
            );
        });

        $stats = collect([
            ['value' => Program::published()->count(), 'suffix' => '+', 'label' => 'Programs Conducted', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>'],
            ['value' => Blog::published()->count() + Book::published()->count(), 'suffix' => '+', 'label' => 'Publications', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'],
            ['value' => Event::published()->count(), 'suffix' => '+', 'label' => 'Events Held', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'],
            ['value' => Resource::published()->count(), 'suffix' => '+', 'label' => 'Resources Available', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>'],
            ['value' => now()->year - (int) config('fet.organization_since', 2021), 'suffix' => '+', 'label' => 'Years of Service', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
        ])
            ->filter(fn ($stat) => (int) $stat['value'] > 0)
            ->values()
            ->all();

        return view('welcome', array_merge($primary, $secondary, ['stats' => $stats]));
    }
}
