<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\ProjectController;
use App\Http\Controllers\Public\TestimonialController;
use App\Http\Controllers\Public\TeamController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Admin\ProjectAdminController;
use App\Http\Controllers\Admin\TestimonialAdminController;
use App\Http\Controllers\Admin\TeamMemberAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\TagAdminController;
use App\Http\Controllers\Admin\MediaAdminController;
use App\Http\Controllers\Admin\ContactMessageAdminController;
use App\Http\Controllers\Admin\CommentAdminController;
use App\Http\Controllers\Admin\SettingsAdminController;
use App\Http\Controllers\Admin\SeoAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\ActivityLogController;

// ============================================================
// PUBLIC ROUTES
// ============================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{category}', [PostController::class, 'byCategory'])->name('blog.category');
Route::get('/blog/tag/{tag}', [PostController::class, 'byTag'])->name('blog.tag');
Route::get('/blog/search', [PostController::class, 'search'])->name('blog.search');
Route::get('/blog/{post}', [PostController::class, 'show'])->name('blog.show');
Route::post('/blog/{post}/comments', [PostController::class, 'storeComment'])
    ->name('blog.comments.store')
    ->middleware('throttle:5,1');

Route::get('/about', [TeamController::class, 'about'])->name('about');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')
    ->middleware('throttle:3,5');

// ============================================================
// ADMIN ROUTES
// ============================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'admin.active'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Posts
        Route::resource('posts', PostAdminController::class);
        Route::patch('posts/{post}/publish',   [PostAdminController::class, 'publish'])->name('posts.publish');
        Route::patch('posts/{post}/unpublish', [PostAdminController::class, 'unpublish'])->name('posts.unpublish');

        // Services
        Route::resource('services', ServiceAdminController::class);
        Route::patch('services/reorder', [ServiceAdminController::class, 'reorder'])->name('services.reorder');

        // Projects
        Route::resource('projects', ProjectAdminController::class);

        // Testimonials
        Route::resource('testimonials', TestimonialAdminController::class);
        Route::patch('testimonials/reorder', [TestimonialAdminController::class, 'reorder'])->name('testimonials.reorder');

        // Team
        Route::resource('team', TeamMemberAdminController::class);
        Route::patch('team/reorder', [TeamMemberAdminController::class, 'reorder'])->name('team.reorder');

        // Categories & Tags
        Route::resource('categories', CategoryAdminController::class);
        Route::resource('tags', TagAdminController::class);

        // Media
        Route::get('media',            [MediaAdminController::class, 'index'])->name('media.index');
        Route::post('media/upload',    [MediaAdminController::class, 'upload'])->name('media.upload');
        Route::delete('media/{media}', [MediaAdminController::class, 'destroy'])->name('media.destroy');
        Route::patch('media/{media}',  [MediaAdminController::class, 'update'])->name('media.update');

        // Messages
        Route::get('messages',                        [ContactMessageAdminController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}',              [ContactMessageAdminController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}/read',       [ContactMessageAdminController::class, 'markRead'])->name('messages.read');
        Route::patch('messages/{message}/spam',       [ContactMessageAdminController::class, 'markSpam'])->name('messages.spam');
        Route::delete('messages/{message}',           [ContactMessageAdminController::class, 'destroy'])->name('messages.destroy');

        // Comments
        Route::get('comments',                        [CommentAdminController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}/approve',    [CommentAdminController::class, 'approve'])->name('comments.approve');
        Route::patch('comments/{comment}/spam',       [CommentAdminController::class, 'spam'])->name('comments.spam');
        Route::delete('comments/{comment}',           [CommentAdminController::class, 'destroy'])->name('comments.destroy');

        // Users (Super Admin only)
        Route::resource('users', UserAdminController::class)->middleware('role:super-admin');

        // Settings
        Route::get('settings',         [SettingsAdminController::class, 'index'])->name('settings.index');
        Route::post('settings',        [SettingsAdminController::class, 'update'])->name('settings.update');
        Route::get('settings/{group}', [SettingsAdminController::class, 'group'])->name('settings.group');

        // SEO
        Route::get('seo',              [SeoAdminController::class, 'index'])->name('seo.index');
        Route::post('seo',             [SeoAdminController::class, 'update'])->name('seo.update');

        // Activity Log
        Route::get('activity',         [ActivityLogController::class, 'index'])->name('activity.index');
        Route::get('activity/{log}',   [ActivityLogController::class, 'show'])->name('activity.show');
    });

// Auth routes (Breeze)
require __DIR__.'/auth.php';



