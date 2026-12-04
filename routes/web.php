<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\SharedController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Creator\DashboardController as CreatorController;
use App\Http\Controllers\Brand\DashboardController as BrandController;
use App\Http\Controllers\Admin\DashboardController as AdminController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PayoutRequestController;
use Illuminate\Support\Facades\Route;

// --- Public Landing Pages ---
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/crafts', [LandingController::class, 'crafts'])->name('crafts');
Route::get('/how-it-works', [LandingController::class, 'howItWorks'])->name('how-it-works');
Route::get('/stories', [LandingController::class, 'stories'])->name('stories');
Route::get('/terms', [LandingController::class, 'terms'])->name('terms');
Route::get('/privacy', [LandingController::class, 'privacy'])->name('privacy');
Route::get('/credits', [LandingController::class, 'credits'])->name('credits');

// --- Auth (throttled to prevent brute force) ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Password Reset ---
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('guest')->middleware('throttle:3,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('guest')->middleware('throttle:5,1')->name('password.update');

// --- Razorpay Webhook (server-to-server, signature verified) ---
Route::post('/razorpay/webhook', [PaymentController::class, 'webhook'])->name('razorpay.webhook');

// --- Authenticated Routes ---
Route::middleware('auth')->group(function () {

    // Creator Routes
    Route::prefix('creator')->name('creator.')->group(function () {
        Route::get('/dashboard', [CreatorController::class, 'index'])->name('dashboard');

        Route::get('/profile', [CreatorController::class, 'profile'])->name('profile');
        Route::post('/profile', [CreatorController::class, 'updateProfile'])->name('profile.update');
        Route::get('/applications', [CreatorController::class, 'applications'])->name('applications');
        Route::get('/projects', [CreatorController::class, 'projectTracker'])->name('projects');
        Route::post('/projects/{campaign}/upload', [CreatorController::class, 'uploadWork'])->name('projects.upload');
        Route::post('/milestones/{milestone}', [CreatorController::class, 'updateMilestone'])->name('milestones.update');
        Route::delete('/deliveries/{delivery}', [CreatorController::class, 'deleteDelivery'])->name('deliveries.delete');

        // Creator wallet — withdraw released earnings (₹1,000 minimum).
        Route::get('/payouts', [CreatorController::class, 'payouts'])->name('payouts');
        Route::post('/payouts', [CreatorController::class, 'requestPayout'])->name('payouts.store');
    });

    // Brand Routes
    Route::prefix('brand')->name('brand.')->group(function () {
        Route::get('/dashboard', [BrandController::class, 'index'])->name('dashboard');
        Route::get('/profile', [BrandController::class, 'profile'])->name('profile');
        Route::post('/profile', [BrandController::class, 'updateProfile'])->name('profile.update');
        Route::get('/applicants', [BrandController::class, 'applicants'])->name('applicants');
        Route::get('/discover', [BrandController::class, 'discover'])->name('discover');
        Route::get('/campaigns', [SharedController::class, 'campaigns'])->name('campaigns');
        Route::get('/post', [BrandController::class, 'postCampaign'])->name('post');
        Route::post('/post', [BrandController::class, 'storeCampaign'])->name('store');
        Route::post('/applications/{application}', [BrandController::class, 'updateApplication'])->name('applications.update');
        Route::get('/work', [BrandController::class, 'receivedWork'])->name('work');
        Route::get('/campaign/{campaign}/milestones', [BrandController::class, 'milestones'])->name('milestones');
        Route::post('/milestones', [BrandController::class, 'addMilestone'])->name('milestones.store');
        Route::post('/milestones/{milestone}/review', [BrandController::class, 'reviewMilestone'])->name('milestones.review');
        Route::delete('/milestones/{milestone}', [BrandController::class, 'deleteMilestone'])->name('milestones.delete');

        // Project deadline management.
        Route::post('/campaigns/{campaign}/deadline', [BrandController::class, 'extendDeadline'])->name('campaigns.deadline');

        // Brand signs off on the finished work so the platform can pay out.
        Route::post('/campaigns/{campaign}/approve-work', [PaymentController::class, 'approveWork'])->name('campaigns.approve-work');

        // Brand reviews the creator once the work is approved.
        Route::post('/campaigns/{campaign}/review', [BrandController::class, 'storeReview'])->name('campaigns.review');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->middleware('admin.can:dashboard')->name('dashboard');

        Route::get('/users', [AdminController::class, 'manageUsers'])->middleware('admin.can:users')->name('users');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->middleware('admin.can:users')->name('users.toggle');

        // Full creator/brand dossiers for the platform team.
        Route::get('/users/{user}', [UserController::class, 'show'])->middleware('admin.can:user-details')->name('users.show');

        // Only a super admin can decide who is an admin and what they can open.
        Route::post('/users/{user}/promote', [UserController::class, 'promote'])->name('users.promote');
        Route::post('/users/{user}/admin-role', [UserController::class, 'updateAdminRole'])->name('users.admin-role');

        // Pick exactly which admin pages one admin can open.
        Route::get('/users/{user}/access', [UserController::class, 'access'])->name('users.access');
        Route::post('/users/{user}/access', [UserController::class, 'updateAccess'])->name('users.access.update');
        Route::post('/users/{user}/demote', [UserController::class, 'demote'])->name('users.demote');

        Route::get('/reports', [AdminController::class, 'reports'])->middleware('admin.can:reports')->name('reports');
        Route::get('/reports/users', [AdminController::class, 'individualReports'])->middleware('admin.can:reports')->name('reports.users');
        Route::get('/reports/users/{user}', [AdminController::class, 'individualReport'])->middleware('admin.can:reports')->name('reports.user');
        Route::get('/settings', [AdminController::class, 'settings'])->middleware('admin.can:settings')->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->middleware('admin.can:settings')->name('settings.update');

        // Crafts/categories shown in the post-kaam picker and public pages.
        Route::get('/categories', [CategoryController::class, 'index'])->middleware('admin.can:categories')->name('categories');
        Route::post('/categories', [CategoryController::class, 'store'])->middleware('admin.can:categories')->name('categories.store');
        Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->middleware('admin.can:categories')->name('categories.toggle');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('admin.can:categories')->name('categories.destroy');

        // Escrow payout queue — the platform releases money to creators.
        Route::get('/payouts', [PayoutController::class, 'index'])->middleware('admin.can:payouts')->name('payouts');
        Route::post('/payments/{payment}/release', [PayoutController::class, 'release'])->middleware('admin.can:payouts')->name('payments.release');

        // Creator withdrawal requests (₹1,000 minimum).
        Route::get('/payout-requests', [PayoutRequestController::class, 'index'])->middleware('admin.can:payout-requests')->name('payout-requests');
        Route::post('/payout-requests/{payoutRequest}/approve', [PayoutRequestController::class, 'approve'])->middleware('admin.can:payout-requests')->name('payout-requests.approve');
        Route::post('/payout-requests/{payoutRequest}/paid', [PayoutRequestController::class, 'markPaid'])->middleware('admin.can:payout-requests')->name('payout-requests.paid');
        Route::post('/payout-requests/{payoutRequest}/reject', [PayoutRequestController::class, 'reject'])->middleware('admin.can:payout-requests')->name('payout-requests.reject');
    });

    // Shared Routes (role-aware)
    Route::get('/campaigns', [SharedController::class, 'campaigns'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [SharedController::class, 'campaignDetail'])->name('campaigns.show');
    Route::get('/creators/{user}', [SharedController::class, 'creatorProfile'])->name('creators.show');
    Route::post('/campaigns/{campaign}/apply', [SharedController::class, 'applyToCampaign'])->name('campaigns.apply');
    Route::get('/payments', [SharedController::class, 'payments'])->name('payments');

    // Razorpay Payments
    Route::get('/campaigns/{campaign}/pay', [PaymentController::class, 'createOrder'])->name('payments.order');

    // Collect the balance after a creator's higher proposed rate is accepted.
    Route::get('/campaigns/{campaign}/topup', [PaymentController::class, 'createTopUpOrder'])->name('payments.topup');
    Route::post('/payments/verify', [PaymentController::class, 'verify'])->name('payments.verify');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'page'])->name('notifications');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAllPage'])->name('notifications.readAll');
    Route::post('/notifications/{notification}/open', [NotificationController::class, 'openPage'])->name('notifications.open');
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markReadPage'])->name('notifications.read');
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('api.notifications');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('api.notifications.unread');
    Route::post('/api/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('api.notifications.read');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('api.notifications.readAll');
    Route::delete('/api/notifications/{notification}', [NotificationController::class, 'destroy'])->name('api.notifications.delete');

});
