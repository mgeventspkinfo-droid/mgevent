<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// About Page
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Services
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/corporate-events', function () {
        return view('services.corporate');
    })->name('corporate');

    Route::get('/wedding-planning', function () {
        return view('services.wedding');
    })->name('wedding');

    Route::get('/catering-services', function () {
        return view('services.catering');
    })->name('catering');

    Route::get('/social-events', function () {
        return view('services.social');
    })->name('social');

    Route::get('/{slug}', [App\Http\Controllers\HomeController::class, 'showService'])->name('show');
});

// Portfolio
Route::get('/portfolio', [App\Http\Controllers\HomeController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [App\Http\Controllers\HomeController::class, 'showProject'])->name('portfolio.show');

// Blog
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog');
Route::get('/blog/category/{slug}', [App\Http\Controllers\BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Get Quote
Route::get('/get-quote', function () {
    return view('quote');
})->name('quote');

// Admin Routes
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;

// Default login route (redirects to admin login)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

Route::prefix('admin')->group(function () {
    Route::redirect('/', '/admin/login');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::resource('services', App\Http\Controllers\Admin\ServiceController::class)->names('admin.services');
        Route::resource('projects', App\Http\Controllers\Admin\ProjectController::class)->names('admin.projects');
        Route::resource('videos', App\Http\Controllers\Admin\VideoController::class)->names('admin.videos');
        Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class)->names('admin.testimonials');
        Route::resource('cities', App\Http\Controllers\Admin\CityController::class)->names('admin.cities');
        Route::resource('team_members', App\Http\Controllers\Admin\TeamMemberController::class)->names('admin.team_members');
        Route::resource('blog_categories', App\Http\Controllers\Admin\BlogCategoryController::class)->names('admin.blog_categories');
        Route::resource('blog_posts', App\Http\Controllers\Admin\BlogPostController::class)->names('admin.blog_posts');
        Route::resource('packages', App\Http\Controllers\Admin\PackageController::class)->names('admin.packages');
        Route::post('/packages/{package}/toggle', [App\Http\Controllers\Admin\PackageController::class, 'toggleStatus'])->name('admin.packages.toggle');


        // Settings
        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
    });
});
