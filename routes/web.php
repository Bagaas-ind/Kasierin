<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\RegisteredStoreController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Platform\FounderSessionController;
use App\Http\Controllers\Platform\StoreRegistrationAnalyticsController;
use App\Http\Middleware\EnsureFounderSession;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PosPinController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StoreModuleController;
use App\Http\Controllers\StoreUserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/platform/login', [FounderSessionController::class, 'create'])->name('platform.login');
Route::post('/platform/login', [FounderSessionController::class, 'store'])->middleware('throttle:5,1')->name('platform.login.store');
Route::middleware(EnsureFounderSession::class)->prefix('platform')->name('platform.')->group(function () {
    Route::get('/', fn () => redirect()->route('platform.store-registrations'))->name('dashboard');
    Route::get('/store-registrations', StoreRegistrationAnalyticsController::class)->name('store-registrations');
    Route::post('/logout', [FounderSessionController::class, 'destroy'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->middleware('throttle:10,1')->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:10,1')->name('google.callback');

    if (config('kasierin.registration_enabled')) {
        Route::get('/register', [RegisteredStoreController::class, 'create'])->name('register');
        Route::post('/register', [RegisteredStoreController::class, 'store'])->middleware('throttle:3,1')->name('register.store');
        Route::get('/register/google/store', [GoogleAuthController::class, 'createStore'])->name('google.store.create');
        Route::post('/register/google/store', [GoogleAuthController::class, 'store'])->middleware('throttle:3,1')->name('google.store');
    }
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::middleware('role:owner')->group(function () {
        Route::post('/team', [StoreUserController::class, 'store'])->middleware('throttle:10,1')->name('team.store');
        Route::patch('/team/{user}', [StoreUserController::class, 'update'])->name('team.update');
    });
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/pos-pin/unlock', [PosPinController::class, 'showUnlock'])->name('pos-pin.unlock');
    Route::post('/pos-pin/unlock', [PosPinController::class, 'unlock'])->middleware('throttle:10,1')->name('pos-pin.verify');
    Route::post('/pos-pin/update', [PosPinController::class, 'update'])->middleware('throttle:5,1')->name('pos-pin.update');
    Route::post('/pos-pin/lock', [PosPinController::class, 'lock'])->name('pos-pin.lock');
    Route::middleware('pos.pin')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/offline-catalog', [PosController::class, 'offlineCatalog'])->name('pos.offline-catalog');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    });
    Route::get('/modul/{module}', [StoreModuleController::class, 'show'])->name('modules.show');
    Route::post('/modul/{module}', [StoreModuleController::class, 'save'])->name('modules.save');
    Route::middleware('role:owner,admin')->group(function () {
        Route::resource('products', ProductController::class)->except(['show']);
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::post('/sales/{sale}/refund', [SaleController::class, 'refund'])->name('sales.refund');
        Route::get('/reports/export', [StoreModuleController::class, 'exportReport'])->name('reports.export');
    });
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    // Database-wide backup/restore stays disabled until tenant-safe backups exist.
});
