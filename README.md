# ManorSteward

A modern Content Management System built with Laravel and Next.js, containerized with Docker.

## Tech Stack

- **Backend**: Laravel 10 + PHP 8.2
- **Frontend**: Next.js 14 + TypeScript + Tailwind CSS
- **Database**: MariaDB 10.11
- **Infrastructure**: Docker + Docker Compose

## Project Structure

```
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

## Prerequisites

- Docker and Docker Compose
- Git

## Quick Start

### 1. Clone and Setup

```bash
# Clone the repository
git clone <repository-url>
cd ManorSteward

# Copy environment file
cp .env.example .env

# Review and adjust variables in .env if needed
```

### 2. Start Services

```bash
# Start all services (database, API, frontend)
docker-compose up -d

# View logs
docker-compose logs -f
```

### 3. Initialize Laravel

```bash
# Generate application key
docker-compose exec api php artisan key:generate

# Run database migrations
docker-compose exec api php artisan migrate

# (Optional) Seed database
docker-compose exec api php artisan db:seed
```

### 4. Install Dependencies

```bash
# Install Next.js dependencies
docker-compose exec app npm install
```

### 5. Access the Application

- **Frontend**: http://localhost:3000
- **API**: http://localhost:8000
- **Database**: localhost:3306

## Environment Configuration

The project uses a centralized `.env` file at the root for Docker Compose configuration. Key variables:

```env
# Global Configuration
APP_NAME=ManorSteward
APP_ENV=local
APP_DEBUG=true

# Database
DB_DATABASE=manorsteward
DB_USERNAME=manorsteward
DB_PASSWORD=secret
DB_PORT=3306

# Ports
API_PORT=8000
APP_PORT=3000

# API URL (used by frontend)
NEXT_PUBLIC_API_URL=http://localhost:8000
API_URL=http://localhost:8000
```

These values are automatically injected into the Laravel and Next.js containers via Docker Compose.

## Development Workflow

### Laravel API

```bash
# Run artisan commands
docker-compose exec api php artisan <command>

# Install composer packages
docker-compose exec api composer require <package>

# Run tests
docker-compose exec api php artisan test

# Clear caches
docker-compose exec api php artisan cache:clear
docker-compose exec api php artisan config:clear
```

### Next.js App

```bash
# Install packages
docker-compose exec app npm install <package>

# Run linting
docker-compose exec app npm run lint

# Build for production
docker-compose exec app npm run build
```

### Database

```bash
# Access database
docker-compose exec db mysql -u manorsteward -p

# Create migration
docker-compose exec api php artisan make:migration <name>

# Run migrations
docker-compose exec api php artisan migrate

# Rollback
docker-compose exec api php artisan migrate:rollback
```

## Stopping Services

```bash
# Stop all services
docker-compose down

# Stop and remove volumes (⚠️ deletes database data)
docker-compose down -v
```

## Troubleshooting

### Port Conflicts

If ports 3000, 8000, or 3306 are already in use:

1. Edit `.env` file
2. Change `APP_PORT`, `API_PORT`, or `DB_PORT`
3. Restart services: `docker-compose down && docker-compose up -d`

### Permission Issues

```bash
# Fix Laravel storage permissions
docker-compose exec api chmod -R 755 storage bootstrap/cache
docker-compose exec api chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Issues

Ensure the database is healthy:

```bash
docker-compose ps
docker-compose logs db
```

### Reset Everything

```bash
# Stop services and remove all data
docker-compose down -v

# Remove the containers and images
docker-compose down --rmi all -v

# Start fresh
docker-compose up -d
```

## Additional Documentation

- [API Documentation](./api/README.md)
- [App Documentation](./app/README.md)

## Contributing

1. Create a feature branch
2. Make your changes
3. Test thoroughly
4. Commit with descriptive messages
5. Push and create a pull request

## License

[Your License Here]
