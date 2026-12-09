<?php

use App\Http\Controllers\Admin\AdminSearchController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\BookCategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CollaboratePartnerController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FetNewsController;
use App\Http\Controllers\Admin\FetVideoNewsController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PenArticleController;
use App\Http\Controllers\Admin\PenCategoryController;
use App\Http\Controllers\Admin\PenFeedPostController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ResourceCategoryController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::prefix('pages')->name('pages.')->group(function () {
    Route::get('/', [PageController::class, 'index'])->name('index');
    Route::get('/create', [PageController::class, 'create'])->name('create');
    Route::post('/', [PageController::class, 'store'])->name('store');
    Route::get('/{page}/edit', [PageController::class, 'edit'])->name('edit');
    Route::put('/{page}', [PageController::class, 'update'])->name('update');
    Route::delete('/{page}', [PageController::class, 'destroy'])->name('destroy');
    Route::post('/{page}/restore', [PageController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{page}/preview', [PageController::class, 'preview'])->name('preview');
    Route::post('/{page}/duplicate', [PageController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/delete', [PageController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [PageController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/publish', [PageController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [PageController::class, 'bulkArchive'])->name('bulk-archive');

    Route::post('/upload-image', [PageController::class, 'uploadImage'])->name('upload-image');
});

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [AdminBlogController::class, 'index'])->name('index');
    Route::get('/create', [AdminBlogController::class, 'create'])->name('create');
    Route::post('/', [AdminBlogController::class, 'store'])->name('store');
    Route::get('/{blog}/edit', [AdminBlogController::class, 'edit'])->name('edit');
    Route::put('/{blog}', [AdminBlogController::class, 'update'])->name('update');
    Route::delete('/{blog}', [AdminBlogController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [AdminBlogController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{blog}/preview', [AdminBlogController::class, 'preview'])->name('preview');
    Route::post('/{blog}/duplicate', [AdminBlogController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [AdminBlogController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [AdminBlogController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [AdminBlogController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [AdminBlogController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [AdminBlogController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [AdminBlogController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('blog-categories')->name('blog-categories.')->group(function () {
    Route::get('/', [BlogCategoryController::class, 'index'])->name('index');
    Route::get('/create', [BlogCategoryController::class, 'create'])->name('create');
    Route::post('/', [BlogCategoryController::class, 'store'])->name('store');
    Route::get('/{blog_category}/edit', [BlogCategoryController::class, 'edit'])->name('edit');
    Route::put('/{blog_category}', [BlogCategoryController::class, 'update'])->name('update');
    Route::delete('/{blog_category}', [BlogCategoryController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [BlogCategoryController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/bulk/delete', [BlogCategoryController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [BlogCategoryController::class, 'bulkRestore'])->name('bulk-restore');
});

Route::prefix('blog-tags')->name('blog-tags.')->group(function () {
    Route::get('/', [BlogTagController::class, 'index'])->name('index');
    Route::get('/create', [BlogTagController::class, 'create'])->name('create');
    Route::post('/', [BlogTagController::class, 'store'])->name('store');
    Route::get('/{blog_tag}/edit', [BlogTagController::class, 'edit'])->name('edit');
    Route::put('/{blog_tag}', [BlogTagController::class, 'update'])->name('update');
    Route::delete('/{blog_tag}', [BlogTagController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [BlogTagController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/bulk/delete', [BlogTagController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [BlogTagController::class, 'bulkRestore'])->name('bulk-restore');
});

Route::prefix('programs')->name('programs.')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('index');
    Route::get('/create', [ProgramController::class, 'create'])->name('create');
    Route::post('/', [ProgramController::class, 'store'])->name('store');
    Route::get('/{program}/edit', [ProgramController::class, 'edit'])->name('edit');
    Route::put('/{program}', [ProgramController::class, 'update'])->name('update');
    Route::delete('/{program}', [ProgramController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [ProgramController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{program}/preview', [ProgramController::class, 'preview'])->name('preview');
    Route::post('/{program}/duplicate', [ProgramController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [ProgramController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [ProgramController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [ProgramController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [ProgramController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [ProgramController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [ProgramController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/create', [EventController::class, 'create'])->name('create');
    Route::post('/', [EventController::class, 'store'])->name('store');
    Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
    Route::put('/{event}', [EventController::class, 'update'])->name('update');
    Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [EventController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{event}/preview', [EventController::class, 'preview'])->name('preview');
    Route::post('/{event}/duplicate', [EventController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [EventController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [EventController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [EventController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [EventController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [EventController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [EventController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('pen')->name('pen.')->group(function () {
    Route::get('/', [PenArticleController::class, 'index'])->name('index');
    Route::get('/create', [PenArticleController::class, 'create'])->name('create');
    Route::post('/', [PenArticleController::class, 'store'])->name('store');
    Route::get('/{pen_article}/edit', [PenArticleController::class, 'edit'])->name('edit');
    Route::put('/{pen_article}', [PenArticleController::class, 'update'])->name('update');
    Route::delete('/{pen_article}', [PenArticleController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [PenArticleController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{pen_article}/preview', [PenArticleController::class, 'preview'])->name('preview');
    Route::post('/{pen_article}/duplicate', [PenArticleController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [PenArticleController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [PenArticleController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [PenArticleController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [PenArticleController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [PenArticleController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [PenArticleController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('pen-categories')->name('pen-categories.')->group(function () {
    Route::get('/', [PenCategoryController::class, 'index'])->name('index');
    Route::get('/create', [PenCategoryController::class, 'create'])->name('create');
    Route::post('/', [PenCategoryController::class, 'store'])->name('store');
    Route::get('/{pen_category}/edit', [PenCategoryController::class, 'edit'])->name('edit');
    Route::put('/{pen_category}', [PenCategoryController::class, 'update'])->name('update');
    Route::delete('/{pen_category}', [PenCategoryController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [PenCategoryController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/bulk/delete', [PenCategoryController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [PenCategoryController::class, 'bulkRestore'])->name('bulk-restore');
});

Route::prefix('pen-feed')->name('pen-feed.')->group(function () {
    Route::get('/', [PenFeedPostController::class, 'index'])->name('index');
    Route::delete('/{penFeedPost}', [PenFeedPostController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [PenFeedPostController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/bulk/delete', [PenFeedPostController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [PenFeedPostController::class, 'bulkRestore'])->name('bulk-restore');
});

Route::prefix('books')->name('books.')->group(function () {
    Route::get('/', [BookController::class, 'index'])->name('index');
    Route::get('/create', [BookController::class, 'create'])->name('create');
    Route::post('/', [BookController::class, 'store'])->name('store');
    Route::get('/{book}/edit', [BookController::class, 'edit'])->name('edit');
    Route::put('/{book}', [BookController::class, 'update'])->name('update');
    Route::delete('/{book}', [BookController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [BookController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{book}/preview', [BookController::class, 'preview'])->name('preview');
    Route::post('/{book}/duplicate', [BookController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [BookController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [BookController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [BookController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [BookController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [BookController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [BookController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('book-categories')->name('book-categories.')->group(function () {
    Route::get('/', [BookCategoryController::class, 'index'])->name('index');
    Route::get('/create', [BookCategoryController::class, 'create'])->name('create');
    Route::post('/', [BookCategoryController::class, 'store'])->name('store');
    Route::get('/{book_category}/edit', [BookCategoryController::class, 'edit'])->name('edit');
    Route::put('/{book_category}', [BookCategoryController::class, 'update'])->name('update');
    Route::delete('/{book_category}', [BookCategoryController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [BookCategoryController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/bulk/delete', [BookCategoryController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [BookCategoryController::class, 'bulkRestore'])->name('bulk-restore');
});

Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [FetNewsController::class, 'index'])->name('index');
    Route::get('/create', [FetNewsController::class, 'create'])->name('create');
    Route::post('/', [FetNewsController::class, 'store'])->name('store');
    Route::get('/{fetNews}/edit', [FetNewsController::class, 'edit'])->name('edit');
    Route::put('/{fetNews}', [FetNewsController::class, 'update'])->name('update');
    Route::delete('/{fetNews}', [FetNewsController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [FetNewsController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{fetNews}/preview', [FetNewsController::class, 'preview'])->name('preview');
    Route::post('/{fetNews}/duplicate', [FetNewsController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [FetNewsController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [FetNewsController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [FetNewsController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [FetNewsController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [FetNewsController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [FetNewsController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('video-news')->name('video-news.')->group(function () {
    Route::get('/', [FetVideoNewsController::class, 'index'])->name('index');
    Route::get('/create', [FetVideoNewsController::class, 'create'])->name('create');
    Route::post('/', [FetVideoNewsController::class, 'store'])->name('store');
    Route::get('/{fetVideoNews}/edit', [FetVideoNewsController::class, 'edit'])->name('edit');
    Route::put('/{fetVideoNews}', [FetVideoNewsController::class, 'update'])->name('update');
    Route::delete('/{fetVideoNews}', [FetVideoNewsController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [FetVideoNewsController::class, 'restore'])->name('restore')->withTrashed();

    Route::post('/bulk/publish', [FetVideoNewsController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [FetVideoNewsController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [FetVideoNewsController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [FetVideoNewsController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [FetVideoNewsController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [FetVideoNewsController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('partners')->name('partners.')->group(function () {
    Route::get('/', [PartnerController::class, 'index'])->name('index');
    Route::get('/create', [PartnerController::class, 'create'])->name('create');
    Route::post('/', [PartnerController::class, 'store'])->name('store');
    Route::get('/{partner}/edit', [PartnerController::class, 'edit'])->name('edit');
    Route::put('/{partner}', [PartnerController::class, 'update'])->name('update');
    Route::delete('/{partner}', [PartnerController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [PartnerController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{partner}/preview', [PartnerController::class, 'preview'])->name('preview');

    Route::post('/bulk/delete', [PartnerController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [PartnerController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/activate', [PartnerController::class, 'bulkActivate'])->name('bulk-activate');
    Route::post('/bulk/deactivate', [PartnerController::class, 'bulkDeactivate'])->name('bulk-deactivate');
});

Route::prefix('collaborate-partners')->name('collaborate-partners.')->group(function () {
    Route::get('/', [CollaboratePartnerController::class, 'index'])->name('index');
    Route::get('/create', [CollaboratePartnerController::class, 'create'])->name('create');
    Route::post('/', [CollaboratePartnerController::class, 'store'])->name('store');
    Route::get('/{partner}/edit', [CollaboratePartnerController::class, 'edit'])->name('edit');
    Route::put('/{partner}', [CollaboratePartnerController::class, 'update'])->name('update');
    Route::delete('/{partner}', [CollaboratePartnerController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [CollaboratePartnerController::class, 'restore'])->name('restore')->withTrashed();
});

Route::prefix('testimonials')->name('testimonials.')->group(function () {
    Route::get('/', [TestimonialController::class, 'index'])->name('index');
    Route::get('/create', [TestimonialController::class, 'create'])->name('create');
    Route::post('/', [TestimonialController::class, 'store'])->name('store');
    Route::get('/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('edit');
    Route::put('/{testimonial}', [TestimonialController::class, 'update'])->name('update');
    Route::delete('/{testimonial}', [TestimonialController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [TestimonialController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{testimonial}/preview', [TestimonialController::class, 'preview'])->name('preview');

    Route::post('/bulk/delete', [TestimonialController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [TestimonialController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/publish', [TestimonialController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [TestimonialController::class, 'bulkArchive'])->name('bulk-archive');
});

Route::prefix('faqs')->name('faqs.')->group(function () {
    Route::get('/', [FaqController::class, 'index'])->name('index');
    Route::get('/create', [FaqController::class, 'create'])->name('create');
    Route::post('/', [FaqController::class, 'store'])->name('store');
    Route::get('/{faq}/edit', [FaqController::class, 'edit'])->name('edit');
    Route::put('/{faq}', [FaqController::class, 'update'])->name('update');
    Route::delete('/{faq}', [FaqController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [FaqController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/{id}/force-delete', [FaqController::class, 'forceDelete'])->name('force-delete')->withTrashed();
    Route::get('/{faq}/preview', [FaqController::class, 'preview'])->name('preview');

    Route::post('/bulk/delete', [FaqController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/force-delete', [FaqController::class, 'bulkForceDelete'])->name('bulk-force-delete');
    Route::post('/bulk/restore', [FaqController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/publish', [FaqController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [FaqController::class, 'bulkArchive'])->name('bulk-archive');
});

Route::prefix('gallery')->name('gallery.')->group(function () {
    Route::get('/', [GalleryAlbumController::class, 'index'])->name('index');
    Route::get('/create', [GalleryAlbumController::class, 'create'])->name('create');
    Route::post('/', [GalleryAlbumController::class, 'store'])->name('store');
    Route::get('/{galleryAlbum}/edit', [GalleryAlbumController::class, 'edit'])->name('edit');
    Route::put('/{galleryAlbum}', [GalleryAlbumController::class, 'update'])->name('update');
    Route::delete('/{galleryAlbum}', [GalleryAlbumController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [GalleryAlbumController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{galleryAlbum}/preview', [GalleryAlbumController::class, 'preview'])->name('preview');
    Route::post('/{galleryAlbum}/duplicate', [GalleryAlbumController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [GalleryAlbumController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [GalleryAlbumController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [GalleryAlbumController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [GalleryAlbumController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [GalleryAlbumController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [GalleryAlbumController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('resources')->name('resources.')->group(function () {
    Route::get('/', [ResourceController::class, 'index'])->name('index');
    Route::get('/create', [ResourceController::class, 'create'])->name('create');
    Route::post('/', [ResourceController::class, 'store'])->name('store');
    Route::get('/{resource}/edit', [ResourceController::class, 'edit'])->name('edit');
    Route::put('/{resource}', [ResourceController::class, 'update'])->name('update');
    Route::delete('/{resource}', [ResourceController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [ResourceController::class, 'restore'])->name('restore')->withTrashed();
    Route::get('/{resource}/preview', [ResourceController::class, 'preview'])->name('preview');
    Route::post('/{resource}/duplicate', [ResourceController::class, 'duplicate'])->name('duplicate');

    Route::post('/bulk/publish', [ResourceController::class, 'bulkPublish'])->name('bulk-publish');
    Route::post('/bulk/archive', [ResourceController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [ResourceController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [ResourceController::class, 'bulkRestore'])->name('bulk-restore');
    Route::post('/bulk/feature', [ResourceController::class, 'bulkFeature'])->name('bulk-feature');
    Route::post('/bulk/unfeature', [ResourceController::class, 'bulkUnfeature'])->name('bulk-unfeature');
});

Route::prefix('resource-categories')->name('resource-categories.')->group(function () {
    Route::get('/', [ResourceCategoryController::class, 'index'])->name('index');
    Route::get('/create', [ResourceCategoryController::class, 'create'])->name('create');
    Route::post('/', [ResourceCategoryController::class, 'store'])->name('store');
    Route::get('/{resourceCategory}/edit', [ResourceCategoryController::class, 'edit'])->name('edit');
    Route::put('/{resourceCategory}', [ResourceCategoryController::class, 'update'])->name('update');
    Route::delete('/{resourceCategory}', [ResourceCategoryController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [ResourceCategoryController::class, 'restore'])->name('restore')->withTrashed();
    Route::post('/bulk/delete', [ResourceCategoryController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/bulk/restore', [ResourceCategoryController::class, 'bulkRestore'])->name('bulk-restore');
});

Route::prefix('announcements')->name('announcements.')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index'])->name('index');
    Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
    Route::post('/', [AnnouncementController::class, 'store'])->name('store');
    Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
    Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
    Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [AnnouncementController::class, 'restore'])->name('restore')->withTrashed();
});

Route::get('search', [AdminSearchController::class, 'search'])->name('search');
