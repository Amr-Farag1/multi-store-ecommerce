<?php

use App\Http\Controllers\Api\AccessTokensController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\DeliveriesController;
use App\Http\Controllers\Api\AddressesController;
use App\Http\Controllers\Api\OrdersController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\PaymentsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return Auth::guard('sanctum')->user();
});

Route::post('auth/access-tokens', [AccessTokensController::class, 'store'])
    ->middleware('guest:sanctum');

Route::delete('auth/access-tokens/{token?}', [AccessTokensController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::apiResource('products', ProductsController::class)
    ->only(['index', 'show']);

Route::apiResource('categories', CategoriesController::class)
    ->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('products', ProductsController::class)
        ->except(['index', 'show', 'create', 'edit']);

    Route::apiResource('categories', CategoriesController::class)
        ->except(['index', 'show', 'create', 'edit']);

    Route::apiResource('orders', OrdersController::class);

    Route::get('cart', [CartController::class, 'index']);
    Route::post('cart', [CartController::class, 'store']);
    Route::put('cart/{cart}', [CartController::class, 'update']);
    Route::delete('cart/{id}', [CartController::class, 'destroy']);
    Route::delete('cart', [CartController::class, 'clear']);

    Route::apiResource('orders.addresses', AddressesController::class);

    Route::post('orders/{order}/payments', [PaymentsController::class, 'store']);
    Route::get('orders/{order}/payments', [PaymentsController::class, 'index']);
    Route::get('orders/{order}/payments/{payment}', [PaymentsController::class, 'show']);
});
