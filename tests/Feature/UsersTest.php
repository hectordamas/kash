<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_users_index()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertSee('Gestión de Usuarios');
    }

    public function test_user_can_create_new_platform_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Carlos Mendoza',
            'email' => 'carlos@empresa.com',
            'password' => 'secret123',
            'role' => 'operator',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'carlos@empresa.com',
            'role' => 'operator',
            'is_active' => true,
        ]);
    }

    public function test_user_cannot_delete_own_account()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $admin));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_user_can_delete_other_user()
    {
        $admin = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $otherUser));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $otherUser->id]);
    }
}
