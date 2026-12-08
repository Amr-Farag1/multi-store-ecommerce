<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\ProductsController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\RolesController;
use App\Http\Controllers\Dashboard\AdminsController;
use App\Http\Controllers\Dashboard\ImportProductsController;
use App\Http\Middleware\CheckUserType;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => [
        'auth:admin,',
        'update.last.active',
        'notification.as.read',
    ],
    'as'         => 'dashboard.',
    'prefix'     => 'admin/dashboard',

], function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/categories/trash', [CategoriesController::class, 'trash'])
        ->name('categories.trash');
    Route::put('/categories/{categories}/restore', [CategoriesController::class, 'restore'])
        ->name('categories.restore');
    Route::delete('/categories/{categories}/force-delete', [CategoriesController::class, 'forceDelete'])
        ->name('categories.force-delete');
    Route::resource('/categories', CategoriesController::class);

    Route::get('products/import', [ImportProductsController::class, 'create'])
        ->name('products.import');
    Route::post('products/import', [ImportProductsController::class, 'store'])
        ->name('products.import.store');


    Route::resource('/products', ProductsController::class);
    Route::get('/products/trash', [ProductsController::class, 'trash'])
        ->name('products.trash');
    Route::resource('/roles', RolesController::class);
});



Route::group([
    'middleware' => ['auth:admin'],
    'as' => 'dashboard.',
    'prefix' => 'admin/dashboard',
], function () {

    Route::get('admins', [AdminsController::class, 'index'])
        ->name('admins.index');

    Route::group([
        'middleware' => ['ensure.super.admin'],
    ], function () {
        Route::resource('admins', AdminsController::class)
            ->except(['index']);
    });
});
