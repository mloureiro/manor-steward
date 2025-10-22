# ManorSteward App

NextJS-based frontend application for ManorSteward CMS.

## Initial Setup

If this is a fresh setup without NextJS installed yet:

```bash
# From the project root
bash app/init-nextjs.sh
```

This will create a fresh NextJS application with TypeScript, Tailwind CSS, and App Router in the `app/` directory.

## Configuration

1. Copy `.env.example` to `.env.local` (done automatically by init script):

   ```bash
   cp .env.example .env.local
   ```

2. The environment variables are pre-configured for Docker:
   - API URL: Points to the Laravel API service
   - App name: ManorSteward

## Running with Docker

From the project root:

```bash
# Start all services
docker-compose up -d

# View logs
docker-compose logs -f app

# Stop services
docker-compose down
```

## Development

The NextJS app runs with hot module replacement enabled, so changes will be reflected immediately.

```bash
# Access the container shell
docker-compose exec app sh

# Install new packages
docker-compose exec app npm install [package-name]

# Run linting
docker-compose exec app npm run lint

# Build for production
docker-compose exec app npm run build
```

## App URL

The application is accessible at: `http://localhost:3000`

## Directory Structure

```
app/
├── src/
│   ├── app/           # App Router pages and layouts
│   ├── components/    # React components
│   └── lib/          # Utility functions and helpers
├── public/           # Static assets
└── Dockerfile        # Docker configuration
```

## Features

- TypeScript for type safety
- Tailwind CSS for styling
- App Router (NextJS 13+)
- ESLint for code quality
- Automatic API connection to Laravel backend
