<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SharedController;
use App\Http\Controllers\Creator\DashboardController as CreatorController;
use App\Http\Controllers\Brand\DashboardController as BrandController;
use App\Http\Controllers\Admin\DashboardController as AdminController;
use Illuminate\Support\Facades\Route;

// --- Public Landing Pages ---
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/crafts', [LandingController::class, 'crafts'])->name('crafts');
Route::get('/how-it-works', [LandingController::class, 'howItWorks'])->name('how-it-works');
Route::get('/stories', [LandingController::class, 'stories'])->name('stories');

// --- Auth ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');

// --- Authenticated Routes ---
Route::middleware('auth')->group(function () {

    // Creator Routes
    Route::prefix('creator')->name('creator.')->group(function () {
        Route::get('/dashboard', [CreatorController::class, 'index'])->name('dashboard');
        Route::get('/profile', [CreatorController::class, 'profile'])->name('profile');
        Route::post('/profile', [CreatorController::class, 'updateProfile'])->name('profile.update');
        Route::get('/applications', [CreatorController::class, 'applications'])->name('applications');
        Route::get('/projects', [CreatorController::class, 'projectTracker'])->name('projects');
    });

    // Brand Routes
    Route::prefix('brand')->name('brand.')->group(function () {
        Route::get('/dashboard', [BrandController::class, 'index'])->name('dashboard');
        Route::get('/discover', [BrandController::class, 'discover'])->name('discover');
        Route::get('/campaigns', [SharedController::class, 'campaigns'])->name('campaigns');
        Route::get('/post', [BrandController::class, 'postCampaign'])->name('post');
        Route::post('/post', [BrandController::class, 'storeCampaign'])->name('store');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'manageUsers'])->name('users');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });

    // Shared Routes (role-aware)
    Route::get('/campaigns', [SharedController::class, 'campaigns'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [SharedController::class, 'campaignDetail'])->name('campaigns.show');
    Route::post('/campaigns/{campaign}/apply', [SharedController::class, 'applyToCampaign'])->name('campaigns.apply');
    Route::get('/payments', [SharedController::class, 'payments'])->name('payments');
    Route::get('/messages', [SharedController::class, 'messages'])->name('messages');
    Route::post('/messages/{conversation}/send', [SharedController::class, 'sendMessage'])->name('messages.send');
});
