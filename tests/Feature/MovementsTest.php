<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_movements_index()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/movements');

        $response->assertStatus(200);
        $response->assertSee('Movimientos Financieros');
    }
}
