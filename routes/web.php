<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\ApplicationMessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\RentalApplicationController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ListingController as OwnerListingController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureOwner;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::view('/about', 'about')->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Renter applications
    Route::get('/my-applications', [RentalApplicationController::class, 'mine'])->name('renter.applications');
    Route::post('/listings/{listing}/applications', [RentalApplicationController::class, 'store'])->name('applications.store');

    // Application messaging (renter and listing owner)
    Route::get('/applications/{application}/messages', [ApplicationMessageController::class, 'show'])
        ->name('messages.show');

    Route::post('/applications/{application}/messages', [ApplicationMessageController::class, 'store'])
        ->name('messages.store');

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('listings', AdminListingController::class)
            ->except(['index', 'show', 'create', 'store']);
    });

    // Landlord routes
    Route::prefix('owner')->name('owner.')->middleware(EnsureOwner::class)->group(function () {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/messages', [ApplicationMessageController::class, 'ownerIndex'])
            ->name('messages.index');

        Route::resource('listings', OwnerListingController::class)
            ->except(['index', 'show']);

        Route::patch('/applications/{application}', [RentalApplicationController::class, 'updateStatus'])
            ->name('applications.update');
    });
});
