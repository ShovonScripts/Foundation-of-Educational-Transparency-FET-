<?php

declare(strict_types=1);

namespace App\Providers;

use App\Listeners\LoginListener;
use App\Listeners\LogoutListener;
use App\Models\Announcement;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Event as EventModel;
use App\Models\Faq;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PenArticle;
use App\Models\PenCategory;
use App\Models\Program;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\User;
use App\Observers\ActivityLogObserver;
use App\Observers\ContentObserver;
use App\Services\SettingsService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class, function () {
            return new SettingsService;
        });
    }

    public function boot(): void
    {
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('search', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by($request->input('email', $request->ip()));
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('newsletter', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('forgot-password', function (Request $request) {
            return Limit::perMinute(5)->by($request->input('email', $request->ip()));
        });

        RateLimiter::for('reset-password', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('confirm-password', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        Password::defaults(function () {
            return Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        app(SettingsService::class)->boot();

        // Content publishing observer
        Page::observe(ContentObserver::class);
        Program::observe(ContentObserver::class);
        EventModel::observe(ContentObserver::class);
        Blog::observe(ContentObserver::class);
        PenArticle::observe(ContentObserver::class);
        Book::observe(ContentObserver::class);
        FetNews::observe(ContentObserver::class);
        GalleryAlbum::observe(ContentObserver::class);
        Resource::observe(ContentObserver::class);

        // Activity log observers
        Page::observe(ActivityLogObserver::class);
        Program::observe(ActivityLogObserver::class);
        EventModel::observe(ActivityLogObserver::class);
        Blog::observe(ActivityLogObserver::class);
        BlogCategory::observe(ActivityLogObserver::class);
        BlogTag::observe(ActivityLogObserver::class);
        PenArticle::observe(ActivityLogObserver::class);
        PenCategory::observe(ActivityLogObserver::class);
        Book::observe(ActivityLogObserver::class);
        BookCategory::observe(ActivityLogObserver::class);
        Resource::observe(ActivityLogObserver::class);
        ResourceCategory::observe(ActivityLogObserver::class);
        GalleryAlbum::observe(ActivityLogObserver::class);
        GalleryImage::observe(ActivityLogObserver::class);
        FetNews::observe(ActivityLogObserver::class);
        Partner::observe(ActivityLogObserver::class);
        Testimonial::observe(ActivityLogObserver::class);
        Faq::observe(ActivityLogObserver::class);
        Slider::observe(ActivityLogObserver::class);
        User::observe(ActivityLogObserver::class);

        // Auth event listeners
        Event::listen(Login::class, LoginListener::class);
        Event::listen(Logout::class, LogoutListener::class);

        View::composer(['partials.header', 'partials.footer'], function ($view) {
            $view->with('navigation', config('fet.navigation', []));
        });

        View::composer(['partials.header', 'partials.announcement-bar'], function ($view) {
            $announcements = Cache::remember('active_announcements', 3600, function () {
                return Announcement::active()->ordered()->get();
            });
            $view->with('announcements', $announcements);
        });
    }
}
