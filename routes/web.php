<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// Rute publik
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/education', [PortfolioController::class, 'education'])->name('education');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/projects-all', [PortfolioController::class, 'projects'])->name('projects.index');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('projects.show');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/post', [PostController::class, 'index'])->name('post.index');

// Gallery
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('gallery', GalleryController::class)->except(['index', 'show']);
});

// Rute terproteksi
Route::prefix('post')->name('post.')->middleware('auth')->group(function () {
    // Dashboard
    Route::resource('dashboard', DashboardController::class)->only(['index']);

    // Profil
    Route::get('/profile-saya', function () {
        return view('post.profile-saya');
    })->name('profile');

    // Pesan kontak
    Route::resource('contacts', ContactAdminController::class)->only(['index', 'show', 'destroy']);

    // Project (admin)
    Route::middleware('admin')->group(function () {
        // Trash
        Route::get('projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
        Route::post('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::delete('projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.force-delete');

        Route::resource('projects', ProjectController::class);

        // Gallery project
        Route::post('projects/{project}/gallery', [ProjectGalleryController::class, 'store'])->name('projects.gallery.store');
        Route::put('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])->name('projects.gallery.update');
        Route::delete('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.gallery.destroy');

        // Master data
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('skills', SkillController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('experiences', ExperienceController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('educations', EducationController::class)->only(['index', 'store', 'update', 'destroy']);

        // Cache dan queue
        Route::post('cache/clear', [DashboardController::class, 'clearCache'])->name('cache.clear');
        Route::post('queue/retry', [DashboardController::class, 'retryFailedJobs'])->name('queue.retry');
        Route::post('queue/flush', [DashboardController::class, 'flushFailedJobs'])->name('queue.flush');
    });
});

// Alias route project
Route::prefix('post')->middleware(['auth', 'admin'])->group(function () {
    Route::get('projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
    Route::post('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::delete('projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.force-delete');

    Route::resource('projects', ProjectController::class)->names([
        'index' => 'projects.admin.index',
        'create' => 'projects.create',
        'store' => 'projects.store',
        'show' => 'projects.admin.show',
        'edit' => 'projects.edit',
        'update' => 'projects.update',
        'destroy' => 'projects.destroy',
    ]);
});

// Redirect dashboard
Route::get('/dashboard', function () {
    return redirect()->route('post.dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
