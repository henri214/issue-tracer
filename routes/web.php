<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::resource('projects', ProjectController::class);

    Route::resource('issues', IssueController::class);

    Route::resource('tags', TagController::class);

    Route::post(
        '/issues/{issue}/tags',
        [TagController::class, 'attach']
    );

    Route::delete(
        '/issues/{issue}/tags/{tag}',
        [TagController::class, 'detach']
    );
    Route::get('/issues-search', [IssueController::class, 'search'])
        ->name('issues.search');
});

Route::prefix('issues/{issue}')->group(function () {
    Route::get('/comments', [CommentController::class, 'index']);
    Route::post('/comments', [CommentController::class, 'store']);
});

require __DIR__ . '/auth.php';
