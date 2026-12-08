<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\CurrencyConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class CurrencyConverterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'currency_code' => 'required|string|size:3',
        ]);

        $baseCurrencyCode = config('app.currency');
        $currencyCode = strtoupper($request->input('currency_code'));

        $cacheKey = 'currency_rate_' . $currencyCode;

        $rate = Cache::remember($cacheKey, now()->addHour(), function () use (
            $baseCurrencyCode,
            $currencyCode
        ) {
            $converter = new CurrencyConverter();

            return $converter->convert(
                $baseCurrencyCode,
                $currencyCode
            );
        });

        Session::put('currency_code', $currencyCode);

        return redirect()->back();
    }
}
