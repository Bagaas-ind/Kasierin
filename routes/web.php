<?php
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StoreModuleController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function(){Route::get('/login',[AuthenticatedSessionController::class,'create'])->name('login');Route::post('/login',[AuthenticatedSessionController::class,'store'])->middleware('throttle:10,1')->name('login.store');});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
 Route::get('/',DashboardController::class)->name('dashboard');
 Route::get('/pos',[PosController::class,'index'])->name('pos.index');
 Route::get('/modul/{module}',[StoreModuleController::class,'show'])->name('modules.show');
 Route::post('/modul/{module}',[StoreModuleController::class,'save'])->name('modules.save');
 Route::middleware('role:owner,admin')->group(function(){Route::resource('products',ProductController::class)->except(['show']);});
 Route::post('/sales',[SaleController::class,'store'])->name('sales.store');
 Route::get('/sales/{sale}/receipt',[SaleController::class,'receipt'])->name('sales.receipt');
 Route::post('/sales/{sale}/refund',[SaleController::class,'refund'])->middleware('role:owner,admin')->name('sales.refund');
 Route::get('/reports/export',[StoreModuleController::class,'exportReport'])->middleware('role:owner,admin')->name('reports.export');
 Route::get('/purchases',[PurchaseController::class,'index'])->middleware('role:owner,admin')->name('purchases.index');
 Route::post('/purchases',[PurchaseController::class,'store'])->middleware('role:owner,admin')->name('purchases.store');
});
