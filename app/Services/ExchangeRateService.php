<?php

namespace App\Services;

use App\Models\ExchangeRate;
use Illuminate\Support\Carbon;

class ExchangeRateService
{
    /**
     * Get active exchange rate for a given date (defaults to today).
     */
    public function getDailyRate(?string $date = null): float
    {
        $targetDate = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();

        $rateRecord = ExchangeRate::where('currency_from', 'VES')
            ->where('currency_to', 'USD')
            ->whereDate('date', '<=', $targetDate)
            ->latest('date')
            ->first();

        return $rateRecord ? (float) $rateRecord->rate : 165.0000;
    }

    /**
     * Set or update daily exchange rate for a given date.
     */
    public function setDailyRate(float $rate, ?string $date = null, ?int $userId = null): ExchangeRate
    {
        $targetDate = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();

        return ExchangeRate::updateOrCreate(
            [
                'date' => $targetDate,
                'currency_from' => 'VES',
                'currency_to' => 'USD',
            ],
            [
                'user_id' => $userId ?: auth()->id(),
                'rate' => $rate,
                'source' => 'manual',
            ]
        );
    }

    /**
     * Calculate historical USD equivalent and effective exchange rate.
     */
    public function calculateUsdEquivalent(float $amount, string $currency, ?float $customRate = null, ?string $date = null): array
    {
        $currency = strtoupper(trim($currency));

        if ($currency === 'USD') {
            return [
                'amount_usd' => round($amount, 2),
                'exchange_rate' => 1.0000,
                'exchange_rate_source' => 'n_a',
            ];
        }

        // For VES
        $rate = ($customRate && $customRate > 0) ? $customRate : $this->getDailyRate($date);
        $source = ($customRate && $customRate > 0) ? 'custom' : 'daily';

        $amountUsd = ($rate > 0) ? round($amount / $rate, 2) : 0.00;

        return [
            'amount_usd' => $amountUsd,
            'exchange_rate' => $rate,
            'exchange_rate_source' => $source,
        ];
    }
}
