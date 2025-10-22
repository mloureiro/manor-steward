#!/bin/bash

# This script initializes a new NextJS project in the app directory
# Run this from the project root: bash app/init-nextjs.sh

echo "Initializing NextJS project..."

# Check if package.json already exists
if [ -f "app/package.json" ]; then
    echo "NextJS project already exists. Skipping initialization."
    exit 0
fi

# Create temporary directory with lowercase name
TMP_DIR=$(mktemp -d -t nextjs-tmp-XXXXXX | tr '[:upper:]' '[:lower:]')

# Create NextJS app in temporary directory
echo "Creating NextJS app..."
npx create-next-app@latest "$TMP_DIR" --typescript --tailwind --eslint --app --src-dir --import-alias "@/*" --no-git

# Move NextJS files to app directory (excluding the Docker files we already created)
echo "Moving NextJS files..."
rsync -av --exclude='Dockerfile' --exclude='.dockerignore' --exclude='init-nextjs.sh' --exclude='.env.example' "$TMP_DIR/" app/

# Clean up
rm -rf "$TMP_DIR"

# Copy .env.example to .env.local
cp app/.env.example app/.env.local

echo "NextJS project initialized successfully!"
echo "Next steps:"
echo "1. Run: docker-compose up -d"
echo "2. Access the app at: http://localhost:3000"
