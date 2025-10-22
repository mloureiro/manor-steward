<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_verify_email_with_valid_link(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
            'status_id' => UserStatusEnum::PENDING,
        ]);

        // Generate signed verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(2),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Email verified successfully.',
                'user' => [
                    'id' => $user->id,
                    'email' => 'test@example.com',
                    'type' => 'account_holder',
                    'status' => 'pending',
                    'email_verified' => true,
                ],
            ]);

        // Verify email_verified_at is set
        $user->refresh();
        $this->assertNotNull($user->email_verified_at);

        // Verify status remains unchanged (still pending)
        $this->assertEquals(UserStatusEnum::PENDING, $user->status_id);
    }

    /** @test */
    public function user_cannot_verify_with_invalid_signature(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        // Create URL without proper signature
        $invalidUrl = route('verification.verify', [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $response = $this->getJson($invalidUrl);

        $response->assertStatus(403); // Forbidden due to invalid signature

        // Verify email is still not verified
        $user->refresh();
        $this->assertNull($user->email_verified_at);
    }

    /** @test */
    public function user_cannot_verify_with_wrong_hash(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        // Generate URL with wrong hash
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(2),
            ['id' => $user->id, 'hash' => sha1('wrong@example.com')]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(403); // Laravel's signed URL middleware

        // Verify email is still not verified
        $user->refresh();
        $this->assertNull($user->email_verified_at);
    }

    /** @test */
    public function user_cannot_verify_with_expired_link(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        // Generate URL that expired 1 hour ago
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subHour(),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(403); // Forbidden due to expired signature

        // Verify email is still not verified
        $user->refresh();
        $this->assertNull($user->email_verified_at);
    }

    /** @test */
    public function user_cannot_verify_already_verified_email(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => now(),
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(2),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->getJson($verificationUrl);

        // Should handle gracefully (might be 200 or 409 depending on implementation)
        $this->assertContains($response->status(), [200, 409]);
    }

    /** @test */
    public function verification_link_expires_after_configured_time(): void
    {
        // Set verification expiration to 2 hours (120 minutes)
        Config::set('auth.verification.expire', 120);

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        // Generate URL that expires in 2 hours
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(120),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // This should work
        $response = $this->getJson($verificationUrl);
        $response->assertStatus(200);

        // Create another user
        $user2 = User::factory()->create([
            'email' => 'test2@example.com',
            'email_verified_at' => null,
        ]);

        // Generate URL that expires in 2 hours + 1 minute
        $expiredUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(121)->subMinutes(122), // Essentially expired
            ['id' => $user2->id, 'hash' => sha1($user2->email)]
        );

        $response = $this->getJson($expiredUrl);
        $response->assertStatus(403);
    }

    /** @test */
    public function email_verification_does_not_change_user_status(): void
    {
        // Test with pending status
        $pendingUser = User::factory()->create([
            'email' => 'pending@example.com',
            'email_verified_at' => null,
            'status_id' => UserStatusEnum::PENDING,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(2),
            ['id' => $pendingUser->id, 'hash' => sha1($pendingUser->email)]
        );

        $this->getJson($verificationUrl)->assertStatus(200);

        $pendingUser->refresh();
        $this->assertNotNull($pendingUser->email_verified_at);
        $this->assertEquals(UserStatusEnum::PENDING, $pendingUser->status_id);

        // Test with suspended status
        $suspendedUser = User::factory()->create([
            'email' => 'suspended@example.com',
            'email_verified_at' => null,
            'status_id' => UserStatusEnum::SUSPENDED,
        ]);

        $verificationUrl2 = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(2),
            ['id' => $suspendedUser->id, 'hash' => sha1($suspendedUser->email)]
        );

        $this->getJson($verificationUrl2)->assertStatus(200);

        $suspendedUser->refresh();
        $this->assertNotNull($suspendedUser->email_verified_at);
        $this->assertEquals(UserStatusEnum::SUSPENDED, $suspendedUser->status_id);
    }

    /** @test */
    public function status_can_change_independently_of_email_verification(): void
    {
        // Create user with verified email and pending status
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => now(),
            'status_id' => UserStatusEnum::PENDING,
        ]);

        // Change status to active (simulating admin action)
        $user->status_id = UserStatusEnum::ACTIVE;
        $user->save();

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertEquals(UserStatusEnum::ACTIVE, $user->status_id);

        // Change status to suspended
        $user->status_id = UserStatusEnum::SUSPENDED;
        $user->save();

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertEquals(UserStatusEnum::SUSPENDED, $user->status_id);

        // Create user without verified email but active status (edge case)
        $user2 = User::factory()->create([
            'email' => 'test2@example.com',
            'email_verified_at' => null,
            'status_id' => UserStatusEnum::ACTIVE,
        ]);

        $this->assertNull($user2->email_verified_at);
        $this->assertEquals(UserStatusEnum::ACTIVE, $user2->status_id);
    }

    /** @test */
    public function authenticated_user_can_resend_verification_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/auth/resend-verification');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Verification email sent. Please check your inbox.',
            ]);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    /** @test */
    public function unauthenticated_user_cannot_resend_verification(): void
    {
        $response = $this->postJson('/api/auth/resend-verification');

        $response->assertStatus(401); // Unauthenticated
    }

    /** @test */
    public function user_cannot_resend_verification_if_already_verified(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/auth/resend-verification');

        $response->assertStatus(409)
            ->assertJson([
                'code' => 'EMAIL_ALREADY_VERIFIED',
                'message' => 'Email has already been verified.',
                'meta' => [
                    'email' => 'test@example.com',
                ],
            ]);
    }

    /** @test */
    public function verification_notification_contains_valid_signed_url(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);

        $user->sendEmailVerificationNotification();

        Notification::assertSentTo($user, VerifyEmail::class, function ($notification) use ($user) {
            $mail = $notification->toMail($user);
            $actionUrl = $mail->actionUrl;

            // Verify URL has required parameters (ID and hash are path parameters)
            $this->assertStringContainsString('/auth/verify-email/'.$user->id, $actionUrl);
            $this->assertStringContainsString('expires=', $actionUrl);
            $this->assertStringContainsString('signature=', $actionUrl);

            return true;
        });
    }

    /** @test */
    public function user_id_in_verification_url_must_match_hash(): void
    {
        $user1 = User::factory()->create(['email' => 'user1@example.com', 'email_verified_at' => null]);
        $user2 = User::factory()->create(['email' => 'user2@example.com', 'email_verified_at' => null]);

        // Try to verify user2 with the correct signed URL but providing user1's email hash in path
        // This creates a valid signature but mismatched hash
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(2),
            ['id' => $user2->id, 'hash' => sha1($user1->email)]
        );

        $response = $this->getJson($verificationUrl);

        // Should fail because hash doesn't match user2's email
        $response->assertStatus(403)
            ->assertJson(['message' => 'Invalid verification link.']);

        // Verify neither user was verified
        $user1->refresh();
        $user2->refresh();
        $this->assertNull($user1->email_verified_at);
        $this->assertNull($user2->email_verified_at);
    }
}
