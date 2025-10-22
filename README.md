# ManorSteward

**The Digital Butler for Luxury Hospitality**

ManorSteward transforms luxury hospitality experiences by enabling hotels and estates to anticipate guest needs, deliver bespoke experiences at scale, and create the deep personalization that defines modern luxury.

## Project Context

**Market Opportunity:**
According to Bain & Company's European Luxury Industry Report 2024, over 60% of luxury market growth through 2030 will come from consumers seeking immersive, personalized experiences. ManorSteward positions luxury properties to capture this growth through technology-enabled, scalable personalization.

**Strategic Positioning:**
"The future of luxury will not be defined by ownership of goods, but by the depth of experiences and the ability of brands to translate personal values into concrete gestures." — Bain & Company

ManorSteward embodies this vision, transforming luxury hospitality from transactional service into anticipatory care.

## The Vision

The future of luxury is no longer about possession—it's about **personalized, meaningful experiences**. Today's luxury consumers demand:

- **Authenticity & Exclusivity**: 71% value spending aligned with their lifestyle (Euromonitor International)
- **Experience over Ownership**: 55% of high-income consumers prefer experiences over goods
- **Better Service**: 56% are unsatisfied with current luxury experiences (Boston Consulting Group)

ManorSteward bridges this gap by capturing, remembering, and anticipating guest preferences—transforming hospitality from reactive service to proactive care.

## What It Does

**For Luxury Hotels & Estates:**

- Capture infinitely detailed guest preferences (room temperature, scent, lighting, amenities, dietary needs, etc.)
- Remember every guest's preferences across all visits
- Scale white-glove personalized service beyond human memory limits
- Differentiate through authentic, data-driven guest experiences
- Multi-property management with brand-level coordination

**For Guests:**

- Mobile-first preference management (set once, experience everywhere)
- Priority-based preferences with graceful fallbacks
- Multilingual support for international travelers
- Version history across stays
- Authorize representatives to manage preferences on their behalf

**For Guest Representatives:**

- Manage preferences for multiple guests (e.g., executive assistants, travel agents, family members)
- Create new guest profiles and set their preferences
- Request access to manage existing guests (requires guest approval)

**For Hotel Staff:**

- View assigned guest preferences to fulfill them (VIP handlers, concierges)
- General staff access for operational needs (housekeeping, room preparation)
- Read-only access with full audit trails

**For Management:**

- Brand-level administration across multiple properties
- Property-specific configuration and analytics
- Schema templates to simplify multi-property setup
- Staff-to-guest assignment management (privacy controls)

## User Roles & Access Levels

ManorSteward supports a hierarchical role system designed for multi-property luxury hospitality operations:

### Platform Level

**Super Admin**

- Full platform access
- Manages brands, hotels, and all configurations
- System-wide oversight

### Brand Level

**Brand Admin**

- Manages a brand (e.g., "Four Seasons Global")
- Creates and manages hotels under their brand
- Assigns Hotel Managers to properties
- Creates schema templates for brand consistency

### Hotel Level

**Hotel Manager**

- Manages one or more hotels (assigned by Brand Admin)
- Creates and edits preference schemas for their hotel(s)
- Views analytics and preference trends
- Assigns Staff to Guest access (privacy controls)

**Hotel Staff** (Two Access Patterns)

- **Assigned Staff**: Read-only access to specific assigned guests (VIP handlers, personal concierges)
- **General Staff**: Read-only access to all guests in the hotel (housekeeping, cleaners, room preparation)
- All access logged in audit trail

### Guest Level

**Guest**

- The person visiting the hotel
- Can view and edit their own preferences
- Can authorize Guest Representatives to manage their preferences
- May never directly use the app (preferences managed by Representative)

**Guest Representative**

- Sets preferences on behalf of one or more guests
- Can create new guest profiles (no permission required)
- Must be invited by guest to manage existing guest profiles
- Examples: Executive assistants, travel agents, family members, personal staff
- All actions logged in audit trail

### Security & Privacy

- **VIP Protection**: Hotel Managers control which Staff can access which Guests (celebrity privacy)
- **Audit Logging**: All preference views and changes tracked with actor information
- **Guest Authorization**: Existing guests must explicitly authorize Representatives
- **Multi-tenancy**: Property data isolation

---

## Tech Stack

- **Backend**: Laravel 10 + PHP 8.2
- **Frontend**: Next.js 14 + TypeScript + Tailwind CSS (Mobile-first)
- **Database**: MariaDB 10.11
- **Infrastructure**: Docker + Docker Compose

## Project Structure

```text
ManorSteward/
├── api/              # Laravel API backend
│   ├── app/          # Application code
│   ├── config/       # Configuration files
│   ├── database/     # Migrations and seeders
│   ├── docker/       # Docker configuration (nginx, supervisor)
│   └── routes/       # API routes
├── app/              # Next.js frontend
│   ├── src/          # Source code
│   │   └── app/      # App Router pages
│   └── public/       # Static assets
└── docker-compose.yml # Docker services configuration
```

## Core Capabilities

### Infinitely Hierarchical Preferences

Configure anything from broad categories (room ambiance) to minute details (pillow firmness, water temperature range), with unlimited nesting depth and intelligent conditional logic.

### Priority-Based Fallbacks

Guests specify ranked preferences (e.g., "Lavender scent, if unavailable then Rose, if unavailable then Unscented") ensuring graceful degradation when exact matches aren't possible.

### Multi-language & Multi-tenant

Full internationalization support with clean separation between properties, perfect for hotel groups operating globally.

### Smart Field Types

- Built-in types: number, text, boolean, slider, single/multi-select, color picker
- Custom reusable types: Share field definitions (e.g., "Scent Library") across properties or duplicate for custom variations
- Validation rules: Min/max ranges, custom constraints
- Conditional visibility: Show/hide fields based on other selections

### CQRS Architecture with Granular Permissions

Command-based architecture with per-command permission checks, enabling fine-grained access control for staff roles.

### Analytics Ready

Track preference trends, identify unmet needs, and discover opportunities for service enhancement.

---

**For detailed technical documentation:**

- [Backend Architecture & API](./api/README.md)
- [Frontend Implementation](./app/README.md)

## Quick Start

```bash
# 1. Clone and setup
git clone <repository-url>
cd ManorSteward
cp .env.example .env

# 2. Start services
docker-compose up -d

# 3. Initialize backend
docker-compose exec api php artisan key:generate
docker-compose exec api php artisan migrate

# 4. Install frontend dependencies
docker-compose exec app npm install

# 5. Access the application
# APP: http://localhost:3030
# API: http://localhost:3031
```

**Environment Configuration:**
Edit `.env` for database credentials, ports, and API URLs. See detailed setup instructions in [api/README.md](./api/README.md) and [app/README.md](./app/README.md).

## Development

```bash
# Laravel API
docker-compose exec api php artisan <command>
docker-compose exec api composer require <package>

# Next.js Frontend
docker-compose exec app npm install <package>
docker-compose exec app npm run lint

# Database
docker-compose exec db mysql -u manorsteward -p
docker-compose exec api php artisan migrate
```

**Detailed development workflows, testing strategies, and architecture documentation:**

- [Backend Development Guide](./api/README.md)
- [Frontend Development Guide](./app/README.md)
