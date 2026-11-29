<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class MiddlewareSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_with_flash_message(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Silakan login terlebih dahulu!');
    }

    public function test_authenticated_user_is_redirected_away_from_guest_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_security_headers_are_added_to_web_responses(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        RateLimiter::clear('auth:'.($this->app['request']->ip() ?? 'unknown'));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'tidak-ada@example.com',
                'password' => 'salah-sekali',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => 'tidak-ada@example.com',
            'password' => 'salah-sekali',
        ])->assertStatus(429);
    }

    public function test_registration_is_rate_limited_after_five_attempts(): void
    {
        RateLimiter::clear('auth:'.($this->app['request']->ip() ?? 'unknown'));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('register.store'), [
                'name' => '',
                'email' => 'spam@example.com',
                'password' => 'rahasia123',
            ])->assertSessionHasErrors('name');
        }

        $this->post(route('register.store'), [
            'name' => '',
            'email' => 'spam@example.com',
            'password' => 'rahasia123',
        ])->assertStatus(429);
    }
}
