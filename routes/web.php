<?php
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatabaseBackupController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PosPinController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StoreModuleController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function(){Route::get('/login',[AuthenticatedSessionController::class,'create'])->name('login');Route::post('/login',[AuthenticatedSessionController::class,'store'])->middleware('throttle:10,1')->name('login.store');});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
 Route::get('/',DashboardController::class)->name('dashboard');
 Route::get('/pos-pin/unlock',[PosPinController::class,'showUnlock'])->name('pos-pin.unlock');
 Route::post('/pos-pin/unlock',[PosPinController::class,'unlock'])->middleware('throttle:10,1')->name('pos-pin.verify');
 Route::post('/pos-pin/update',[PosPinController::class,'update'])->middleware('throttle:5,1')->name('pos-pin.update');
 Route::post('/pos-pin/lock',[PosPinController::class,'lock'])->name('pos-pin.lock');
 Route::middleware('pos.pin')->group(function(){
  Route::get('/pos',[PosController::class,'index'])->name('pos.index');
  Route::post('/sales',[SaleController::class,'store'])->name('sales.store');
 });
 Route::get('/modul/{module}',[StoreModuleController::class,'show'])->name('modules.show');
 Route::post('/modul/{module}',[StoreModuleController::class,'save'])->name('modules.save');
 Route::middleware('role:owner,admin')->group(function(){Route::resource('products',ProductController::class)->except(['show']);});
 Route::get('/sales/{sale}/receipt',[SaleController::class,'receipt'])->name('sales.receipt');
 Route::post('/sales/{sale}/refund',[SaleController::class,'refund'])->middleware('role:owner,admin')->name('sales.refund');
 Route::get('/reports/export',[StoreModuleController::class,'exportReport'])->middleware('role:owner,admin')->name('reports.export');
 Route::middleware('role:owner,admin')->prefix('backups')->name('backups.')->controller(DatabaseBackupController::class)->group(function(){
  Route::get('/', 'index')->name('index');
  Route::post('/', 'create')->middleware('throttle:3,1')->name('create');
  Route::post('/restore', 'restore')->middleware('throttle:2,1')->name('restore');
  Route::get('/{filename}', 'download')->name('download');
  Route::delete('/{filename}', 'destroy')->name('destroy');
 });
 Route::get('/purchases',[PurchaseController::class,'index'])->middleware('role:owner,admin')->name('purchases.index');
 Route::post('/purchases',[PurchaseController::class,'store'])->middleware('role:owner,admin')->name('purchases.store');
});
