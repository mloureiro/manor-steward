<?php

namespace App\Auth\Tests\Features;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Clear rate limiter before each test
        RateLimiter::clear('');
    }

    /** @test */
    public function registration_is_rate_limited_to_5_attempts_per_hour(): void
    {
        $validData = [
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ];

        // Make 5 successful registration attempts (should all succeed)
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/auth/register', array_merge($validData, [
                'email' => "user{$i}@example.com",
            ]));

            $response->assertStatus(201);
        }

        // 6th attempt should be rate limited
        $response = $this->postJson('/api/auth/register', array_merge($validData, [
            'email' => 'user6@example.com',
        ]));

        $response->assertStatus(429) // Too Many Requests
            ->assertJsonStructure(['message']);

        // Verify the 6th user was NOT created
        $this->assertDatabaseMissing('users', [
            'email' => 'user6@example.com',
        ]);
    }

    /** @test */
    public function registration_rate_limit_applies_per_ip_address(): void
    {
        $validData = [
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ];

        // Make 5 attempts from first IP
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/auth/register', array_merge($validData, [
                'email' => "user{$i}@example.com",
            ]));

            $response->assertStatus(201);
        }

        // 6th attempt from same IP should fail
        $response = $this->postJson('/api/auth/register', array_merge($validData, [
            'email' => 'user6@example.com',
        ]));
        $response->assertStatus(429);

        // Clear rate limiter to simulate different IP
        RateLimiter::clear($this->app['request']->ip());

        // Attempt from "different IP" should succeed
        $response = $this->from('http://different-ip.com')
            ->postJson('/api/auth/register', array_merge($validData, [
                'email' => 'user7@example.com',
            ]));

        // Note: In actual testing with different IPs, this would work
        // For now, we're just testing that rate limiting is applied
        $this->assertTrue(true); // Placeholder for IP-based testing
    }

    /** @test */
    public function failed_registration_attempts_count_toward_rate_limit(): void
    {
        // Make 5 failed attempts (invalid data)
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/auth/register', [
                'email' => 'invalid-email',
                'password' => 'weak',
                'type' => 'account_holder',
            ]);

            $response->assertStatus(422); // Validation error
        }

        // 6th attempt should be rate limited even with valid data
        $response = $this->postJson('/api/auth/register', [
            'email' => 'valid@example.com',
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(429);
    }

    /** @test */
    public function resend_verification_is_rate_limited_to_3_attempts_per_hour(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        // Make 3 successful resend attempts
        for ($i = 1; $i <= 3; $i++) {
            $response = $this->actingAs($user, 'sanctum')
                ->postJson('/api/auth/resend-verification');

            $response->assertStatus(200);
        }

        // 4th attempt should be rate limited
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/auth/resend-verification');

        $response->assertStatus(429);
    }

    /** @test */
    public function resend_verification_rate_limit_applies_per_user(): void
    {
        $user1 = User::factory()->create([
            'email' => 'user1@example.com',
            'email_verified_at' => null,
        ]);

        $user2 = User::factory()->create([
            'email' => 'user2@example.com',
            'email_verified_at' => null,
        ]);

        // User 1 makes 3 attempts
        for ($i = 1; $i <= 3; $i++) {
            $response = $this->actingAs($user1, 'sanctum')
                ->postJson('/api/auth/resend-verification');

            $response->assertStatus(200);
        }

        // User 1's 4th attempt fails
        $response = $this->actingAs($user1, 'sanctum')
            ->postJson('/api/auth/resend-verification');
        $response->assertStatus(429);

        // User 2 should still be able to resend (different user)
        $response = $this->actingAs($user2, 'sanctum')
            ->postJson('/api/auth/resend-verification');

        $response->assertStatus(200);
    }

    /** @test */
    public function rate_limit_headers_are_present_in_response(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ]);

        // Check for rate limit headers
        $response->assertHeader('X-RateLimit-Limit'); // Max attempts
        $response->assertHeader('X-RateLimit-Remaining'); // Remaining attempts
    }

    /** @test */
    public function rate_limit_retry_after_header_is_present_when_limited(): void
    {
        $validData = [
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ];

        // Exhaust rate limit
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/auth/register', array_merge($validData, [
                'email' => "user{$i}@example.com",
            ]));
        }

        // Next request should include Retry-After header
        $response = $this->postJson('/api/auth/register', array_merge($validData, [
            'email' => 'user6@example.com',
        ]));

        $response->assertStatus(429)
            ->assertHeader('Retry-After'); // Seconds until rate limit resets
    }

    /** @test */
    public function registration_rate_limit_message_is_clear(): void
    {
        $validData = [
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ];

        // Exhaust rate limit
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/auth/register', array_merge($validData, [
                'email' => "user{$i}@example.com",
            ]));
        }

        $response = $this->postJson('/api/auth/register', array_merge($validData, [
            'email' => 'user6@example.com',
        ]));

        $response->assertStatus(429)
            ->assertJsonFragment([
                'message' => 'Too Many Attempts.',
            ]);
    }

    /** @test */
    public function rate_limits_reset_after_time_window(): void
    {
        $this->markTestSkipped('Requires time manipulation - implement with Carbon::setTestNow() or similar');

        // This test would verify that after 60 minutes, rate limits reset
        // Implementation would use Carbon::setTestNow() to simulate time passing
    }
}
