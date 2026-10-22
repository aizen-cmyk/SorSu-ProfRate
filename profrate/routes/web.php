<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PersonController as AdminPersonController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/', [LoginController::class, 'show'])->name('root');
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::post('/register', [LoginController::class, 'register'])->middleware('throttle:5,1')->name('register');

    Route::get('/forgot-password', [PasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google', 'facebook'])
    ->middleware('throttle:20,1')
    ->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google', 'facebook'])
    ->middleware('throttle:20,1')
    ->name('social.callback');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.store');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::resource('/people', AdminPersonController::class)->except(['show']);
});

Route::middleware('auth')->group(function (): void {
    Route::view('/home', 'pages.home')->name('home');
    Route::view('/about', 'pages.about')->name('about');
    Route::view('/courses', 'pages.courses')->name('courses');
    Route::get('/api/people', [PeopleController::class, 'index'])->name('api.people.index');
    Route::get('/api/people/{person}/reviews', [ReviewController::class, 'index'])->name('api.people.reviews.index');
    Route::post('/api/people/{person}/reviews', [ReviewController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('api.people.reviews.store');
    Route::delete('/api/people/{person}/reviews', [ReviewController::class, 'destroy'])
        ->middleware('throttle:20,1')
        ->name('api.people.reviews.destroy');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->middleware('throttle:30,1')
        ->name('profile.update');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
