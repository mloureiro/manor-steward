#!/bin/bash

# This script initializes a new Laravel project in the api directory
# Run this from the project root: bash api/init-laravel.sh

echo "Initializing Laravel project..."

# Check if composer.json already exists
if [ -f "api/composer.json" ]; then
    echo "Laravel project already exists. Skipping initialization."
    exit 0
fi

# Create temporary directory
TMP_DIR=$(mktemp -d)

# Install Laravel in temporary directory
echo "Installing Laravel..."
composer create-project --prefer-dist laravel/laravel "$TMP_DIR" "^10.0"

# Move Laravel files to api directory (excluding the Docker files we already created)
echo "Moving Laravel files..."
rsync -av --exclude='docker' --exclude='Dockerfile' --exclude='.dockerignore' --exclude='init-laravel.sh' "$TMP_DIR/" api/

# Clean up
rm -rf "$TMP_DIR"

# Copy .env.example to .env
cp api/.env.example api/.env

echo "Laravel project initialized successfully!"
echo "Next steps:"
echo "1. Run: docker-compose up -d"
echo "2. Generate application key: docker-compose exec api php artisan key:generate"
echo "3. Run migrations: docker-compose exec api php artisan migrate"
