<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LogoutAllTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_can_logout_from_all_devices(): void
    {
        // Arrange
        $user = User::factory()->create([
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        Sanctum::actingAs($user);

        // Act
        $response = $this->postJson('/api/auth/logout-all');

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Logged out from all devices successfully.',
            ]);
    }

    /** @test */
    public function logout_all_revokes_all_user_tokens(): void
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

        // Act - Logout all using token2
        $response = $this->withHeader('Authorization', 'Bearer '.$token2)
            ->postJson('/api/auth/logout-all');

        // Assert
        $response->assertStatus(200);

        // Verify all tokens were revoked from database
        $this->assertEquals(0, $user->fresh()->tokens()->count());

        // Verify tokens no longer exist in database
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_type' => User::class,
            'tokenable_id' => $user->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_logout_all(): void
    {
        // Act
        $response = $this->postJson('/api/auth/logout-all');

        // Assert
        $response->assertStatus(401);
    }
}
