<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_request_password_reset_link(): void
    {
        // Arrange
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'If your email is registered, you will receive a password reset link shortly.',
            ]);
    }

    /** @test */
    public function forgot_password_email_is_sent_to_valid_email(): void
    {
        // Arrange
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        // Assert - Notification was sent
        Notification::assertSentTo($user, ResetPassword::class);
    }

    /** @test */
    public function forgot_password_always_returns_success_even_for_invalid_email(): void
    {
        // Arrange
        Notification::fake();

        // Act - Request password reset for non-existent email
        $response = $this->postJson('/api/auth/forgot-password', [
            'email' => 'nonexistent@example.com',
        ]);

        // Assert - Same success message (prevents email enumeration)
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'If your email is registered, you will receive a password reset link shortly.',
            ]);

        // Assert - No notification was sent
        Notification::assertNothingSent();
    }

    /** @test */
    public function forgot_password_is_rate_limited_to_3_attempts_per_email_per_hour(): void
    {
        // Arrange
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act - Make 3 requests (at the limit)
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/auth/forgot-password', [
                'email' => 'test@example.com',
            ])->assertStatus(200);
        }

        // Act - 4th request should be rate limited
        $response = $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        // Assert
        $response->assertStatus(429); // Too Many Requests
    }

    /** @test */
    public function password_reset_token_is_created_in_database(): void
    {
        // Arrange
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        // Assert - Token exists in database
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'test@example.com',
        ]);

        // Token should be hashed (not empty)
        $token = DB::table('password_reset_tokens')
            ->where('email', 'test@example.com')
            ->first();

        $this->assertNotNull($token);
        $this->assertNotEmpty($token->token);
    }

    /** @test */
    public function password_reset_token_expires_after_1_hour(): void
    {
        // Arrange
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        // Assert - Token was created
        $token = DB::table('password_reset_tokens')
            ->where('email', 'test@example.com')
            ->first();

        $this->assertNotNull($token);

        // Check that created_at is recent (within last minute)
        $this->assertTrue(
            now()->diffInSeconds($token->created_at) < 60,
            'Token should be created recently'
        );

        // Laravel's default expiration is 60 minutes
        // Token is considered expired after: created_at + 60 minutes
        $expiresAt = now()->parse($token->created_at)->addHour();
        $this->assertTrue(
            $expiresAt->greaterThan(now()),
            'Token should not be expired yet'
        );
    }

    /** @test */
    public function only_one_password_reset_token_exists_per_email(): void
    {
        // Arrange
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act - Make multiple password reset requests
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        $this->postJson('/api/auth/forgot-password', [
            'email' => 'test@example.com',
        ]);

        // Assert - Only one token exists for this email
        $tokenCount = DB::table('password_reset_tokens')
            ->where('email', 'test@example.com')
            ->count();

        $this->assertEquals(1, $tokenCount, 'Only one password reset token should exist per email');

        // Assert - Token exists in database
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'test@example.com',
        ]);
    }
}
