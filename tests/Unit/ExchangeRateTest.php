<?php

namespace Tests\Unit;

use App\Models\ExchangeRate;
use App\Models\Movement;
use App\Models\User;
use App\Services\ExchangeRateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExchangeRateTest extends TestCase
{
    use RefreshDatabase;

    public function test_exchange_rate_service_calculates_usd_equivalent_correctly()
    {
        $service = new ExchangeRateService();

        // 1. USD Movement
        $usdResult = $service->calculateUsdEquivalent(500.00, 'USD');
        $this->assertEquals(500.00, $usdResult['amount_usd']);
        $this->assertEquals(1.0000, $usdResult['exchange_rate']);
        $this->assertEquals('n_a', $usdResult['exchange_rate_source']);

        // 2. VES Movement with Daily Rate (160.00)
        ExchangeRate::create([
            'date' => '2026-08-07',
            'currency_from' => 'VES',
            'currency_to' => 'USD',
            'rate' => 160.0000,
            'source' => 'official',
        ]);

        $vesResult = $service->calculateUsdEquivalent(100000.00, 'VES', null, '2026-08-07');
        $this->assertEquals(625.00, $vesResult['amount_usd']); // 100,000 / 160 = 625
        $this->assertEquals(160.0000, $vesResult['exchange_rate']);
        $this->assertEquals('daily', $vesResult['exchange_rate_source']);

        // 3. VES Movement with Custom Rate (175.00)
        $customResult = $service->calculateUsdEquivalent(87500.00, 'VES', 175.0000, '2026-08-07');
        $this->assertEquals(500.00, $customResult['amount_usd']); // 87,500 / 175 = 500
        $this->assertEquals(175.0000, $customResult['exchange_rate']);
        $this->assertEquals('custom', $customResult['exchange_rate_source']);
    }

    public function test_historical_movement_rate_remains_frozen_when_daily_rate_changes()
    {
        $user = User::factory()->create();
        $service = new ExchangeRateService();

        // Initial daily rate 150
        $service->setDailyRate(150.0000, '2026-08-07', $user->id);

        $mCalc = $service->calculateUsdEquivalent(150000.00, 'VES', null, '2026-08-07');
        $movement = Movement::create([
            'user_id' => $user->id,
            'type' => 'expense',
            'date' => '2026-08-07',
            'amount' => 150000.00,
            'currency' => 'VES',
            'exchange_rate' => $mCalc['exchange_rate'],
            'exchange_rate_source' => $mCalc['exchange_rate_source'],
            'amount_usd' => $mCalc['amount_usd'],
            'description' => 'Test Historical Freeze',
            'status' => 'confirmed',
        ]);

        $this->assertEquals(1000.00, $movement->amount_usd);

        // Daily rate increases to 175 tomorrow
        $service->setDailyRate(175.0000, '2026-08-08', $user->id);

        // Fetch movement from database again
        $movement->refresh();

        // Historical value must remain EXACTLY 1000.00 USD at 150.00 rate
        $this->assertEquals(1000.00, $movement->amount_usd);
        $this->assertEquals(150.0000, $movement->exchange_rate);
    }
}
