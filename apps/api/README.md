# ManorSteward API

**Laravel-based backend API for the ManorSteward digital butler platform.**

This API powers the hierarchical preference management system that enables luxury hotels and estates to capture, remember, and anticipate guest preferences at scale.

---

## Tech Stack

- **Framework**: Laravel 10
- **Language**: PHP 8.2
- **Database**: MariaDB 10.11
- **Architecture**: CQRS with command-based permission checks
- **Infrastructure**: Docker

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

- Granular permission checks per command/action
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

## Next Steps

For implementation planning and architecture decisions, see the main project README.
