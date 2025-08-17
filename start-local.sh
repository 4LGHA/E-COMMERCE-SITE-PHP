#!/bin/bash

echo "========================================"
echo "Platform Control & Revenue Management"
echo "Local Development Setup"
echo "========================================"
echo

# Check if .env file exists
if [ ! -f .env ]; then
    echo "Copying .env.example to .env..."
    cp .env.example .env
    echo "Please edit .env file with your database credentials and run this script again."
    exit 1
fi

echo "Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

echo "Installing Node.js dependencies..."
npm install

echo "Generating application key..."
php artisan key:generate

echo "Running database migrations..."
php artisan migrate

echo "Seeding database with initial data..."
php artisan db:seed

echo "Creating storage link..."
php artisan storage:link

echo "Building frontend assets..."
npm run build

echo "Setting proper permissions..."
chmod -R 775 storage bootstrap/cache

echo "Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo
echo "========================================"
echo "Setup complete!"
echo "========================================"
echo
echo "Default login credentials:"
echo "Admin: admin@bestlinkcollege.edu.ph / admin123"
echo "Vendor: vendor@bestlinkcollege.edu.ph / vendor123"
echo "Finance: finance@bestlinkcollege.edu.ph / finance123"
echo "Logistics: logistics@bestlinkcollege.edu.ph / logistics123"
echo
echo "Starting development server..."
echo "The application will be available at: http://localhost:8000"
echo
echo "Press Ctrl+C to stop the server"
echo

php artisan serve
