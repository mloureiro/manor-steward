<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_reset_password_with_valid_token(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Generate password reset token
        $token = Password::broker()->createToken($user);

        // Act
        $response = $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => $token,
            'password' => 'NewPassword123!',
        ]);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Password reset successfully. You can now log in with your new password.',
            ]);

        // Verify password was actually changed
        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
    }

    /** @test */
    public function user_can_login_after_password_reset(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        $token = Password::broker()->createToken($user);

        // Act - Reset password
        $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => $token,
            'password' => 'NewPassword123!',
        ])->assertStatus(200);

        // Act - Try to login with new password
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'NewPassword123!',
        ]);

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    /** @test */
    public function password_reset_token_is_deleted_after_successful_reset(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        $token = Password::broker()->createToken($user);

        // Verify token exists
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'test@example.com',
        ]);

        // Act
        $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => $token,
            'password' => 'NewPassword123!',
        ])->assertStatus(200);

        // Assert - Token was deleted
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'test@example.com',
        ]);
    }

    /** @test */
    public function user_cannot_reset_password_with_invalid_token(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Act - Try with invalid token
        $response = $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => 'invalid-token-12345',
            'password' => 'NewPassword123!',
        ]);

        // Assert
        $response->assertStatus(400)
            ->assertJson([
                'code' => 'INVALID_RESET_TOKEN',
                'message' => 'This password reset token is invalid or has expired.',
            ]);

        // Verify password was NOT changed
        $user->refresh();
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }

    /** @test */
    public function user_cannot_reset_password_with_expired_token(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Create token and manually set it as expired (older than 60 minutes)
        $token = Password::broker()->createToken($user);

        DB::table('password_reset_tokens')
            ->where('email', 'test@example.com')
            ->update(['created_at' => now()->subHours(2)]);

        // Act
        $response = $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => $token,
            'password' => 'NewPassword123!',
        ]);

        // Assert
        $response->assertStatus(400)
            ->assertJson([
                'code' => 'INVALID_RESET_TOKEN',
            ]);

        // Verify password was NOT changed
        $user->refresh();
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }

    /** @test */
    public function user_cannot_reset_password_with_wrong_email(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        $token = Password::broker()->createToken($user);

        // Act - Try with wrong email
        $response = $this->postJson('/api/auth/reset-password', [
            'email' => 'wrong@example.com',
            'token' => $token,
            'password' => 'NewPassword123!',
        ]);

        // Assert
        $response->assertStatus(400)
            ->assertJson([
                'code' => 'INVALID_RESET_TOKEN',
            ]);

        // Verify password was NOT changed
        $user->refresh();
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }

    /** @test */
    public function user_cannot_reset_password_with_weak_password(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        $token = Password::broker()->createToken($user);

        // Act - Try with weak password (no special character)
        $response = $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => $token,
            'password' => 'WeakPassword123',
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function password_reset_event_is_fired(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('OldPassword123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        $token = Password::broker()->createToken($user);

        // Fake only the PasswordReset event (after user creation)
        Event::fake([PasswordReset::class]);

        // Act
        $this->postJson('/api/auth/reset-password', [
            'email' => 'test@example.com',
            'token' => $token,
            'password' => 'NewPassword123!',
        ])->assertStatus(200);

        // Assert
        Event::assertDispatched(PasswordReset::class, function ($event) use ($user) {
            return $event->user->id === $user->id;
        });
    }
}
