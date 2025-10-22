# ManorSteward API

**Laravel-based backend API for the ManorSteward digital butler platform.**

This API powers the hierarchical preference management system that enables luxury hotels and estates to capture, remember, and anticipate guest preferences at scale.

---

## Tech Stack

- **Framework**: Laravel 10
- **Language**: PHP 8.2
- **Database**: MariaDB 10.11
- **Architecture**: Domain-first with single-action controllers
- **Infrastructure**: Docker

---

## Architecture

### Domain-First Structure

The API is organized by domain/feature rather than technical layers:

```
app/
├── Auth/
│   ├── Controllers/
│   ├── Exceptions/
│   ├── Requests/
│   └── tests/
├── Preferences/
│   ├── Controllers/
│   ├── Exceptions/
│   └── tests/
└── Hotels/
    └── ...
```

**Benefits:**

- All related code lives together
- Easy to find and understand features
- Clear feature boundaries
- Scales well as the application grows

### Single-Action Controllers

Each controller handles **one and only one** action using Laravel's invokable controller pattern:

```php
class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        // Single responsibility: handle user registration
        $user = User::create([...]);
        event(new Registered($user));
        return response()->json([...], 201);
    }
}
```

**Benefits:**

- Single Responsibility Principle enforced at the controller level
- Clear naming: `RegisterController`, `VerifyEmailController`, `ResendVerificationController`
- Easy to test: one controller = one test suite
- No method naming confusion: always `__invoke()`
- Self-documenting: controller name describes what it does

**Route Definition:**

```php
Route::post('/auth/register', RegisterController::class);
Route::get('/auth/verify-email/{id}/{hash}', VerifyEmailController::class);
```

### Exception-Based Error Handling

All error responses use typed exceptions with error codes:

```php
// Generic HTTP exceptions
throw new ForbiddenException('ACCESS_DENIED', 'You do not have permission');

// Domain-specific exceptions
throw new EmailAlreadyVerifiedException($user->email);
```

**Response format:**

```json
{
    "code": "EMAIL_ALREADY_VERIFIED",
    "message": "Email has already been verified.",
    "meta": {
        "email": "user@example.com"
    }
}
```

**Benefits:**

- Client-friendly error codes
- Consistent error format across the API
- Easy to test (can assert exceptions)
- Centralized error handling in `Handler.php`
- Rich context via `meta` field

---

## Core Capabilities

### Multi-Property Architecture

- **Brands**: Top-level entities (e.g., "Four Seasons", "Ritz-Carlton")
- **Hotels/Properties**: Belong to brands, each with independent preference schemas
- **Schema Templates**: Brand-level templates to simplify multi-property setup
- **Multi-tenancy**: Complete data isolation between properties

### Hierarchical Preference Management

- Infinitely nestable configuration groups
- Configuration items (leaves) with various field types
- Custom reusable field types (shared or duplicated)
- Multi-language support for all content

### Permission System

- Granular permission checks per action/endpoint
- Hierarchical role-based access:
    - **Super Admin**: Full platform access
    - **Brand Admin**: Manages brand and its hotels
    - **Hotel Manager**: Manages assigned hotel(s) schemas
    - **Hotel Staff** (Assigned/General): Read-only guest preference access
    - **Account Holder**: Manages guests and preferences
- Multi-tenancy with property data isolation
- Audit logging for all preference access and modifications

### Account Holder & Guest Management

- **Account Holders**: Registered accounts that manage bookings and guests
- **Guests**: People who will stay at hotels (may or may not have Account Holder accounts)
- Account Holders can create unlimited guests (self, family, friends, clients)
- Account Holders can invite guests to manage their own preferences (shared access)
- **UI Note**: Account Holder interfaces display guests as "Travelers"; Hotel staff interfaces display them as "Guests"

### Preferences

- Store guest preferences for all field types
- Priority-based fallbacks for single-select fields
- Version history/snapshots
- Shared management: Original Account Holder + invited guest both have access

### Staff Access

- **Assigned Staff**: Read-only access to specific guests (VIP handlers, personal concierges)
- **General Staff**: Read-only access to all guests in hotel (housekeeping, room preparation)
- Hotel Managers control staff-to-guest assignments
- All access logged in audit trail

### Admin Features

- Manage groups, items, and field types
- Breaking change detection (warns before structural changes)
- Analytics on preference trends
- Schema templates for multi-property efficiency

### Primary Keys (NanoID)

- Uses **12-character NanoIDs** instead of auto-increment integers
- 72 bits of entropy (~1% collision at 10B entries)
- Models use `HasNanoId` trait for automatic ID generation
- Migrations: `$table->id()` for entity tables

### Enum/Pivot/Lookup Table IDs

**For deterministic enum-backed tables** (e.g., `user_types`, `user_statuses`):

- Use **small positive integers** (`unsignedSmallInteger`)
- Manually assigned IDs (1, 2, 3, etc.) that match PHP enum backing values
- **Custom Blueprint Macros** (defined in `AppServiceProvider`):
    - `$table->enumId()` - Creates primary key for enum/lookup tables
    - `$table->foreignEnumId('column')` - Creates foreign key to enum tables

**Example:**

```php
// Enum/lookup table
Schema::create('user_types', function (Blueprint $table) {
    $table->enumId(); // Creates: unsignedSmallInteger('id')->primary()
    $table->string('value', 50)->unique();
});

DB::table('user_types')->insert([
    ['id' => 1, 'value' => 'account_holder'],
    ['id' => 2, 'value' => 'brand_admin'],
]);

// Entity table with foreign key
Schema::create('users', function (Blueprint $table) {
    $table->string('id', 12)->primary(); // NanoID
    $table->foreignEnumId('type_id'); // Creates: unsignedSmallInteger('type_id')
    $table->foreign('type_id')->references('id')->on('user_types');
});
```

**Benefits:**

- Deterministic IDs enable PHP enum backing (`UserTypeEnum::ACCOUNT_HOLDER = 1`)
- Small storage footprint (2 bytes vs 8 bytes)
- Semantic clarity in migrations

---

## Quick Start

```bash
# From project root, enter API container
docker-compose exec api bash

# Install dependencies
composer install

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# (Optional) Seed sample data
php artisan db:seed
```

---

## Development

```bash
# Run artisan commands
docker-compose exec api php artisan <command>

# Install packages
docker-compose exec api composer require <package>

# Run migrations
docker-compose exec api php artisan migrate

# Run tests
docker-compose exec api php artisan test
```

---

## API Access

The API is accessible at: `http://localhost:3031`

Detailed API documentation, database schema, and implementation patterns will be defined during the implementation phase.

---

## Environment Variables

Key variables in `api/.env`:

```env
APP_NAME=ManorSteward
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:3031

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=manorsteward
DB_USERNAME=manorsteward
DB_PASSWORD=secret
```

---

## API Documentation

### Auto-Generated Documentation (Scramble)

The API uses **[Scramble](https://scramble.dedoc.co/)** for automatic OpenAPI/Swagger documentation generation.

**Features:**

- ✅ Auto-discovers all API routes from Laravel routes
- ✅ Extracts validation rules from FormRequest classes
- ✅ Uses PHPDoc comments for descriptions
- ✅ Interactive Swagger UI playground
- ✅ Zero configuration required

**Access Documentation:**

```
http://localhost:3031/docs/api
```

**How It Works:**

Scramble automatically reads your code to generate documentation:

```php
// app/Auth/Controllers/RegisterController.php
class RegisterController extends Controller
{
    /**
     * Register a new user.
     *
     * Creates a new Account Holder or Brand Admin user and sends
     * a verification email automatically.
     *
     * @tags Authentication
     */
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        // Validation rules are auto-extracted from RegisterRequest
        // Response structure is inferred from the return statement
    }
}
```

**Adding Custom Annotations (Optional):**

For more control over documentation:

```php
use Dedoc\Scramble\Attributes\Response;

class RegisterController extends Controller
{
    /**
     * Register a new user
     *
     * @tags Authentication
     * @operationId registerUser
     */
    #[Response(content: ['message' => 'string', 'user' => 'object'], status: 201)]
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        // ...
    }
}
```

**Configuration (Optional):**

Publish config for customization:

```bash
php artisan vendor:publish --tag=scramble-config
```

Edit `config/scramble.php` to customize:

```php
return [
    'info' => [
        'title' => 'ManorSteward API',
        'description' => 'Digital butler platform API for luxury hotels',
        'version' => '1.0.0',
    ],
];
```

**Benefits:**

- Documentation stays in sync with code automatically
- No manual OpenAPI spec maintenance
- Interactive testing playground for developers
- Standard OpenAPI format (can export to other tools)

---

## Tests

### Test Organization

Tests follow the **domain-first structure**, organized alongside the feature code they test:

```
app/
├── Auth/
│   ├── Commands/
│   ├── Controllers/
│   ├── Handlers/
│   ├── Requests/
│   └── tests/
│       └── features/           # Feature/integration tests
│           ├── RegistrationTest.php
│           ├── EmailVerificationTest.php
│           └── RateLimitingTest.php
├── Preferences/
│   └── tests/
│       └── features/
└── Hotels/
    └── tests/
        └── features/
```

**Benefits:**

- All related code (implementation + tests) lives together
- Easy to find tests for a specific feature
- Clear feature boundaries
- Scales well as the application grows

### Running Tests

**Run all tests:**

```bash
docker-compose exec api php artisan test
```

**Run specific domain:**

```bash
docker-compose exec api php artisan test app/Auth/tests
docker-compose exec api php artisan test app/Preferences/tests
```

**Run specific test file:**

```bash
docker-compose exec api php artisan test app/Auth/tests/features/RegistrationTest.php
```

**Run specific test method:**

```bash
docker-compose exec api php artisan test --filter=account_holder_can_register_with_valid_data
```

**Run with SQLite (faster):**

```bash
docker-compose exec api php artisan test --env=testing
# Ensure phpunit.xml has DB_CONNECTION=sqlite configured
```

### PHPUnit Configuration

The `phpunit.xml` is configured to **auto-discover all domain tests**:

```xml
<testsuites>
    <testsuite name="Unit">
        <directory>tests/Unit</directory>
    </testsuite>
    <testsuite name="Feature">
        <directory>tests/Feature</directory>
        <!-- Auto-discover all domain feature tests -->
        <directory suffix="Test.php">app/*/tests/features</directory>
    </testsuite>
</testsuites>
```

**This means:**

- No need to configure each domain separately
- All `*Test.php` files in `app/*/tests/features/` are automatically included
- New domains are automatically discovered

### Test Structure

**Feature Tests** (`app/*/tests/features/`):

- Test HTTP endpoints and API behavior
- Verify request/response structure
- Test validation rules
- Check database state after operations
- Use `RefreshDatabase` trait for isolated test runs

**Unit Tests** (future: `app/*/tests/unit/`):

- Test individual classes/methods in isolation
- Test business logic without HTTP/database
- Mock dependencies

### Test Conventions

1. **Naming**: Use descriptive snake_case method names

    ```php
    public function account_holder_can_register_with_valid_data(): void
    public function user_cannot_register_with_duplicate_email(): void
    ```

2. **Annotation**: Use `/** @test */` annotation for test methods

3. **Structure**: Follow Arrange-Act-Assert pattern

    ```php
    // Arrange
    $user = User::factory()->create();

    // Act
    $response = $this->postJson('/auth/register', [...]);

    // Assert
    $response->assertStatus(201);
    $this->assertDatabaseHas('users', [...]);
    ```

4. **HTTP Assertions**: Use Laravel's fluent API

    ```php
    $response->assertStatus(200)
        ->assertJsonStructure(['user' => ['id', 'email']])
        ->assertJson(['message' => 'Success']);
    ```

5. **Database**: Verify both response AND database state

    ```php
    $response->assertStatus(201);
    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    ```

6. **Mocking**: Mock external services where appropriate
    ```php
    Event::fake();
    Notification::fake();
    ```

### Test Prerequisites

1. **Database Setup**:
    - Tests use `RefreshDatabase` trait (runs migrations fresh each time)
    - Lookup tables must be seeded in migrations
    - No separate seeder needed for tests

2. **Factories**: Ensure model factories support all required fields

    ```php
    User::factory()->create([
        'type_id' => UserTypeEnum::ACCOUNT_HOLDER,
        'status_id' => UserStatusEnum::PENDING,
    ]);
    ```

3. **Configuration**:
    - Test environment variables in `phpunit.xml`
    - Sanctum configured for API authentication
    - Mail/queue drivers set to `array` for testing

### Writing New Tests

When adding tests for a new feature:

1. **Create test directory**: `app/YourFeature/tests/features/`
2. **Extend TestCase**: `use Tests\TestCase`
3. **Use RefreshDatabase**: `use RefreshDatabase;`
4. **Test happy paths first**: Verify successful operations
5. **Test validation**: All validation rules and error cases
6. **Test edge cases**: Boundary conditions, race conditions
7. **Test permissions**: Ensure authorization works correctly

### Test-Driven Development (TDD)

The recommended workflow:

1. **Write failing tests** that define expected behavior
2. **Run tests** to see them fail (confirms tests work)
3. **Implement feature** to make tests pass
4. **Refactor** while keeping tests green
5. **Commit** when all tests pass

---

## Next Steps

For implementation planning and architecture decisions, see the main project README.
