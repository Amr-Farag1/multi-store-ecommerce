<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Front\Auth\TwoFactorAuthenticationController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CurrencyConverterController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\LocaleController;
use App\Http\Controllers\Front\ProductsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Front\OrdersController;
use App\Http\Controllers\Front\PaymentsController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\StripeWebhookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/




// Route::get('/', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
], function () {

    Route::get('/', [HomeController::class, 'index'])
        ->name('home');
    Route::get('/products', [ProductsController::class, 'index'])
        ->name('product.index');
    Route::get('/products/{product:slug}', [ProductsController::class, 'show'])
        ->name('product.show');

    Route::resource('cart', CartController::class);

    Route::get('checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('checkout', [CheckoutController::class, 'store']);

    Route::get('auth/user/2fa', [TwoFactorAuthenticationController::class, 'index'])->name('front.2fa');

    Route::post('currency', [CurrencyConverterController::class, 'store'])->name('currency.store');

    // Route::post('/locale', [LocaleController::class, 'store'])
    // ->name('locale.store');

    Route::get('/admin/login', [LoginController::class, 'create'])
        ->name('admin.login');

    Route::post('/admin/login', [LoginController::class, 'store'])
        ->name('admin.login.store');
});
Route::get('auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])
    ->name('auth.socialaite.redirect');
Route::get('auth/{provider}/callback', [SocialLoginController::class, 'callback'])
    ->name('auth.socialaite.callback');

Route::get('/auth/{provider}/user', [SocialController::class, 'index'])
    ->name('auth.social.index');

Route::get('orders/{order}/pay', [PaymentsController::class, 'create'])
    ->name('orders.payments.create');

Route::post('orders/{order}/checkout', [PaymentsController::class, 'createCheckoutSession'])
    ->name('stripe.checkout');

Route::get('orders/{order}/pay/success', [PaymentsController::class, 'success'])
    ->name('stripe.success');

Route::get('orders/{order}/pay/cancel', [PaymentsController::class, 'cancel'])
    ->name('stripe.cancel');
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])
    ->name('stripe.webhook');

Route::get('/orders/{order}/tracking', [OrdersController::class, 'show'])
    ->name('orders.tracking');


// require __DIR__.'/auth.php';
require __DIR__ . '/dashboard.php';
