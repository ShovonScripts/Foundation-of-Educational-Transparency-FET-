<?php

use App\Http\Controllers\Admin\AboutPageSettingsController;
use App\Http\Controllers\Admin\BooksPageSettingsController;
use App\Http\Controllers\Admin\ContactPageSettingsController;
use App\Http\Controllers\Admin\EventsPageSettingsController;
use App\Http\Controllers\Admin\HomePageSettingsController;
use App\Http\Controllers\Admin\MediaPageSettingsController;
use App\Http\Controllers\Admin\PageSettingsDashboardController;
use App\Http\Controllers\Admin\PenPageSettingsController;
use App\Http\Controllers\Admin\ProgramPageSettingsController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserAuthPageSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('page-settings', [PageSettingsDashboardController::class, 'index'])->name('page-settings.index');

Route::get('settings', [SettingsController::class, 'index'])->name('settings');
Route::post('settings', [SettingsController::class, 'update']);
Route::post('settings/import', [SettingsController::class, 'import'])->name('settings.import');
Route::get('settings/export', [SettingsController::class, 'export'])->name('settings.export');
Route::post('settings/reset-group', [SettingsController::class, 'resetGroup'])->name('settings.reset-group');
Route::post('settings/reset-all', [SettingsController::class, 'resetAll'])->name('settings.reset-all');

Route::get('seo', [SeoController::class, 'index'])->name('seo');
Route::post('seo', [SeoController::class, 'update'])->name('seo.update');

Route::prefix('pages')->name('pages.')->group(function () {
    Route::get('home', [HomePageSettingsController::class, 'home'])->name('home');
    Route::post('home', [HomePageSettingsController::class, 'updateHome'])->name('home.update');
    Route::post('home/upload-slide', [HomePageSettingsController::class, 'uploadSlide'])->name('home.upload-slide');
    Route::post('home/delete-slide', [HomePageSettingsController::class, 'deleteSlide'])->name('home.delete-slide');
    Route::post('home/reorder-slides', [HomePageSettingsController::class, 'reorderSlides'])->name('home.reorder-slides');

    Route::get('about', [AboutPageSettingsController::class, 'about'])->name('about');
    Route::post('about', [AboutPageSettingsController::class, 'updateAbout'])->name('about.update');
    Route::post('about/upload-slide', [AboutPageSettingsController::class, 'uploadSlide'])->name('about.upload-slide');
    Route::post('about/delete-slide', [AboutPageSettingsController::class, 'deleteSlide'])->name('about.delete-slide');
    Route::post('about/reorder-slides', [AboutPageSettingsController::class, 'reorderSlides'])->name('about.reorder-slides');
    Route::post('about/upload-overview-image', [AboutPageSettingsController::class, 'uploadOverviewImage'])->name('about.upload-overview-image');
    Route::post('about/delete-overview-image', [AboutPageSettingsController::class, 'deleteOverviewImage'])->name('about.delete-overview-image');

    Route::get('programs', [ProgramPageSettingsController::class, 'programs'])->name('programs');
    Route::post('programs', [ProgramPageSettingsController::class, 'updatePrograms'])->name('programs.update');
    Route::post('programs/upload-slide', [ProgramPageSettingsController::class, 'uploadSlide'])->name('programs.upload-slide');
    Route::post('programs/delete-slide', [ProgramPageSettingsController::class, 'deleteSlide'])->name('programs.delete-slide');
    Route::post('programs/reorder-slides', [ProgramPageSettingsController::class, 'reorderSlides'])->name('programs.reorder-slides');

    Route::get('login', [UserAuthPageSettingsController::class, 'login'])->name('login');
    Route::post('login', [UserAuthPageSettingsController::class, 'updateLogin'])->name('login.update');
    Route::post('login/upload-slide', [UserAuthPageSettingsController::class, 'uploadLoginSlide'])->name('login.upload-slide');
    Route::post('login/delete-slide', [UserAuthPageSettingsController::class, 'deleteLoginSlide'])->name('login.delete-slide');
    Route::post('login/reorder-slides', [UserAuthPageSettingsController::class, 'reorderLoginSlides'])->name('login.reorder-slides');

    Route::get('register', [UserAuthPageSettingsController::class, 'register'])->name('register');
    Route::post('register', [UserAuthPageSettingsController::class, 'updateRegister'])->name('register.update');
    Route::post('register/upload-slide', [UserAuthPageSettingsController::class, 'uploadRegisterSlide'])->name('register.upload-slide');
    Route::post('register/delete-slide', [UserAuthPageSettingsController::class, 'deleteRegisterSlide'])->name('register.delete-slide');
    Route::post('register/reorder-slides', [UserAuthPageSettingsController::class, 'reorderRegisterSlides'])->name('register.reorder-slides');

    Route::get('profile', [UserAuthPageSettingsController::class, 'profile'])->name('profile');
    Route::post('profile', [UserAuthPageSettingsController::class, 'updateProfile'])->name('profile.update');
    Route::post('profile/upload-slide', [UserAuthPageSettingsController::class, 'uploadProfileSlide'])->name('profile.upload-slide');
    Route::post('profile/delete-slide', [UserAuthPageSettingsController::class, 'deleteProfileSlide'])->name('profile.delete-slide');
    Route::post('profile/reorder-slides', [UserAuthPageSettingsController::class, 'reorderProfileSlides'])->name('profile.reorder-slides');

    Route::prefix('media')->name('media.')->group(function () {
        $pages = ['blog', 'news', 'gallery', 'resources'];

        foreach ($pages as $p) {
            Route::get($p, [MediaPageSettingsController::class, $p])->name($p);
            Route::post($p, [MediaPageSettingsController::class, 'update'.ucfirst($p)])->name($p.'.update');
            Route::post($p.'/upload-slide', [MediaPageSettingsController::class, 'upload'.ucfirst($p).'Slide'])->name($p.'.upload-slide');
            Route::post($p.'/delete-slide', [MediaPageSettingsController::class, 'delete'.ucfirst($p).'Slide'])->name($p.'.delete-slide');
            Route::post($p.'/reorder-slides', [MediaPageSettingsController::class, 'reorder'.ucfirst($p).'Slides'])->name($p.'.reorder-slides');
        }
    });

    Route::get('contact', [ContactPageSettingsController::class, 'index'])->name('contact');
    Route::post('contact', [ContactPageSettingsController::class, 'update'])->name('contact.update');
    Route::post('contact/upload-slide', [ContactPageSettingsController::class, 'uploadSlide'])->name('contact.upload-slide');
    Route::post('contact/delete-slide', [ContactPageSettingsController::class, 'deleteSlide'])->name('contact.delete-slide');
    Route::post('contact/reorder-slides', [ContactPageSettingsController::class, 'reorderSlides'])->name('contact.reorder-slides');

    Route::get('events', [EventsPageSettingsController::class, 'index'])->name('events');
    Route::post('events', [EventsPageSettingsController::class, 'update'])->name('events.update');
    Route::post('events/upload-slide', [EventsPageSettingsController::class, 'uploadSlide'])->name('events.upload-slide');
    Route::post('events/delete-slide', [EventsPageSettingsController::class, 'deleteSlide'])->name('events.delete-slide');
    Route::post('events/reorder-slides', [EventsPageSettingsController::class, 'reorderSlides'])->name('events.reorder-slides');

    Route::get('books', [BooksPageSettingsController::class, 'index'])->name('books');
    Route::post('books', [BooksPageSettingsController::class, 'update'])->name('books.update');
    Route::post('books/upload-slide', [BooksPageSettingsController::class, 'uploadSlide'])->name('books.upload-slide');
    Route::post('books/delete-slide', [BooksPageSettingsController::class, 'deleteSlide'])->name('books.delete-slide');
    Route::post('books/reorder-slides', [BooksPageSettingsController::class, 'reorderSlides'])->name('books.reorder-slides');

    Route::get('pen', [PenPageSettingsController::class, 'index'])->name('pen');
    Route::post('pen', [PenPageSettingsController::class, 'update'])->name('pen.update');
    Route::post('pen/upload-slide', [PenPageSettingsController::class, 'uploadSlide'])->name('pen.upload-slide');
    Route::post('pen/delete-slide', [PenPageSettingsController::class, 'deleteSlide'])->name('pen.delete-slide');
    Route::post('pen/reorder-slides', [PenPageSettingsController::class, 'reorderSlides'])->name('pen.reorder-slides');
});
