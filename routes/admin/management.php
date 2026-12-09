<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('contacts')->name('contacts.')->group(function () {
    Route::get('/', [AdminContactController::class, 'index'])->name('index');
    Route::post('/bulk/mark-read', [AdminContactController::class, 'bulkMarkRead'])->name('bulk-mark-read');
    Route::post('/bulk/mark-unread', [AdminContactController::class, 'bulkMarkUnread'])->name('bulk-mark-unread');
    Route::post('/bulk/mark-replied', [AdminContactController::class, 'bulkMarkReplied'])->name('bulk-mark-replied');
    Route::post('/bulk/archive', [AdminContactController::class, 'bulkArchive'])->name('bulk-archive');
    Route::post('/bulk/delete', [AdminContactController::class, 'bulkDelete'])->name('bulk-delete');
    Route::get('/{contact}', [AdminContactController::class, 'show'])->name('show');
    Route::post('/{contact}/mark-read', [AdminContactController::class, 'markAsRead'])->name('mark-read');
    Route::post('/{contact}/mark-unread', [AdminContactController::class, 'markAsUnread'])->name('mark-unread');
    Route::post('/{contact}/mark-replied', [AdminContactController::class, 'markAsReplied'])->name('mark-replied');
    Route::delete('/{contact}', [AdminContactController::class, 'destroy'])->name('destroy');
});

Route::prefix('newsletter')->name('newsletter.')->group(function () {
    Route::get('/', [AdminNewsletterController::class, 'index'])->name('index');
    Route::get('/export/csv', [AdminNewsletterController::class, 'exportCsv'])->name('export-csv');
    Route::get('/export/json', [AdminNewsletterController::class, 'exportJson'])->name('export-json');
    Route::post('/bulk/subscribe', [AdminNewsletterController::class, 'bulkSubscribe'])->name('bulk-subscribe');
    Route::post('/bulk/unsubscribe', [AdminNewsletterController::class, 'bulkUnsubscribe'])->name('bulk-unsubscribe');
    Route::post('/bulk/delete', [AdminNewsletterController::class, 'bulkDelete'])->name('bulk-delete');
    Route::get('/{newsletter}', [AdminNewsletterController::class, 'show'])->name('show');
    Route::post('/{newsletter}/subscribe', [AdminNewsletterController::class, 'subscribe'])->name('subscribe');
    Route::post('/{newsletter}/unsubscribe', [AdminNewsletterController::class, 'unsubscribe'])->name('unsubscribe');
    Route::delete('/{newsletter}', [AdminNewsletterController::class, 'destroy'])->name('destroy');
});

Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::get('/{user}', [UserController::class, 'show'])->name('show');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    Route::post('/{user}/verify', [UserController::class, 'verify'])->name('verify');
    Route::post('/bulk/delete', [UserController::class, 'bulkDelete'])->name('bulk-delete');
});

Route::prefix('admins')->name('admins.')->group(function () {
    Route::get('/', [AdminManagementController::class, 'index'])->name('index');
    Route::get('/create', [AdminManagementController::class, 'create'])->name('create');
    Route::post('/', [AdminManagementController::class, 'store'])->name('store');
    Route::get('/{admin}/edit', [AdminManagementController::class, 'edit'])->name('edit');
    Route::put('/{admin}', [AdminManagementController::class, 'update'])->name('update');
    Route::delete('/{admin}', [AdminManagementController::class, 'destroy'])->name('destroy');
});

Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
    Route::get('/', [ActivityLogController::class, 'index'])->name('index');
    Route::get('/{activityLog}', [ActivityLogController::class, 'show'])->name('show');
    Route::post('/export-csv', [ActivityLogController::class, 'exportCsv'])->name('export-csv');
    Route::post('/export-json', [ActivityLogController::class, 'exportJson'])->name('export-json');
});
