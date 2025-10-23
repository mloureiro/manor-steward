<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_can_logout(): void
    {
        // Arrange
        $user = User::factory()->create([
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        Sanctum::actingAs($user);

        // Act
        $response = $this->postJson('/api/auth/logout');

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Logged out successfully.',
            ]);
    }

    /** @test */
    public function logout_revokes_current_token_only(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Create multiple tokens (simulate multiple devices)
        $token1 = $user->createToken('device-1')->plainTextToken;
        $token2 = $user->createToken('device-2')->plainTextToken;
        $token3 = $user->createToken('device-3')->plainTextToken;

        $this->assertEquals(3, $user->tokens()->count());

        // Act - Logout using token2
        $response = $this->withHeader('Authorization', 'Bearer '.$token2)
            ->postJson('/api/auth/logout');

        // Assert
        $response->assertStatus(200);

        // Verify only token2 was revoked
        $this->assertEquals(2, $user->fresh()->tokens()->count());

        // Verify token1 and token3 still work
        $this->withHeader('Authorization', 'Bearer '.$token1)
            ->postJson('/api/auth/logout')
            ->assertStatus(200);

        $this->withHeader('Authorization', 'Bearer '.$token3)
            ->postJson('/api/auth/logout')
            ->assertStatus(200);
    }

    /** @test */
    public function other_tokens_remain_valid_after_logout(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        // Login from two devices
        $response1 = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        $response2 = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        $token1 = $response1->json('token');
        $token2 = $response2->json('token');

        // Act - Logout using token1
        $this->withHeader('Authorization', 'Bearer '.$token1)
            ->postJson('/api/auth/logout')
            ->assertStatus(200);

        // Assert - Token2 should still be valid
        $this->withHeader('Authorization', 'Bearer '.$token2)
            ->postJson('/api/auth/logout')
            ->assertStatus(200);
    }

    /** @test */
    public function unauthenticated_user_cannot_logout(): void
    {
        // Act
        $response = $this->postJson('/api/auth/logout');

        // Assert
        $response->assertStatus(401);
    }

    /** @test */
    public function revoked_token_cannot_access_protected_endpoints(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('SecurePass123!'),
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        $token = $response->json('token');

        // Verify token exists in database
        $this->assertEquals(1, $user->tokens()->count());

        // Act - Logout (revoke token)
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/logout')
            ->assertStatus(200);

        // Assert - Token should be deleted from database
        $this->assertEquals(0, $user->fresh()->tokens()->count());
    }
}
