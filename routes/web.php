<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\StorefrontSettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop.home');
Route::get('/search/suggestions', [ShopController::class, 'suggestions'])->middleware('throttle:storefront-suggestions')->name('shop.search.suggestions');
Route::get('/products/{product:slug}/related', [ShopController::class, 'related'])->middleware('throttle:storefront-related')->name('shop.products.related');
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('shop.products.show');
Route::get('/contact', [ShopController::class, 'contact'])->name('shop.contact');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
});
Route::post('/admin/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/storefront', [StorefrontSettingsController::class, 'edit'])->name('storefront.edit');
    Route::put('/storefront', [StorefrontSettingsController::class, 'update'])->name('storefront.update');
    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('categories', AdminCategoryController::class)->except(['show', 'create', 'edit']);
});
