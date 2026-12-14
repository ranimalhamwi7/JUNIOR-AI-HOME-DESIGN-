<?php

namespace App\Services;



use Illuminate\Support\Facades\Http;
use Exception;

class ExchangeRateService
{
    private string $apiUrl =
        'https://lirascope.syria-cloud.sy/api/v1/rates/latest';

    public function getCentralBankRate(): array
    {
        $response = Http::timeout(15)
            ->get($this->apiUrl, [
                'currencies' => 'USD',
            ]);

        if ($response->failed()) {
            throw new Exception('Unable to fetch exchange rates.');
        }

        $data = $response->json();

        $rates = $data['cbsRates'] ?? [];

        $usdRate = collect($rates)->first(function ($rate) {
            return ($rate['currency'] ?? null) === 'USD';
        });

        if (!$usdRate || !is_numeric($usdRate['mid'] ?? null)) {
            throw new Exception('Central Bank USD rate is unavailable.');
        }

        $rate = (float) $usdRate['mid'];

        if ($rate <= 0) {
            throw new Exception('Invalid exchange rate.');
        }

        return [
            'currency' => 'USD',
            'rate' => $rate,
            'buy' => (float) $usdRate['buy'],
            'sell' => (float) $usdRate['sell'],
            'source' => 'Central Bank of Syria via LiraScope',
            'updated_at' => $usdRate['timestampUtc'] ?? null,
        ];
    }
}