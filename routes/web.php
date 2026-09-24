<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::controller(MenuController::class)->group(function() {
    Route::get('/' , 'showWelcomeMenu')->name('menu.welcome');
    Route::get('/categories' , 'showCategoriesMenu')->name('menu.categories');
    Route::get('/categories/{category}/items' , 'showItemsMenu')->name('menu.items');
    Route::post('/phone' , 'clientPhone')->name('user.phone');
});


Route::middleware('guest')->group(function(){
    Route::get('/admin' , [AuthController::class , 'showLoginPage'])->name('admin.showLogin');
    Route::post('/admin', [AuthController::class , 'loginAdmin'])->name('login');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [AuthController::class, 'showAdminDashboard'])->name('dashboard');
        Route::post('/logout' , [AuthController::class , 'logout'])->name('logout');
        Route::get('/password' , [AuthController::class , 'showPassword'])->name('password.edit');
        Route::put('/password' , [AuthController::class , 'changePassword'])->name('password.update');

        Route::get('/phone-numbers' , [AuthController::class , 'showPhoneNumbers'])->name('phone.index');
        Route::delete('/phone-numbers/{id}' , [AuthController::class , 'deletePhoneNumbers'])->name('phone.destroy');

        Route::get('/phone-numbers/export' , [AuthController::class , 'exportPhoneNumbers'])->name('phone.export');

        Route::resource('categories', CategoryController::class);
        Route::patch('/categories/{category}/sort',[CategoryController::class, 'updateSort'])->name('categories.update-sort');

        Route::resource('items', ItemController::class);
        Route::patch('/items/{item}/sort',[ItemController::class, 'updateSort'])->name('items.update-sort');
        Route::get('/items/{item}/deleteImage' , [ItemController::class , 'deleteImage'])->name('items.deleteImage');
    });

