<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// --- Public Routes ---
Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/media/free', [MediaController::class, 'free'])->name('media.free');
Route::post('/media/view/{id}', [MediaController::class, 'recordView'])->name('media.recordView');
Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
Route::get('/members', [MemberController::class, 'index'])->name('members.index');

// --- M-Pesa Callback (no auth, CSRF exempt) ---
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');

// --- Auth Routes (Laravel Breeze) ---
Route::middleware('guest')->group(function () {
    Route::get('register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);

    Route::get('login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [App\Http\Controllers\Auth\EmailVerificationPromptController::class, '__invoke'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [App\Http\Controllers\Auth\VerifyEmailController::class, '__invoke'])->middleware('signed')->name('verification.verify');
    Route::post('email/verification-notification', [App\Http\Controllers\Auth\EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');

    Route::get('confirm-password', [App\Http\Controllers\Auth\ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [App\Http\Controllers\Auth\ConfirmablePasswordController::class, 'store']);

    Route::put('password', [App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// --- Authenticated Routes ---
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Images
    Route::post('/dashboard/upload', [DashboardController::class, 'uploadImage'])->name('dashboard.upload');
    Route::delete('/dashboard/image/{image}', [DashboardController::class, 'deleteImage'])->name('dashboard.image.delete');

    // Videos
    Route::post('/dashboard/video/upload', [DashboardController::class, 'uploadVideo'])->name('dashboard.video.upload');
    Route::delete('/dashboard/video/{video}', [DashboardController::class, 'deleteVideo'])->name('dashboard.video.delete');

    // Stories (from dashboard)
    Route::post('/dashboard/stories', [DashboardController::class, 'storeStory'])->name('dashboard.stories.store');

    // Services
    Route::post('/dashboard/services', [DashboardController::class, 'storeService'])->name('dashboard.services.store');
    Route::put('/dashboard/services/{service}', [DashboardController::class, 'updateService'])->name('dashboard.services.update');
    Route::delete('/dashboard/services/{service}', [DashboardController::class, 'deleteService'])->name('dashboard.services.delete');

    // Location
    Route::post('/dashboard/location', [DashboardController::class, 'updateLocation'])->name('dashboard.location.update');

    // Stories (public listing + store)
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');

    // M-Pesa Subscription
    Route::get('/subscribe', [MpesaController::class, 'showSubscribe'])->name('subscribe');
    Route::post('/mpesa/stk-push', [MpesaController::class, 'stkPush'])->name('mpesa.stkpush');
    Route::get('/mpesa/status/{checkoutRequestId}', [MpesaController::class, 'checkStatus'])->name('mpesa.checkStatus');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Admin Routes ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/subscription/{subscription}/update', [AdminController::class, 'updateStatus'])->name('subscription.update');
    Route::post('/subscription/{subscription}/extend', [AdminController::class, 'extendSubscription'])->name('subscription.extend');
    Route::post('/user/{user}/toggle-visibility', [AdminController::class, 'toggleProfileVisibility'])->name('user.toggle-visibility');
    Route::delete('/user/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');
    Route::post('/user/{user}/activate', [AdminController::class, 'activateSubscription'])->name('user.activate');
});