# Local Deployment Guide
## Platform Control & Revenue Management System

This guide will help you deploy the platform locally for development and testing.

## Prerequisites

Before starting, ensure you have the following installed:

### Required Software
- **PHP 8.1 or higher** with extensions:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML
  - cURL
  - GD or Imagick (for image processing)
- **Composer** (PHP dependency manager)
- **Node.js 16+ and NPM** (for frontend assets)
- **MySQL 8.0+** or **PostgreSQL 13+**
- **Git** (for version control)

### Optional but Recommended
- **Laravel Valet** (macOS) or **Laragon** (Windows) for easy local development
- **Redis** (for caching and sessions)
- **Mailhog** or **Mailtrap** (for email testing)

## Step 1: Clone and Setup Project

```bash
# Navigate to your development directory
cd /path/to/your/projects

# If you haven't already, initialize the project
# (Skip this if you already have the files)
git init ecommerce-site-php
cd ecommerce-site-php

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

## Step 2: Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit the `.env` file with your local configuration:

```env
# Application Settings
APP_NAME="Platform Control & Revenue Management"
APP_ENV=local
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration (MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=platform_control_revenue_management
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

# Or for PostgreSQL
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=platform_control_revenue_management
# DB_USERNAME=postgres
# DB_PASSWORD=your_postgres_password

# Mail Configuration (for local testing)
MAIL_MAILER=log
MAIL_HOST=localhost
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@localhost"
MAIL_FROM_NAME="${APP_NAME}"

# For testing with Mailhog (optional)
# MAIL_MAILER=smtp
# MAIL_HOST=127.0.0.1
# MAIL_PORT=1025

# Session and Cache
SESSION_DRIVER=file
SESSION_LIFETIME=120
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

# Stripe Configuration (for testing - use test keys)
STRIPE_KEY=pk_test_your_stripe_publishable_key_here
STRIPE_SECRET=sk_test_your_stripe_secret_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here

# Pusher Configuration (optional - for real-time features)
BROADCAST_DRIVER=log
PUSHER_APP_ID=your_pusher_app_id
PUSHER_APP_KEY=your_pusher_app_key
PUSHER_APP_SECRET=your_pusher_app_secret
PUSHER_APP_CLUSTER=mt1

# File Storage
FILESYSTEM_DISK=local
```

## Step 3: Database Setup

### Create Database
```sql
-- For MySQL
CREATE DATABASE platform_control_revenue_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- For PostgreSQL
CREATE DATABASE platform_control_revenue_management;
```

### Run Migrations and Seeders
```bash
# Run database migrations
php artisan migrate

# Seed the database with initial data
php artisan db:seed

# Or run both in one command
php artisan migrate:fresh --seed
```

## Step 4: Storage and Permissions

```bash
# Create storage link for public file access
php artisan storage:link

# Set proper permissions (Linux/macOS)
chmod -R 775 storage bootstrap/cache

# For Windows, ensure the web server has write access to:
# - storage/
# - bootstrap/cache/
# - public/storage/
```

## Step 5: Compile Assets

```bash
# Install and compile frontend assets
npm run build

# Or for development with hot reload
npm run dev
```

## Step 6: Start the Development Server

```bash
# Start Laravel development server
php artisan serve

# The application will be available at:
# http://localhost:8000
```

## Step 7: Access the Platform

### Default User Accounts

After seeding, you can log in with these accounts:

**Admin Account:**
- Email: `admin@bestlinkcollege.edu.ph`
- Password: `admin123`
- Access: Full platform management

**Finance Team:**
- Email: `finance@bestlinkcollege.edu.ph`
- Password: `finance123`
- Access: Financial reports and payout management

**Logistics Partner:**
- Email: `logistics@bestlinkcollege.edu.ph`
- Password: `logistics123`
- Access: Order and delivery management

**Vendor:**
- Email: `vendor@bestlinkcollege.edu.ph`
- Password: `vendor123`
- Access: Product and earnings management

## Step 8: Platform Setup Commands

```bash
# Use the custom setup command for complete initialization
php artisan platform:setup

# View platform statistics
php artisan platform:stats

# Reset platform to initial state (if needed)
php artisan platform:reset
```

## Testing the Platform

### 1. Admin Dashboard
- Go to http://localhost:8000/login
- Login as admin
- Access admin dashboard at http://localhost:8000/admin/dashboard

### 2. Vendor Features
- Login as vendor
- Create products at http://localhost:8000/vendor/products/create
- Submit products for approval
- View earnings and subscription

### 3. Product Approval Workflow
- Login as admin
- Go to pending products
- Approve/reject vendor products
- Test notification system

## Troubleshooting

### Common Issues

**1. Database Connection Error**
```bash
# Check database credentials in .env
# Ensure database server is running
# Test connection:
php artisan tinker
DB::connection()->getPdo();
```

**2. Permission Errors**
```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

**3. Composer Dependencies**
```bash
# Clear composer cache and reinstall
composer clear-cache
composer install --no-cache
```

**4. NPM Build Issues**
```bash
# Clear npm cache and reinstall
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
npm run build
```

**5. Application Key Missing**
```bash
php artisan key:generate
```

## Development Tools

### Useful Artisan Commands
```bash
# Clear all caches
php artisan optimize:clear

# View routes
php artisan route:list

# Run queue worker (for background jobs)
php artisan queue:work

# Run scheduled tasks
php artisan schedule:run

# Generate IDE helper files (if using barryvdh/laravel-ide-helper)
php artisan ide-helper:generate
php artisan ide-helper:models
```

### Database Management
```bash
# Create new migration
php artisan make:migration create_example_table

# Create new seeder
php artisan make:seeder ExampleSeeder

# Rollback migrations
php artisan migrate:rollback

# Reset and reseed database
php artisan migrate:fresh --seed
```

## Next Steps

1. **Configure Stripe**: Set up Stripe test account and add test keys
2. **Email Testing**: Set up Mailhog or Mailtrap for email testing
3. **File Uploads**: Test product image uploads
4. **Real-time Features**: Configure Pusher for live notifications
5. **API Testing**: Test API endpoints with Postman or similar tools

## Production Considerations

When moving to production:
- Change `APP_ENV` to `production`
- Set `APP_DEBUG` to `false`
- Use proper database credentials
- Configure real email service (Resend, Mailgun, etc.)
- Set up proper file storage (AWS S3, etc.)
- Configure Redis for caching and sessions
- Set up queue workers
- Configure proper SSL certificates
- Set up backup strategies

## Support

If you encounter issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Enable debug mode: `APP_DEBUG=true`
3. Clear caches: `php artisan optimize:clear`
4. Check database connections and permissions
5. Verify all environment variables are set correctly
