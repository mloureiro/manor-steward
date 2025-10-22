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
    - **Guest**: Manages own preferences
    - **Guest Representative**: Manages preferences for authorized guests
- Multi-tenancy with property data isolation
- Audit logging for all preference access and modifications

### User Preferences

- Store guest/user selected preferences
- Priority-based fallbacks for single-select fields
- Version history/snapshots

### Guest Representatives

- Manage preferences on behalf of guests
- Can create new guest profiles (no authorization required)
- Must be invited to manage existing guest profiles
- All actions logged in audit trail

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
