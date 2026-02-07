# Fix Laravel storage and database permissions on Windows
# Run this in PowerShell from the project folder: .\fix-permissions.ps1
# If you get "Access denied", run PowerShell as Administrator and try again.

$projectRoot = $PSScriptRoot
$storagePath = Join-Path $projectRoot "storage"
$databasePath = Join-Path $projectRoot "database"
$logFile = Join-Path $projectRoot "storage\logs\laravel.log"
$sqliteFile = Join-Path $projectRoot "database\database.sqlite"

Write-Host "Fixing permissions for: $projectRoot" -ForegroundColor Cyan

# Remove read-only attribute from storage (recursive)
if (Test-Path $storagePath) {
    Get-ChildItem -Path $storagePath -Recurse -Force -ErrorAction SilentlyContinue | ForEach-Object {
        attrib -R $_.FullName 2>$null
    }
    Write-Host "  [OK] storage\" -ForegroundColor Green
}

# Remove read-only from database folder and SQLite file
if (Test-Path $databasePath) {
    Get-ChildItem -Path $databasePath -Recurse -Force -ErrorAction SilentlyContinue | ForEach-Object {
        attrib -R $_.FullName 2>$null
    }
    if (Test-Path $sqliteFile) {
        attrib -R $sqliteFile 2>$null
        Write-Host "  [OK] database\database.sqlite" -ForegroundColor Green
    }
    Write-Host "  [OK] database\" -ForegroundColor Green
}

# If laravel.log exists and might be locked, remove it so Laravel can recreate it
if (Test-Path $logFile) {
    try {
        Remove-Item $logFile -Force -ErrorAction Stop
        Write-Host "  [OK] Removed old laravel.log (Laravel will recreate)" -ForegroundColor Green
    } catch {
        Write-Host "  [!!] Could not remove laravel.log - close any app using it and run again" -ForegroundColor Yellow
    }
}

Write-Host "`nDone. Restart: php artisan serve" -ForegroundColor Cyan
