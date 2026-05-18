<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CalendarController;
use Illuminate\Support\Facades\Route;

// ─── Root redirect ────────────────────────────────────────────────────────────
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('events')
        : redirect()->route('login');
});

// ─── Guest routes (unauthenticated only) ─────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/signup',  [AuthController::class, 'showRegister'])->name('signup');
    Route::post('/signup', [AuthController::class, 'register'])->name('signup.submit');
});

// ─── Authenticated routes ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Main pages
    Route::get('/events',   [CalendarController::class, 'events'])->name('events');
    Route::get('/schedule', [CalendarController::class, 'schedule'])->name('schedule');
    Route::get('/profile',  fn() => view('profile.index'))->name('profile');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ─── Fallback: redirect signed-in users to events, others to login ────────────
Route::fallback(function () {
    return auth()->check()
        ? redirect()->route('events')
        : redirect()->route('login');
});
