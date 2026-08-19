<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Web\SellerController;
use App\Http\Controllers\Web\SystemController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'system' => redirect()->route('system.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'seller' => redirect()->route('seller.dashboard'),
        default => abort(403),
    };
});

//  Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});


// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Sys_admin
    Route::middleware('role:system')->prefix('system')->name('system.')->group(function () {
        Route::get('/dashboard', [SystemController::class, 'index'])->name('dashboard');
        // Routes Profile
        Route::get('/profile', [SystemController::class, 'profile'])->name('profile');
        Route::get('/profile/edit/{idEncrypted}', [SystemController::class, 'profileEdit'])->name('profile.edit');
        Route::put('/profile/edit/{idEncrypted}', [SystemController::class, 'profileUpdate'])->name('profile.update');
        // Routes Users
        Route::get('/users', [SystemController::class, 'users'])->name('users');
        Route::post('/users/filter', [SystemController::class, 'usersFilter'])->name('users.filter');
        Route::get('/users/create', [SystemController::class, 'userCreate'])->name('user.create');
        Route::post('/users/create', [SystemController::class, 'userStore'])->name('user.store');
        Route::get('/users/view/{idEncrypted}', [SystemController::class, 'userView'])->name('user.view');
        Route::delete('/user/destroy/{user}', [SystemController::class, 'userDestroy'])->name('user.destroy');
    });

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        // Route Profile
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::get('/profile/edit/{idEncrypted}', [AdminController::class, 'profileEdit'])->name('profile.edit');
        Route::put('/profile/edit/{idEncrypted}', [AdminController::class, 'profileUpdate'])->name('profile.update');
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        // Routes Users
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/filter', [AdminController::class, 'usersFilter'])->name('users.filter');
        Route::get('/users/create', [AdminController::class, 'userCreate'])->name('user.create');
        Route::post('/users/create', [AdminController::class, 'userStore'])->name('user.store');
        Route::get('/users/view/{idEncrypted}', [AdminController::class, 'userView'])->name('user.view');
        Route::delete('/user/destroy/{user}', [AdminController::class, 'userDestroy'])->name('user.destroy');
    });

    // Seller
    Route::middleware('role:seller')->prefix('seller')->name('seller.')->group(function () {
        // Profile
        Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
        Route::get('/profile/edit/{idEncrypted}', [SellerController::class, 'profileEdit'])->name('profile.edit');
        Route::put('/profile/edit/{idEncrypted}', [SellerController::class, 'profileUpdate'])->name('profile.update');
        // Dashboard
        Route::get('/dashboard', [SellerController::class, 'index'])->name('dashboard');
        // Categories
        Route::get('/categories', [SellerController::class, 'categories'])->name('categories');
    });
});
