<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertRedirect('/login');

        $admin = User::factory()->create(['id' => 1, 'role' => 'admin']);
        $this->actingAs($admin)->get('/register')->assertOk();
        $this->actingAs(User::factory()->create())->get('/register')->assertForbidden();
    }

    public function test_new_users_can_register(): void
    {
        $admin = User::factory()->create(['id' => 1, 'role' => 'admin']);

        $response = $this->actingAs($admin)->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }
}
