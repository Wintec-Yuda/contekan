<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ExchangeRate
{
    public function toRupiah(string $currency): float
    {
        return Cache::remember("rate-{$currency}", now()->addHour(), function () use ($currency) {
            $response = Http::timeout(5)
                ->retry(2, 200) // ulangi kalau gagal, jeda 200 ms
                ->acceptJson()
                ->get(config('services.rates.url'), ['from' => $currency, 'to' => 'IDR']);

            return (float) $response->throw()->json('rates.IDR');
        });
    }
}
