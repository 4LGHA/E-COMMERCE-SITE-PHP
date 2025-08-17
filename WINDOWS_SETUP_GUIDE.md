# 🪟 Windows Setup Guide
## Platform Control & Revenue Management System

Complete setup guide for Windows systems.

## ✅ Current Status
- ✅ **Node.js & NPM**: Installed (NPM v10.9.3)
- ❌ **PHP**: Not installed
- ❌ **Composer**: Not installed  
- ❌ **Database**: Not checked

## 📋 Prerequisites Installation

### 1. Install PHP 8.1+

**Option A: Using Chocolatey (Recommended)**
```powershell
# Install Chocolatey first (if not installed)
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://community.chocolatey.org/install.ps1'))

# Install PHP
choco install php --version=8.2.12
```

**Option B: Manual Installation**
1. Download PHP 8.1+ from https://windows.php.net/download/
2. Extract to `C:\php`
3. Add `C:\php` to your PATH environment variable
4. Copy `php.ini-development` to `php.ini`
5. Enable required extensions in `php.ini`:
   ```ini
   extension=curl
   extension=fileinfo
   extension=gd
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=zip
   ```

### 2. Install Composer
```powershell
# Download and run Composer installer
Invoke-WebRequest -Uri https://getcomposer.org/Composer-Setup.exe -OutFile composer-setup.exe
.\composer-setup.exe
```

### 3. Install MySQL (if not installed)

**Option A: Using Chocolatey**
```powershell
choco install mysql
```

**Option B: Manual Installation**
1. Download MySQL from https://dev.mysql.com/downloads/mysql/
2. Run the installer
3. Set root password during installation
4. Start MySQL service

**Option C: Use XAMPP (Easiest)**
```powershell
choco install xampp-81
```

## 🚀 Platform Setup

### Step 1: Verify Prerequisites
```powershell
# Check PHP
php --version

# Check Composer
composer --version

# Check Node.js & NPM (already installed)
node --version
npm --version

# Check MySQL
mysql --version
```

### Step 2: Setup Environment
```powershell
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### Step 3: Configure Database

**Edit `.env` file:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=platform_control_revenue_management
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

**Create Database:**
```powershell
# Connect to MySQL and create database
mysql -u root -p -e "CREATE DATABASE platform_control_revenue_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 4: Install Dependencies
```powershell
# Install PHP dependencies
composer install

# Install Node.js dependencies (already have NPM)
npm install
```

### Step 5: Setup Database
```powershell
# Run migrations
php artisan migrate

# Seed with sample data
php artisan db:seed

# Or run both together
php artisan migrate:fresh --seed
```

### Step 6: Final Setup
```powershell
# Create storage link
php artisan storage:link

# Build frontend assets
npm run build

# Clear caches
php artisan optimize:clear
```

### Step 7: Start Development Server
```powershell
# Start Laravel development server
php artisan serve
```

## 🔑 Access the Platform

Visit: **http://localhost:8000**

### Default Login Accounts:
| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@bestlinkcollege.edu.ph | admin123 |
| **Vendor** | vendor@bestlinkcollege.edu.ph | vendor123 |
| **Finance** | finance@bestlinkcollege.edu.ph | finance123 |
| **Logistics** | logistics@bestlinkcollege.edu.ph | logistics123 |

## 🛠️ Alternative: Use XAMPP

If you prefer an all-in-one solution:

### 1. Install XAMPP
```powershell
# Download from https://www.apachefriends.org/
# Or use Chocolatey
choco install xampp-81
```

### 2. Start Services
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### 3. Setup Project
```powershell
# Navigate to XAMPP htdocs
cd C:\xampp\htdocs

# Clone/copy your project here
# Follow the same setup steps above
```

## 🐛 Troubleshooting

### PHP Not Found
```powershell
# Add PHP to PATH manually
$env:PATH += ";C:\php"

# Or restart PowerShell after installation
```

### Composer Not Found
```powershell
# Restart PowerShell after Composer installation
# Or add to PATH manually
```

### MySQL Connection Error
```powershell
# Check if MySQL service is running
Get-Service -Name MySQL*

# Start MySQL service if stopped
Start-Service -Name MySQL80  # or your MySQL service name
```

### Permission Errors
```powershell
# Run PowerShell as Administrator
# Or set folder permissions for storage and bootstrap/cache
```

## 📁 Quick Commands

```powershell
# Platform commands
php artisan platform:setup     # Complete setup
php artisan platform:stats     # View statistics
php artisan platform:reset     # Reset platform

# Development commands
php artisan migrate:fresh --seed  # Reset database
php artisan optimize:clear        # Clear all caches
npm run dev                       # Development build
npm run build                     # Production build

# Server commands
php artisan serve                 # Start development server
php artisan queue:work            # Process background jobs
```

## 🎯 Next Steps

1. **Install Prerequisites**: PHP, Composer, MySQL
2. **Run Setup Commands**: Follow Step 2-7 above
3. **Test Platform**: Login with different roles
4. **Check Logs**: Monitor `storage/logs/laravel.log`

## 📞 Need Help?

**Common Issues:**
- **PHP not found**: Add to PATH or restart terminal
- **Composer not found**: Restart terminal after installation
- **Database connection**: Check MySQL service is running
- **Permission errors**: Run as Administrator

**Check Installation:**
```powershell
php --version
composer --version
mysql --version
node --version
npm --version
```

---

🎓 **Ready to run the Platform Control & Revenue Management System!**
