<?php

namespace App\Auth\Tests\Features;

use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function account_holder_can_register_with_valid_data(): void
    {
        Event::fake([Registered::class]);

        $response = $this->postJson('/api/auth/register', [
            'email' => 'john@example.com',
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => ['id', 'email', 'type', 'status', 'email_verified'],
            ])
            ->assertJson([
                'message' => 'Registration successful. Please check your email to verify your account.',
                'user' => [
                    'email' => 'john@example.com',
                    'type' => 'account_holder',
                    'status' => 'pending',
                    'email_verified' => false,
                ],
            ]);

        // Verify user was created in database
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER->value,
            'status_id' => UserStatusEnum::PENDING->value,
        ]);

        // Verify email verification is null initially
        $user = User::where('email', 'john@example.com')->first();
        $this->assertNull($user->email_verified_at);

        // Verify Registered event was dispatched (triggers verification email)
        Event::assertDispatched(Registered::class, function ($event) use ($user) {
            return $event->user->id === $user->id;
        });
    }

    /** @test */
    public function brand_admin_can_register_with_valid_data(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'admin@fourseasons.com',
            'password' => 'AdminPass456!',
            'type' => 'brand_admin',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'user' => [
                    'email' => 'admin@fourseasons.com',
                    'type' => 'brand_admin',
                    'status' => 'pending',
                    'email_verified' => false,
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@fourseasons.com',
            'type_id' => UserTypeEnum::BRAND_ADMIN->value,
            'status_id' => UserStatusEnum::PENDING->value,
        ]);
    }

    /** @test */
    public function hotel_manager_cannot_self_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'manager@hotel.com',
            'password' => 'SecurePass123!',
            'type' => 'hotel_manager',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['type'])
            ->assertJson([
                'errors' => [
                    'type' => ['The selected type is invalid. Only account_holder and brand_admin can self-register.'],
                ],
            ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'manager@hotel.com',
        ]);
    }

    /** @test */
    public function hotel_staff_cannot_self_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'staff@hotel.com',
            'password' => 'SecurePass123!',
            'type' => 'hotel_staff',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['type'])
            ->assertJson([
                'errors' => [
                    'type' => ['The selected type is invalid. Only account_holder and brand_admin can self-register.'],
                ],
            ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'staff@hotel.com',
        ]);
    }

    /** @test */
    public function user_cannot_register_with_duplicate_email(): void
    {
        // Create existing user
        User::factory()->create([
            'email' => 'existing@example.com',
            'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
        ]);

        $response = $this->postJson('/api/auth/register', [
            'email' => 'existing@example.com',
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email'])
            ->assertJson([
                'errors' => [
                    'email' => ['The email has already been taken.'],
                ],
            ]);
    }

    /** @test */
    public function user_cannot_register_with_invalid_email_format(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'not-an-email',
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function user_cannot_register_with_weak_password_missing_uppercase(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'weakpass123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password'])
            ->assertJson([
                'errors' => [
                    'password' => ['The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.'],
                ],
            ]);
    }

    /** @test */
    public function user_cannot_register_with_weak_password_missing_lowercase(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'WEAKPASS123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function user_cannot_register_with_weak_password_missing_number(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'WeakPassword!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function user_cannot_register_with_weak_password_missing_special_char(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'WeakPassword123',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function user_cannot_register_with_password_too_short(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'Pass1!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function user_cannot_register_without_type(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['type'])
            ->assertJson([
                'errors' => [
                    'type' => ['The type field is required.'],
                ],
            ]);
    }

    /** @test */
    public function user_cannot_register_with_invalid_type(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => 'SecurePass123!',
            'type' => 'invalid_type',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['type']);
    }

    /** @test */
    public function registration_requires_all_fields(): void
    {
        $response = $this->postJson('/api/auth/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password', 'type']);
    }

    /** @test */
    public function email_is_trimmed_and_normalized(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email' => '  JOHN@EXAMPLE.COM  ',
            'password' => 'SecurePass123!',
            'type' => 'account_holder',
        ]);

        $response->assertStatus(201);

        // Email should be stored in lowercase without spaces
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
        ]);
    }

    /** @test */
    public function password_is_hashed_in_database(): void
    {
        $plainPassword = 'SecurePass123!';

        $response = $this->postJson('/api/auth/register', [
            'email' => 'test@example.com',
            'password' => $plainPassword,
            'type' => 'account_holder',
        ]);

        $response->assertStatus(201);

        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user, 'User should be created');

        // Password should not be stored in plain text
        $this->assertNotEquals($plainPassword, $user->password);

        // Password should be hashed (bcrypt starts with $2y$)
        $this->assertStringStartsWith('$2y$', $user->password);
    }
}
