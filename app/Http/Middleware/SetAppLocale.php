<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class SetAppLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response|RedirectResponse)  $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = request(
            'locale',
            Cookie::get('locale', config('app.locale'))
        );

        App::setLocale($locale);

        // Cookie::queue('locale', $locale, 60 * 24 * 365);

        URL::defaults([
            'locale' => $locale,
        ]);
        Route::current()->forgetParameter('locale');

        return $next($request);
    }
}
