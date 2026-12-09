<?php

use App\Http\Controllers\AdminFileController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\ExternalLinksController;
use App\Http\Controllers\TouchFixturesController;
use App\Http\Controllers\UnionFixturesController;
use Filament\Http\Middleware\Authenticate;

Route::get('/', fn () => view('welcome'))->name('home');

Route::get('/about-us', fn () => view('about-us'))->name('about-us');
Route::get('/committee', CommitteeController::class)->name('committee');
Route::get('/external-links', ExternalLinksController::class)->name('external-links');

Route::prefix('/blog')->name('blog.')->group(function () {
    Route::get('/', [BlogPostController::class, 'index'])->name('index');
    Route::get('/{blog_post:slug}', [BlogPostController::class, 'show'])->name('show');
});

Route::prefix('/touch-rugby')->name('touch-rugby.')->group(function () {
    Route::get('/training-sessions', fn () => view('training-sessions'))->name('training-sessions');

    Route::prefix('/fixtures')->name('fixtures.')->group(function () {
        Route::get('/', [TouchFixturesController::class, 'index'])->name('index');
        Route::get('/{fixture}', [TouchFixturesController::class, 'show'])->name('show');
    });
});

Route::prefix('/rugby-union')->name('rugby-union.')->group(function () {
    Route::get('/training-sessions', fn () => view('training-sessions'))->name('training-sessions');

    Route::prefix('/fixtures')->name('fixtures.')->group(function () {
        Route::get('/', [UnionFixturesController::class, 'index'])->name('index');
        Route::get('/{fixture}', [UnionFixturesController::class, 'show'])->name('show');
    });
});

Route::get('/admin/files/view/{path}', AdminFileController::class)
    ->where('path', '.*')
    ->middleware(Authenticate::class)
    ->name('admin.files.show');
