<?php
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;
Route::view('/', 'dashboard')->name('dashboard');
Route::post('/sales',[SaleController::class,'store'])->name('sales.store');
