@echo off
echo ========================================
echo Platform Control ^& Revenue Management
echo Local Development Setup
echo ========================================
echo.

REM Check if prerequisites are installed
echo 🔍 Checking prerequisites...

where php >nul 2>&1
if %errorLevel% neq 0 (
    echo ❌ PHP not found
    echo.
    echo Please run INSTALL_AND_RUN.bat first to install prerequisites
    pause
    exit /b 1
)

where composer >nul 2>&1
if %errorLevel% neq 0 (
    echo ❌ Composer not found
    echo.
    echo Please run INSTALL_AND_RUN.bat first to install prerequisites
    pause
    exit /b 1
)

where npm >nul 2>&1
if %errorLevel% neq 0 (
    echo ❌ NPM not found
    echo.
    echo Please install Node.js first
    pause
    exit /b 1
)

echo ✅ All prerequisites found
echo.

echo Checking if .env file exists...
if not exist .env (
    echo Copying .env.example to .env...
    copy .env.example .env
    echo.
    echo ⚠️  Please edit .env file with your database credentials:
    echo    - Set DB_PASSWORD to your MySQL root password
    echo    - Save the file and run this script again
    echo.
    pause
    exit /b 1
)

echo Installing PHP dependencies...
composer install --no-dev --optimize-autoloader

echo Installing Node.js dependencies...
npm install

echo Generating application key...
php artisan key:generate

echo Running database migrations...
php artisan migrate

echo Seeding database with initial data...
php artisan db:seed

echo Creating storage link...
php artisan storage:link

echo Building frontend assets...
npm run build

echo Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo ========================================
echo Setup complete!
echo ========================================
echo.
echo Default login credentials:
echo Admin: admin@bestlinkcollege.edu.ph / admin123
echo Vendor: vendor@bestlinkcollege.edu.ph / vendor123
echo Finance: finance@bestlinkcollege.edu.ph / finance123
echo Logistics: logistics@bestlinkcollege.edu.ph / logistics123
echo.
echo Starting development server...
echo The application will be available at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.

php artisan serve
