<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_in_with_email_or_username()
    {
        $user = User::create([
            'name' => 'Login User',
            'username' => 'login-user',
            'email' => 'login-user@example.com',
            'password' => Hash::make('valid-password'),
        ]);

        foreach ([$user->email, $user->username] as $identifier) {
            $this->post('/login', [
                'login' => $identifier,
                'password' => 'valid-password',
            ])->assertRedirect('/');

            $this->assertAuthenticatedAs($user);
            $this->post('/logout')->assertRedirect('/login');
        }
    }

    public function test_failed_login_uses_the_same_popup_for_unknown_user_and_wrong_password()
    {
        User::create([
            'name' => 'Login User',
            'username' => 'login-user',
            'email' => 'login-user@example.com',
            'password' => Hash::make('valid-password'),
        ]);

        foreach ([
            ['login' => 'login-user', 'password' => 'wrong-password'],
            ['login' => 'unknown-user', 'password' => 'wrong-password'],
        ] as $credentials) {
            $this->from('/login')
                ->post('/login', $credentials)
                ->assertRedirect('/login')
                ->assertSessionHas('login_error', 'Username atau password salah.');

            $this->get('/login')
                ->assertSee('window.alert', false)
                ->assertSee('Username atau password salah.', false)
                ->assertDontSee('User tidak ditemukan');
        }
    }
}
