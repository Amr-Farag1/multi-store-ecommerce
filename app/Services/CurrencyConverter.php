<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class CurrencyConverter
{
    protected $baseUrl = 'https://open.er-api.com/v6';

    public function convert(string $from, string $to, float $amount = 1): float
    {
        $response = Http::get($this->baseUrl . '/latest/' . strtoupper($from));

        if ($response->failed()) {
            throw new Exception('Currency API Error: ' . $response->body());
        }

        $result = $response->json();

        if (
            !isset($result['rates']) ||
            !isset($result['rates'][strtoupper($to)])
        ) {
            throw new Exception('Currency not found.');
        }

        return $result['rates'][strtoupper($to)] * $amount;
    }
}
