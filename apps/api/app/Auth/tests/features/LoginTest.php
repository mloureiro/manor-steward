<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_login_with_valid_credentials(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'token',
                'user' => ['id', 'email', 'type', 'status', 'email_verified'],
            ])
            ->assertJson([
                'message' => 'Login successful.',
                'user' => [
                    'id' => $user->id,
                    'email' => 'test@example.com',
                    'type' => 'account_holder',
                    'status' => 'active',
                    'email_verified' => true,
                ],
            ]);
    }

    /** @test */
    public function user_receives_sanctum_token_on_successful_login(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(200);
        $this->assertNotEmpty($response->json('token'));

        // Verify token format (Sanctum tokens are in format: {id}|{token})
        $token = $response->json('token');
        $this->assertStringContainsString('|', $token);

        // Verify token works for authenticated endpoints
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_type' => User::class,
            'tokenable_id' => $user->id,
        ]);
    }

    /** @test */
    public function user_cannot_login_with_invalid_email(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'wrong@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'code' => 'INVALID_CREDENTIALS',
                'message' => 'The provided credentials are incorrect.',
            ]);
    }

    /** @test */
    public function user_cannot_login_with_invalid_password(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'WrongPassword123!',
        ]);

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'code' => 'INVALID_CREDENTIALS',
                'message' => 'The provided credentials are incorrect.',
            ]);
    }

    /** @test */
    public function user_cannot_login_with_unverified_email(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => null, // Unverified
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'code' => 'EMAIL_NOT_VERIFIED',
                'message' => 'Please verify your email address before logging in.',
                'meta' => [
                    'email' => 'test@example.com',
                ],
            ]);
    }

    /** @test */
    public function user_cannot_login_if_account_is_pending(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::BRAND_ADMIN,
            'status_id' => UserStatusEnum::PENDING,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'code' => 'INVALID_CREDENTIALS',
                'message' => 'The provided credentials are incorrect.',
            ]);
    }

    /** @test */
    public function user_cannot_login_if_account_is_suspended(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::SUSPENDED,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(403)
            ->assertJson([
                'code' => 'ACCOUNT_SUSPENDED',
                'message' => 'Your account has been suspended. Please contact support.',
                'meta' => [
                    'email' => 'test@example.com',
                ],
            ]);
    }

    /** @test */
    public function user_cannot_login_if_account_is_deactivated(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::DEACTIVATED,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(403)
            ->assertJson([
                'code' => 'ACCOUNT_DEACTIVATED',
                'message' => 'Your account has been deactivated.',
                'meta' => [
                    'email' => 'test@example.com',
                ],
            ]);
    }

    /** @test */
    public function remember_me_extends_token_expiration_to_30_days(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
            'remember' => true,
        ]);

        // Assert
        $response->assertStatus(200);

        // Check token expiration in database
        $token = $user->tokens()->first();
        $this->assertNotNull($token);

        $expectedExpiration = now()->addDays(30);
        $this->assertTrue(
            $token->expires_at->between(
                $expectedExpiration->copy()->subMinute(),
                $expectedExpiration->copy()->addMinute()
            ),
            'Token expiration should be approximately 30 days from now'
        );
    }

    /** @test */
    public function regular_login_creates_token_with_2_hour_expiration(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response->assertStatus(200);

        // Check token expiration in database
        $token = $user->tokens()->first();
        $this->assertNotNull($token);

        $expectedExpiration = now()->addHours(2);
        $this->assertTrue(
            $token->expires_at->between(
                $expectedExpiration->copy()->subMinute(),
                $expectedExpiration->copy()->addMinute()
            ),
            'Token expiration should be approximately 2 hours from now'
        );
    }

    /** @test */
    public function user_can_have_multiple_active_tokens_for_multi_device_support(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act - Login from "device 1"
        $response1 = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Act - Login from "device 2"
        $response2 = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Act - Login from "device 3"
        $response3 = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        // Assert
        $response1->assertStatus(200);
        $response2->assertStatus(200);
        $response3->assertStatus(200);

        // Verify all tokens are different
        $token1 = $response1->json('token');
        $token2 = $response2->json('token');
        $token3 = $response3->json('token');

        $this->assertNotEquals($token1, $token2);
        $this->assertNotEquals($token2, $token3);
        $this->assertNotEquals($token1, $token3);

        // Verify user has 3 active tokens
        $this->assertEquals(3, $user->tokens()->count());
    }

    /** @test */
    public function login_is_rate_limited_to_5_attempts_per_email_per_hour(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act - Make 5 failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', [
                'email' => 'test@example.com',
                'password' => 'WrongPassword123!',
            ])->assertStatus(401);
        }

        // Act - 6th attempt should be rate limited
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'WrongPassword123!',
        ]);

        // Assert
        $response->assertStatus(429); // Too Many Requests
    }
}
