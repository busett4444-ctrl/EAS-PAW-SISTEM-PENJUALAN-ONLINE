<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('categories', CategoryController::class)->except(['show']);

Route::delete('products/{product}/image', [ProductController::class, 'destroyImage'])
    ->name('products.image.destroy');
Route::resource('products', ProductController::class);

Route::resource('customers', CustomerController::class);
Route::resource('orders', OrderController::class);

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
