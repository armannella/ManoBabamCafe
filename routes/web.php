<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PhoneNumberController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;


Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');


Route::controller(MenuController::class)->group(function () {
    Route::get('/', 'showWelcomeMenu')->name('menu.welcome');
    Route::get('/categories', 'showCategoriesMenu')->name('menu.categories');
    Route::get('/categories/{category}/items', 'showItemsMenu')->name('menu.items');
    Route::post('/phone', 'clientPhone')->middleware('throttle:5,1')->name('user.phone');
});

Route::get('/blog', [PostController::class, 'publicIndex'])->name('blog.index');
Route::get('/blog/{post}', [PostController::class, 'publicShow'])->name('blog.show');

Route::middleware('guest')->group(function () {
    Route::get('/admin', [AuthController::class, 'showLoginPage'])->name('admin.showLogin');
    Route::post('/admin', [AuthController::class, 'loginAdmin'])->middleware('throttle:6,1')->name('login');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/password', [AuthController::class, 'showPassword'])->name('password.edit');
    Route::put('/password', [AuthController::class, 'changePassword'])->name('password.update');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::view('/qr', 'admin.qr')->name('qr');

    Route::get('/phone-numbers', [PhoneNumberController::class, 'index'])->name('phone.index');
    Route::get('/phone-numbers/export', [PhoneNumberController::class, 'export'])->name('phone.export');
    Route::delete('/phone-numbers/{phone}', [PhoneNumberController::class, 'destroy'])->name('phone.destroy');

    Route::resource('categories', CategoryController::class);
    Route::patch('/categories/{category}/sort', [CategoryController::class, 'updateSort'])->name('categories.update-sort');

    Route::resource('items', ItemController::class);
    Route::patch('/items/{item}/sort', [ItemController::class, 'updateSort'])->name('items.update-sort');
    Route::delete('/items/{item}/image', [ItemController::class, 'deleteImage'])->name('items.deleteImage'); // قبلاً GET بود
    Route::resource('posts', PostController::class)->except(['show']);

    });
