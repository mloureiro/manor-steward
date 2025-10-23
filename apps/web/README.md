# ManorSteward Web App

**Next.js 14 mobile-first web app for the ManorSteward digital butler platform.**

This web app provides two distinct interfaces: an **Admin Panel** for managing preference configurations and an **End-User Experience** for guests to set their personal preferences.

---

## Tech Stack

- **Framework**: Next.js 14 with App Router
- **Language**: TypeScript
- **Styling**: Vanilla Extract + Radix UI
- **Design**: Mobile-first, responsive
- **Infrastructure**: Docker

### Styling Approach

**Vanilla Extract + Radix UI** for a design system-first architecture:

- **Radix UI**: Headless, accessible UI primitives (unstyled components)
- **Vanilla Extract**: Type-safe CSS-in-TypeScript with zero runtime overhead
- **Design Tokens**: All colors, spacing, typography defined as TypeScript objects
- **Component Library**: Pre-styled components consume design tokens
- **App Code**: Style-free—imports only UI components

This approach ensures 100% style encapsulation with no ad-hoc CSS in the codebase. All styling decisions live in the UI layer, providing type safety and preventing CSS sprawl.

#### Dual-Theme Architecture

The application supports two distinct visual themes:

**Luxury Theme** (User-facing)

- Warm, sophisticated color palette (creams, beiges, black, coral accents)
- Serif fonts for headings/branding, elegant sans-serif for UI
- Understated luxury aesthetic

**Admin Theme** (Backoffice)

- Cool, functional palette (grays, blues)
- Modern sans-serif throughout
- Efficient, clear interface

Shared tokens (spacing, breakpoints, shadows, borders, z-index) ensure consistency across both themes.

---

## Core Capabilities

### Admin Panel

- Manage configuration groups (hierarchical)
- Manage configuration items/leaves
- Create and manage custom field types
- View analytics on preference trends
- Breaking change warnings

### End-User Preferences

- Browse preference hierarchy
- Set personal preferences with various field types
- Priority-based fallbacks for single-select preferences
- Multi-language support
- Version history

### Field Types

Support for various input types including:

- Number, text, boolean
- Slider/range
- Single-select (with priority ordering)
- Multi-select
- Color picker
- Custom admin-defined types

---

## Quick Start

```bash
# From project root
docker-compose up -d

# Access app container
docker-compose exec app sh

# Install dependencies (if not already installed)
npm install
```

---

## Development

The web app runs with hot module replacement in development mode.

```bash
# Web app is automatically started by Docker
# Access at: http://localhost:3030

# View logs
docker-compose logs -f app

# Install packages
docker-compose exec app npm install <package-name>

# Run linting
docker-compose exec app npm run lint

# Build for production
docker-compose exec app npm run build
```

---

## Environment Variables

```env
# .env.local
NEXT_PUBLIC_API_URL=http://localhost:3031
```

---

## Next Steps

For implementation planning, component architecture, and state management decisions, these will be defined during the implementation phase.
