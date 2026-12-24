<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'login' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('loginNames')]
    public function test_users_can_login_with_arabic_name_english_name_or_email(string $login): void
    {
        $user = User::factory()->create(['name' => 'Mohamed_Maneh', 'name_ar' => 'محمد مانه الــ175', 'email' => 'maneh@example.com']);
        User::factory()->create(['name' => 'Zakaria', 'name_ar' => 'زكريا']);

        $this->post('/login', ['login' => $login, 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
    }

    public static function loginNames(): array
    {
        return array_map(fn ($login) => [$login], [
            'maneh@example.com', 'MANEH@example.com', 'Mohamed_Maneh', 'mohamed maneh',
            'محمد مانه الــ175', 'محمد مانة ال175', 'محمدمانه ال١٧٥',
        ]);
    }

    public function test_unknown_partial_or_shared_names_are_rejected(): void
    {
        User::factory()->create(['name' => 'One', 'name_ar' => 'عبد الرحمن']);
        User::factory()->create(['name' => 'Two', 'name_ar' => 'عبد الرحمن']);
        User::factory()->create(['name' => 'Three', 'name_ar' => null]);

        foreach (['عبد الرحمن', 'عبد', 'غير موجود', '---', '%'] as $login) {
            $this->post('/login', ['login' => $login, 'password' => 'password'])->assertSessionHasErrors('login');
            $this->assertGuest();
        }
    }

    public function test_attempt_limit_is_shared_between_all_names_of_the_account(): void
    {
        User::factory()->create(['name' => 'Zakaria', 'name_ar' => 'زكريا', 'email' => 'z@example.com']);

        foreach (['Zakaria', 'زكريا', 'z@example.com', 'zakaria', 'زكريا'] as $login) {
            $this->post('/login', ['login' => $login, 'password' => 'wrong']);
        }
        $this->post('/login', ['login' => 'z@example.com', 'password' => 'password']);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
