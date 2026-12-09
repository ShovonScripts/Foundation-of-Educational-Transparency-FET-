<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\PenController;
use App\Http\Controllers\PenFeedController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\RssFeedController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VideoNewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('about')->group(function () {
    Route::get('/', [AboutController::class, 'index'])->name('about');
    Route::get('/mission', [AboutController::class, 'mission'])->name('about.mission');
});

Route::prefix('programs')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('programs');
    Route::get('/{program:slug}', [ProgramController::class, 'show'])->name('programs.detail');
});

Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('events');
    Route::get('/{event:slug}', [EventController::class, 'show'])->name('events.detail');
});

Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('blog');
    Route::get('/{blog:slug}', [BlogController::class, 'show'])->name('blog.post');

    Route::middleware('auth')->group(function () {
        Route::post('/{blog:slug}/like', [BlogController::class, 'toggleLike'])->name('blog.like');
        Route::post('/{blog:slug}/comment', [BlogController::class, 'storeComment'])->name('blog.comment');
    });
});

Route::prefix('pen')->group(function () {
    Route::get('/', [PenController::class, 'index'])->name('pen');
    Route::get('/feed', [PenFeedController::class, 'index'])->name('pen.feed');
    Route::get('/{article:slug}', [PenController::class, 'show'])->name('pen.detail');
});

Route::middleware('auth')->prefix('pen/feed')->name('pen.feed.')->group(function () {
    Route::post('/', [PenFeedController::class, 'store'])->name('store');
    Route::post('/{post}/like', [PenFeedController::class, 'toggleLike'])->name('like');
    Route::post('/{post}/comment', [PenFeedController::class, 'storeComment'])->name('comment');
});

Route::prefix('books')->group(function () {
    Route::get('/', [BookController::class, 'index'])->name('books');
    Route::get('/{book:slug}', [BookController::class, 'show'])->name('books.detail');
});

Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('news');
    Route::get('/{newsItem:slug}', [NewsController::class, 'show'])->name('news.detail');
});

Route::prefix('videos')->group(function () {
    Route::get('/', [VideoNewsController::class, 'index'])->name('videos');
    Route::get('/{videoNews:slug}', [VideoNewsController::class, 'show'])->name('videos.show');
});

Route::prefix('gallery')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])->name('gallery');
    Route::get('/{album:slug}', [GalleryController::class, 'show'])->name('gallery.detail');
});

Route::prefix('resources')->group(function () {
    Route::get('/', [ResourceController::class, 'index'])->name('resources');
    Route::get('/{resource:slug}', [ResourceController::class, 'show'])->name('resources.detail');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

Route::post('/newsletter/subscribe', [NewsletterSubscriptionController::class, 'subscribe'])->middleware('throttle:newsletter')->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe', [NewsletterSubscriptionController::class, 'unsubscribe'])->name('newsletter.unsubscribe')->middleware('signed');

Route::get('/search', [SearchController::class, 'index'])->middleware('throttle:search')->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->middleware('throttle:search')->name('search.suggestions');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/rss', [RssFeedController::class, 'index'])->name('rss');

Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
    ];

    if (app()->isDownForMaintenance()) {
        $lines[] = 'Disallow: /';
    }

    $lines[] = 'Disallow: /admin';
    $lines[] = 'Disallow: /dashboard';
    $lines[] = 'Disallow: /profile';
    $lines[] = '';
    $lines[] = 'Sitemap: '.url('sitemap.xml');

    return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
})->name('robots');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user && $user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('profile.edit');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
