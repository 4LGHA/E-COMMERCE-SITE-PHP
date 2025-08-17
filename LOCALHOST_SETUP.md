# 🚀 Localhost Setup Guide
## Platform Control & Revenue Management System

Quick guide to get the platform running on your local machine.

## ⚡ Quick Start

### Option 1: Automated Setup (Recommended)

**Windows Users:**
```bash
# Double-click or run in Command Prompt
start-local.bat
```

**macOS/Linux Users:**
```bash
# Make executable and run
chmod +x start-local.sh
./start-local.sh
```

### Option 2: Manual Setup

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Setup**
```bash
# Create database (MySQL)
mysql -u root -p -e "CREATE DATABASE platform_control_revenue_management"

# Update .env with your database credentials
# DB_DATABASE=platform_control_revenue_management
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Run migrations and seed data
php artisan migrate --seed
```

4. **Final Setup**
```bash
php artisan storage:link
npm run build
php artisan serve
```

## 🔑 Login Credentials

After setup, access the platform at **http://localhost:8000**

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@bestlinkcollege.edu.ph | admin123 |
| **Vendor** | vendor@bestlinkcollege.edu.ph | vendor123 |
| **Finance** | finance@bestlinkcollege.edu.ph | finance123 |
| **Logistics** | logistics@bestlinkcollege.edu.ph | logistics123 |

## 🎯 Test the Platform

### Admin Dashboard
1. Login as admin
2. Go to `/admin/dashboard`
3. Review pending products
4. Manage users and settings

### Vendor Portal
1. Login as vendor
2. Go to `/vendor/dashboard`
3. Create products at `/vendor/products/create`
4. Submit for approval
5. View earnings and subscription

### Product Workflow
1. Vendor creates product
2. Admin approves/rejects
3. Test notifications (check `storage/logs/laravel.log`)

## 🛠️ Useful Commands

```bash
# Platform commands
php artisan platform:setup     # Complete setup
php artisan platform:stats     # View statistics
php artisan platform:reset     # Reset platform

# Development commands
php artisan migrate:fresh --seed  # Reset database
php artisan optimize:clear        # Clear caches
npm run dev                       # Development build
npm run build                     # Production build
```

## 🔧 Configuration

### Database (.env)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=platform_control_revenue_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Email (Local Testing)
```env
MAIL_MAILER=log  # Emails saved to storage/logs/laravel.log
```

### Stripe (Optional)
```env
STRIPE_KEY=pk_test_your_key
STRIPE_SECRET=sk_test_your_secret
```

## 🐛 Troubleshooting

### Database Connection Error
```bash
# Check .env credentials
# Ensure MySQL is running
# Test connection:
php artisan tinker
DB::connection()->getPdo();
```

### Permission Issues (Linux/macOS)
```bash
chmod -R 775 storage bootstrap/cache
```

### Asset Build Issues
```bash
npm cache clean --force
rm -rf node_modules
npm install
npm run build
```

### Missing App Key
```bash
php artisan key:generate
```

## 📁 Key Directories

```
├── app/Http/Controllers/     # Role-based controllers
├── app/Models/              # Database models
├── app/Services/            # Stripe & Payment services
├── database/migrations/     # Database schema
├── database/seeders/        # Sample data
├── resources/views/         # Blade templates
│   ├── admin/              # Admin dashboard
│   ├── vendor/             # Vendor portal
│   └── layouts/            # Shared layouts
└── routes/web.php          # Application routes
```

## ✨ Features to Test

### ✅ Multi-Role System
- Admin: Full platform management
- Vendor: Product & earnings management
- Finance: Revenue & payout management
- Logistics: Order & delivery management

### ✅ Product Management
- Vendor product submission
- Admin approval workflow
- Image upload handling
- Category management

### ✅ Payment Integration
- Stripe subscription billing
- Commission calculation
- Automated payouts
- Webhook handling

### ✅ Real-time Features
- Email notifications
- Event-driven updates
- Dashboard statistics

## 🚀 Next Steps

1. **Test Core Features**: Login with different roles
2. **Create Products**: Test vendor product submission
3. **Admin Approval**: Test product approval workflow
4. **Check Logs**: Monitor `storage/logs/laravel.log`
5. **Configure Stripe**: Add test keys for payment testing

## 📞 Need Help?

**Check Logs:**
- Laravel: `storage/logs/laravel.log`
- Web server error logs

**Common Commands:**
```bash
php artisan optimize:clear  # Clear all caches
php artisan config:clear    # Clear config cache
php artisan route:clear     # Clear route cache
php artisan view:clear      # Clear view cache
```

**Debug Mode:**
Set `APP_DEBUG=true` in `.env` for detailed error messages.

---

🎓 **Platform Control & Revenue Management System**  
*Developed for Best Link College of the Philippines*
