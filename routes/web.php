<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminController;
use App\Http\Controllers\Admin\KycController;
use App\Http\Controllers\Admin\PayoutRequestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Brand\DashboardController as BrandController;
use App\Http\Controllers\Creator\DashboardController as CreatorController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationPreferenceController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\SharedController;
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

// --- Email verification ---
// The signed link itself proves ownership of the inbox, so it must work on
// any device/browser: it verifies the account from the {id} in the URL and
// signs the person in when they are not already authenticated.
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
});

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
        Route::post('/projects/{campaign}/upload', [CreatorController::class, 'uploadWork'])->middleware('throttle:10,1')->name('projects.upload');
        Route::post('/milestones/{milestone}', [CreatorController::class, 'updateMilestone'])->middleware('throttle:20,1')->name('milestones.update');
        Route::delete('/deliveries/{delivery}', [CreatorController::class, 'deleteDelivery'])->name('deliveries.delete');

        // Creator wallet — withdraw released earnings (₹1,000 minimum).
        Route::get('/payouts', [CreatorController::class, 'payouts'])->name('payouts');
        Route::post('/payouts', [CreatorController::class, 'requestPayout'])->middleware('verified')->name('payouts.store');
        Route::post('/payouts/method', [CreatorController::class, 'updatePayoutMethod'])->name('payouts.method');
        Route::post('/payouts/{payoutRequest}/cancel', [CreatorController::class, 'cancelPayout'])->name('payouts.cancel');
        Route::get('/payouts/{payoutRequest}/receipt', [InvoiceController::class, 'receipt'])->name('payouts.receipt');
    });

    // Brand Routes
    Route::prefix('brand')->name('brand.')->group(function () {
        Route::get('/dashboard', [BrandController::class, 'index'])->name('dashboard');
        Route::get('/profile', [BrandController::class, 'profile'])->name('profile');
        Route::post('/profile', [BrandController::class, 'updateProfile'])->name('profile.update');
        Route::get('/applicants', [BrandController::class, 'applicants'])->name('applicants');
        Route::get('/discover', [BrandController::class, 'discover'])->name('discover');
        Route::get('/campaigns', [SharedController::class, 'campaigns'])->name('campaigns');
        Route::get('/post', [BrandController::class, 'postCampaign'])->middleware('verified')->name('post');
        Route::post('/post', [BrandController::class, 'storeCampaign'])->middleware('verified')->name('store');
        Route::post('/applications/{application}', [BrandController::class, 'updateApplication'])->name('applications.update');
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

        // The platform checked this creator's UPI/bank details before paying.
        Route::post('/users/{user}/verify-payout', [PayoutRequestController::class, 'verifyDetails'])->middleware('admin.can:payouts')->name('users.verify-payout');

        Route::get('/reports', [AdminController::class, 'reports'])->middleware('admin.can:reports')->name('reports');
        // The per-person list now lives on the one report page.
        Route::redirect('/reports/users', '/admin/reports')->middleware('admin.can:reports');
        Route::get('/reports/users/{user}', [AdminController::class, 'individualReport'])->middleware('admin.can:reports')->name('reports.user');
        Route::get('/settings', [AdminController::class, 'settings'])->middleware('admin.can:settings')->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->middleware('admin.can:settings')->name('settings.update');
        Route::post('/settings/test-mail', [AdminController::class, 'testMail'])->middleware('admin.can:settings')->name('settings.test-mail');

        // Crafts/categories shown in the post-kaam picker and public pages.
        Route::get('/categories', [CategoryController::class, 'index'])->middleware('admin.can:categories')->name('categories');
        Route::post('/categories', [CategoryController::class, 'store'])->middleware('admin.can:categories')->name('categories.store');
        Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->middleware('admin.can:categories')->name('categories.toggle');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('admin.can:categories')->name('categories.destroy');

        // Check creator bank/UPI details before the first transfer.
        Route::get('/kyc', [KycController::class, 'index'])->middleware('admin.can:kyc')->name('kyc');
        Route::post('/kyc/{user}', [KycController::class, 'update'])->middleware('admin.can:kyc')->name('kyc.update');

        // Money desk: escrow releases and creator withdrawals in one place.
        Route::get('/payouts', [PayoutRequestController::class, 'index'])->middleware('admin.can:payouts')->name('payouts');
        Route::get('/payout-requests', fn () => redirect()->route('admin.payouts'))->middleware('admin.can:payouts')->name('payout-requests');

        // The brand approved the work; the platform releases escrow to the creator.
        Route::post('/payments/{payment}/release', [PayoutRequestController::class, 'release'])->middleware('admin.can:payouts')->name('payments.release');

        // Pay an escrow-held payment to the creator from the platform fund.
        Route::post('/payments/{payment}/pay-creator', [PayoutRequestController::class, 'payCreator'])->middleware('admin.can:payouts')->name('payments.pay-creator');

        // Creator withdrawal requests (₹1,000 minimum).
        Route::post('/payout-requests/{payoutRequest}/approve', [PayoutRequestController::class, 'approve'])->middleware('admin.can:payouts')->name('payout-requests.approve');
        Route::post('/payout-requests/{payoutRequest}/paid', [PayoutRequestController::class, 'markPaid'])->middleware('admin.can:payouts')->name('payout-requests.paid');
        Route::post('/payout-requests/{payoutRequest}/reject', [PayoutRequestController::class, 'reject'])->middleware('admin.can:payouts')->name('payout-requests.reject');
    });

    // Shared Routes (role-aware)
    Route::get('/campaigns', [SharedController::class, 'campaigns'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [SharedController::class, 'campaignDetail'])->name('campaigns.show');
    Route::get('/creators/{user}', [SharedController::class, 'creatorProfile'])->name('creators.show');
    Route::post('/campaigns/{campaign}/apply', [SharedController::class, 'applyToCampaign'])->middleware(['throttle:10,1', 'verified'])->name('campaigns.apply');
    Route::get('/payments', [SharedController::class, 'payments'])->name('payments');
    Route::get('/payments/{payment}/invoice', [InvoiceController::class, 'invoice'])->name('payments.invoice');
    // Private work files, streamed only to the people the policy allows.
    Route::get('/downloads/deliveries/{delivery}', [DownloadController::class, 'delivery'])
        ->middleware('throttle:60,1')->name('downloads.delivery');
    Route::get('/downloads/milestones/{milestone}', [DownloadController::class, 'milestone'])
        ->middleware('throttle:60,1')->name('downloads.milestone');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::post('/messages/with/{user}', [MessageController::class, 'start'])->middleware('throttle:20,1')->name('messages.start');
    Route::post('/messages/{conversation}/send', [MessageController::class, 'send'])->middleware('throttle:30,1')->name('messages.send');

    // Account data export and closure.
    Route::get('/account/export', [AccountController::class, 'export'])->name('account.export');
    Route::delete('/account', [AccountController::class, 'destroy'])->name('account.destroy');

    // Razorpay Payments
    Route::get('/campaigns/{campaign}/pay', [PaymentController::class, 'createOrder'])->middleware('verified')->name('payments.order');

    // Collect the balance after a creator's higher proposed rate is accepted.
    Route::get('/campaigns/{campaign}/topup', [PaymentController::class, 'createTopUpOrder'])->middleware('verified')->name('payments.topup');
    Route::post('/payments/verify', [PaymentController::class, 'verify'])->name('payments.verify');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'page'])->name('notifications');
    Route::get('/settings/notifications', [NotificationPreferenceController::class, 'edit'])->name('notifications.settings');
    Route::post('/settings/notifications', [NotificationPreferenceController::class, 'update'])->name('notifications.settings.update');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAllPage'])->name('notifications.readAll');
    Route::post('/notifications/bulk', [NotificationController::class, 'bulk'])->name('notifications.bulk');
    Route::post('/settings/push-subscription', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
    Route::delete('/settings/push-subscription', [PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');
    Route::post('/notifications/{notification}/open', [NotificationController::class, 'openPage'])->name('notifications.open');
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markReadPage'])->name('notifications.read');
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('api.notifications');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('api.notifications.unread');
    Route::post('/api/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('api.notifications.read');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('api.notifications.readAll');
    Route::delete('/api/notifications/{notification}', [NotificationController::class, 'destroy'])->name('api.notifications.delete');

});
