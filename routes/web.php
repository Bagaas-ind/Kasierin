<?php
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
Route::view('/', 'dashboard')->name('dashboard');
Route::resource('products',ProductController::class)->except(['show']);
Route::post('/sales',[SaleController::class,'store'])->name('sales.store');