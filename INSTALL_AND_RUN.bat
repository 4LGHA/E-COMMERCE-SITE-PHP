@echo off
echo ========================================
echo Platform Control ^& Revenue Management
echo Complete Installation and Setup
echo ========================================
echo.

echo This script will:
echo 1. Install PHP, Composer, and MySQL (if needed)
echo 2. Setup the Laravel platform
echo 3. Start the development server
echo.

echo ⚠️  IMPORTANT: This script needs Administrator privileges
echo    to install software packages.
echo.

pause

echo.
echo 📦 Step 1: Installing Prerequisites...
echo.

REM Check if running as administrator
net session >nul 2>&1
if %errorLevel% == 0 (
    echo ✅ Running with Administrator privileges
    echo.
    
    REM Run the PowerShell installation script
    powershell -ExecutionPolicy Bypass -File "install-prerequisites.ps1"
    
    if %errorLevel% neq 0 (
        echo ❌ Prerequisites installation failed
        pause
        exit /b 1
    )
    
    echo.
    echo ✅ Prerequisites installed successfully
    echo.
    echo 🔄 Please close this window and run start-local.bat
    echo    in a new Command Prompt (without admin privileges)
    echo.
    pause
    
) else (
    echo ❌ Administrator privileges required for installation
    echo.
    echo Please right-click this file and select "Run as administrator"
    echo.
    pause
    exit /b 1
)
