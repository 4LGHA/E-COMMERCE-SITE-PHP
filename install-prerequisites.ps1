# Platform Control & Revenue Management System
# Prerequisites Installation Script for Windows

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Platform Control & Revenue Management" -ForegroundColor Cyan
Write-Host "Prerequisites Installation" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if running as Administrator
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole] "Administrator")

if (-not $isAdmin) {
    Write-Host "⚠️  This script requires Administrator privileges." -ForegroundColor Yellow
    Write-Host "Please run PowerShell as Administrator and try again." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Right-click PowerShell -> 'Run as Administrator'" -ForegroundColor Yellow
    pause
    exit 1
}

Write-Host "✅ Running with Administrator privileges" -ForegroundColor Green
Write-Host ""

# Function to check if a command exists
function Test-Command($command) {
    try {
        Get-Command $command -ErrorAction Stop
        return $true
    }
    catch {
        return $false
    }
}

# Check current status
Write-Host "🔍 Checking current installation status..." -ForegroundColor Yellow
Write-Host ""

$nodeInstalled = Test-Command "node"
$npmInstalled = Test-Command "npm"
$phpInstalled = Test-Command "php"
$composerInstalled = Test-Command "composer"

Write-Host "Node.js: $(if($nodeInstalled){'✅ Installed'}else{'❌ Not installed'})" -ForegroundColor $(if($nodeInstalled){'Green'}else{'Red'})
Write-Host "NPM: $(if($npmInstalled){'✅ Installed'}else{'❌ Not installed'})" -ForegroundColor $(if($npmInstalled){'Green'}else{'Red'})
Write-Host "PHP: $(if($phpInstalled){'✅ Installed'}else{'❌ Not installed'})" -ForegroundColor $(if($phpInstalled){'Green'}else{'Red'})
Write-Host "Composer: $(if($composerInstalled){'✅ Installed'}else{'❌ Not installed'})" -ForegroundColor $(if($composerInstalled){'Green'}else{'Red'})
Write-Host ""

# Install Chocolatey if not installed
if (-not (Test-Command "choco")) {
    Write-Host "📦 Installing Chocolatey package manager..." -ForegroundColor Yellow
    Set-ExecutionPolicy Bypass -Scope Process -Force
    [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
    iex ((New-Object System.Net.WebClient).DownloadString('https://community.chocolatey.org/install.ps1'))
    
    # Refresh environment variables
    $env:Path = [System.Environment]::GetEnvironmentVariable("Path","Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path","User")
    
    Write-Host "✅ Chocolatey installed successfully" -ForegroundColor Green
    Write-Host ""
} else {
    Write-Host "✅ Chocolatey already installed" -ForegroundColor Green
    Write-Host ""
}

# Install Node.js if not installed
if (-not $nodeInstalled) {
    Write-Host "📦 Installing Node.js..." -ForegroundColor Yellow
    choco install nodejs -y
    Write-Host "✅ Node.js installed successfully" -ForegroundColor Green
    Write-Host ""
} else {
    Write-Host "✅ Node.js already installed" -ForegroundColor Green
    Write-Host ""
}

# Install PHP if not installed
if (-not $phpInstalled) {
    Write-Host "📦 Installing PHP 8.2..." -ForegroundColor Yellow
    choco install php -y
    Write-Host "✅ PHP installed successfully" -ForegroundColor Green
    Write-Host ""
} else {
    Write-Host "✅ PHP already installed" -ForegroundColor Green
    Write-Host ""
}

# Install Composer if not installed
if (-not $composerInstalled) {
    Write-Host "📦 Installing Composer..." -ForegroundColor Yellow
    choco install composer -y
    Write-Host "✅ Composer installed successfully" -ForegroundColor Green
    Write-Host ""
} else {
    Write-Host "✅ Composer already installed" -ForegroundColor Green
    Write-Host ""
}

# Install MySQL
Write-Host "📦 Installing MySQL..." -ForegroundColor Yellow
choco install mysql -y
Write-Host "✅ MySQL installed successfully" -ForegroundColor Green
Write-Host ""

# Refresh environment variables
Write-Host "🔄 Refreshing environment variables..." -ForegroundColor Yellow
$env:Path = [System.Environment]::GetEnvironmentVariable("Path","Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path","User")
Write-Host "✅ Environment variables refreshed" -ForegroundColor Green
Write-Host ""

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Installation Complete!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "📋 Next Steps:" -ForegroundColor Yellow
Write-Host "1. Close this PowerShell window" -ForegroundColor White
Write-Host "2. Open a new PowerShell window (normal, not admin)" -ForegroundColor White
Write-Host "3. Navigate to your project directory" -ForegroundColor White
Write-Host "4. Run: .\start-local.bat" -ForegroundColor White
Write-Host ""

Write-Host "🔑 Default MySQL root password: (empty - just press Enter)" -ForegroundColor Yellow
Write-Host ""

Write-Host "Press any key to exit..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
