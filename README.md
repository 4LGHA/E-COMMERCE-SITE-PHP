# Platform Control & Revenue Management System

A comprehensive multi-role platform built for Best Link College of the Philippines using Laravel, featuring Admin, Vendor, Logistics Partner, and Finance Team dashboards with real-time features, payment processing, and advanced reporting capabilities.

## Features

### Multi-Role System
- **Admin**: Complete platform management, user oversight, product approval, commission management
- **Vendor**: Product management, earnings tracking, subscription handling, dispute management
- **Logistics Partner**: Delivery management, order tracking, real-time status updates
- **Finance Team**: Financial reporting, payout processing, transaction monitoring

### Core Functionality
- Laravel Breeze authentication with role-based access control
- Stripe integration for payments and subscriptions
- Real-time notifications via Laravel Echo + Pusher
- Email notifications via Resend API
- Responsive design with TailwindCSS
- Comprehensive reporting and analytics

## Technology Stack

- **Backend**: Laravel 10.x (PHP 8.1+)
- **Frontend**: Blade Templates + TailwindCSS
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Breeze/Fortify
- **Payments**: Stripe
- **Real-time**: Laravel Echo + Pusher
- **Email**: Laravel Mail + Resend API
- **Authorization**: Laravel Gates/Policies + Spatie Permission

## Prerequisites

Before setting up the project, ensure you have the following installed:

- PHP 8.1 or higher
- Composer
- Node.js and NPM
- MySQL or PostgreSQL
- Git

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ecommerce-site-php
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your `.env` file**
   Update the following variables in your `.env` file:
   ```env
   # Database Configuration
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=platform_control_revenue_management
   DB_USERNAME=your_username
   DB_PASSWORD=your_password

   # Stripe Configuration
   STRIPE_KEY=your_stripe_publishable_key
   STRIPE_SECRET=your_stripe_secret_key
   STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret

   # Pusher Configuration
   PUSHER_APP_ID=your_pusher_app_id
   PUSHER_APP_KEY=your_pusher_app_key
   PUSHER_APP_SECRET=your_pusher_app_secret
   PUSHER_APP_CLUSTER=your_pusher_cluster

   # Resend API Configuration
   RESEND_API_KEY=your_resend_api_key
   ```

6. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## User Roles

### Admin
- Access: `/admin/*`
- Capabilities: Full platform management, user management, product approval, commission settings

### Vendor
- Access: `/vendor/*`
- Capabilities: Product management, earnings tracking, subscription management, dispute handling

### Logistics Partner
- Access: `/logistics/*`
- Capabilities: Order management, delivery tracking, status updates

### Finance Team
- Access: `/finance/*`
- Capabilities: Financial reporting, payout processing, transaction monitoring

## Key Features

### Authentication & Authorization
- Role-based access control with Laravel Gates and Policies
- Automatic role assignment and dashboard redirection
- Secure middleware protection for all routes

### Payment Processing
- Stripe integration for vendor subscriptions
- Automatic commission calculations
- Secure webhook handling for payment events

### Real-time Features
- Laravel Echo + Pusher for instant notifications
- Live status updates across all modules
- Real-time dashboard updates

### Email Notifications
- Resend API integration for transactional emails
- Automated notifications for approvals, payouts, disputes
- Delivery status change notifications

### Reporting & Analytics
- Comprehensive financial reports
- Vendor earnings and payout history
- Real-time KPI dashboard for admins

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Queue Workers (for production)
```bash
php artisan queue:work
```

## Deployment

1. Set `APP_ENV=production` in your `.env` file
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Run `php artisan view:cache`
5. Set up queue workers for background job processing
6. Configure your web server (Apache/Nginx)

## API Endpoints

### Webhooks
- `POST /webhooks/stripe` - Stripe webhook handler

### Authentication
- `GET /login` - Login page
- `POST /login` - Login processing
- `GET /register` - Registration page
- `POST /register` - Registration processing

## Security

- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating
- Role-based access control
- Secure payment processing via Stripe

## Support

For support and questions, please contact the development team or create an issue in the repository.

## License

This project is proprietary software developed for Best Link College of the Philippines.
