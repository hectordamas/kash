<?php

namespace Tests\Unit;

use App\Models\Movement;
use App\Models\User;
use App\Services\DuplicateDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuplicateDetectorTest extends TestCase
{
    use RefreshDatabase;

    public function test_detects_duplicate_movement_by_reference_and_amount()
    {
        $user = User::factory()->create();

        Movement::create([
            'user_id' => $user->id,
            'type' => 'expense',
            'date' => '2026-08-07',
            'amount' => 125.50,
            'currency' => 'USD',
            'description' => 'Office Depot Supplies',
            'reference' => 'INV-12345',
            'status' => 'confirmed',
        ]);

        $detector = new DuplicateDetector();

        $duplicates = $detector->detectDuplicates($user->id, [
            'reference' => 'INV-12345',
            'amount' => 125.50,
            'date' => '2026-08-07',
        ]);

        $this->assertNotEmpty($duplicates);
        $this->assertGreaterThanOrEqual(50, $duplicates[0]['score']);
    }
}
