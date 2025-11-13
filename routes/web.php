<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SocialAuthController;

Route::get('/', function () {
    return view('welcome');
});

// Public routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Social authentication routes
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/google/admin', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google.admin');

// Admin authentication routes
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Regular user routes (authenticated users only)
Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard/', [DataController::class, 'index'])->name('dashboard');
    Route::get('/register/', [DataController::class, 'create'])->name('register');
    Route::get('/edit/{id}', [DataController::class, 'edit'])->name('data.edit');

    Route::get('/inquiry/', [PageController::class, 'inquiry'])->name('inquiry');
    Route::post('/inquiry/', [PageController::class, 'inquirySubmit'])->name('inquiry.submit');
    
    // Level 3: CRUD Functionality
    Route::resource('data', DataController::class)->except(['index', 'create', 'edit']);
    Route::put('/data/{id}', [DataController::class, 'update'])->name('data.update');
    
    // Level 9: CSV Export
    Route::get('/export/csv', [ReportController::class, 'exportCSV'])->name('export.csv');
});

// Admin-only routes (user management)
Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/user/', [UserController::class, 'index'])->name('user');
    Route::get('/user/register', [UserController::class, 'create'])->name('user.register');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

