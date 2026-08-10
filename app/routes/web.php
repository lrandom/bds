<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Frontend
Route::get('/', fn() => view('pages.home'))->name('home');
Route::get('/cho-thue', fn() => view('pages.listing'))->name('listing');
Route::get('/san-pham/{slug}', fn(string $slug) => view('pages.product-detail', [
    'product' => \App\Models\Product::where('slug', $slug)->active()->firstOrFail()
]))->name('product.detail');
Route::get('/gioi-thieu', fn() => view('pages.about'))->name('about');
Route::get('/lien-he', fn() => view('pages.contact'))->name('contact');

// Auth
Route::get('/dang-nhap', [LoginController::class, 'showForm'])->name('login')->middleware('guest');
Route::post('/dang-nhap', [LoginController::class, 'login'])->middleware('guest');
Route::post('/dang-xuat', [LoginController::class, 'logout'])->name('logout');
Route::get('/dang-ky', [RegisterController::class, 'showForm'])->name('register')->middleware('guest');

// Sitemap
Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');
    Route::get('/san-pham', fn() => view('admin.products.index'))->name('products.index');
    Route::get('/san-pham/tao', fn() => view('admin.products.form'))->name('products.create');
    Route::get('/san-pham/{id}/sua', fn(int $id) => view('admin.products.form', ['productId' => $id]))->name('products.edit');
    Route::get('/danh-muc', fn() => view('admin.categories.index'))->name('categories.index');
    Route::get('/danh-muc/tao', fn() => view('admin.categories.form'))->name('categories.create');
    Route::get('/danh-muc/{id}/sua', fn(int $id) => view('admin.categories.form', ['categoryId' => $id]))->name('categories.edit');
    Route::get('/banner', fn() => view('admin.banners.index'))->name('banners.index');
    Route::get('/banner/tao', fn() => view('admin.banners.form'))->name('banners.create');
    Route::get('/banner/{id}/sua', fn(int $id) => view('admin.banners.form', ['bannerId' => $id]))->name('banners.edit');
    Route::get('/nguoi-dung', fn() => view('admin.users.index'))->name('users.index');
    Route::get('/lien-he', fn() => view('admin.contacts.index'))->name('contacts.index');
    Route::get('/cai-dat', fn() => view('admin.settings.index'))->name('settings.index');
});
