<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/users/{user}', [UserProfileController::class, 'show'])->middleware(['auth'])->name('users.show');
Route::get('/search', [SearchController::class, 'index'])->middleware(['auth'])->name('search.index');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->middleware(['auth'])->name('leaderboard.index');

Route::middleware(['auth'])->prefix('connections')->name('connections.')->group(function () {
    Route::get('/', [ConnectionController::class, 'index'])->name('index');
    Route::post('/{user}', [ConnectionController::class, 'store'])->name('store');
    Route::patch('/{connection}', [ConnectionController::class, 'update'])->name('update');
    Route::delete('/{connection}', [ConnectionController::class, 'destroy'])->name('destroy');
});

Route::resource('groups', GroupController::class)->only(['index', 'create', 'store', 'show'])->middleware(['auth']);
Route::post('/groups/{group}/join', [GroupController::class, 'join'])->middleware(['auth'])->name('groups.join');
Route::delete('/groups/{group}/leave', [GroupController::class, 'leave'])->middleware(['auth'])->name('groups.leave');

Route::resource('posts', PostController::class)->only(['store', 'edit', 'update', 'destroy'])->middleware(['auth']);
Route::post('/posts/{post}/like', [PostController::class, 'like'])->middleware(['auth'])->name('posts.like');
Route::delete('/posts/{post}/unlike', [PostController::class, 'unlike'])->middleware(['auth'])->name('posts.unlike');
Route::post('/posts/{post}/comments', [PostController::class, 'storeComment'])->middleware(['auth'])->name('posts.comments.store');
Route::delete('/comments/{comment}', [PostController::class, 'destroyComment'])->middleware(['auth'])->name('comments.destroy');

Route::middleware(['auth'])->prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/{conversation}', [MessageController::class, 'index'])->name('show');
    Route::post('/users/{user}', [MessageController::class, 'startConversation'])->name('start');
    Route::post('/{conversation}', [MessageController::class, 'store'])->name('store');
    Route::get('/{conversation}/json', [MessageController::class, 'fetch'])->name('fetch');
});

Route::resource('jobs', JobListingController::class)->only(['index', 'show', 'create', 'store'])->middleware(['auth']);
Route::post('/jobs/{job_listing}/apply', [JobApplicationController::class, 'store'])->middleware(['auth'])->name('jobs.apply');

Route::resource('events', EventController::class)->only(['index', 'show', 'create', 'store'])->middleware(['auth']);
Route::post('/events/{event}/rsvp', [EventController::class, 'rsvp'])->middleware(['auth'])->name('events.rsvp');
Route::delete('/events/{event}/rsvp', [EventController::class, 'cancelRsvp'])->middleware(['auth'])->name('events.cancelRsvp');

Route::resource('resources', ResourceController::class)->only(['index', 'create', 'store'])->middleware(['auth']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/users/{user}/approve', [AdminDashboardController::class, 'approve'])->name('users.approve');
    Route::post('/users/{user}/reject', [AdminDashboardController::class, 'reject'])->name('users.reject');
    Route::post('/posts/{post}/approve', [AdminDashboardController::class, 'approvePost'])->name('posts.approve');
    Route::delete('/posts/{post}', [AdminDashboardController::class, 'deletePost'])->name('posts.delete');
    Route::post('/comments/{comment}/approve', [AdminDashboardController::class, 'approveComment'])->name('comments.approve');
    Route::delete('/comments/{comment}', [AdminDashboardController::class, 'deleteComment'])->name('comments.delete');
});

require __DIR__.'/auth.php';
