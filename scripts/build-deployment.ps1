
# Stop the script if an operation fails.
$ErrorActionPreference = "Stop"

# Locate the project root relative to this script.
$projectRoot = Split-Path -Parent $PSScriptRoot

$frontend = Join-Path $projectRoot "frontend"
$backend = Join-Path $projectRoot "backend"
$deployment = Join-Path $projectRoot "deployment"

$publicPackage = Join-Path $deployment "public"
$privatePackage = Join-Path $deployment "private"

# Build the latest version of the Vue frontend.
Write-Host "Building frontend..."

Push-Location $frontend

try {
    npm run build

    if ($LASTEXITCODE -ne 0) {
        throw "Frontend build failed."
    }
}
finally {
    Pop-Location
}

# Remove previously generated deployment files.
if (Test-Path $deployment) {
    Remove-Item $deployment -Recurse -Force
}

# Create the public and private deployment directories.
New-Item -ItemType Directory -Path $publicPackage -Force | Out-Null
New-Item -ItemType Directory -Path $privatePackage -Force | Out-Null

# Copy the compiled frontend files, including .htaccess.
Write-Host "Preparing public files..."

Get-ChildItem (Join-Path $frontend "dist") -Force |
    Copy-Item -Destination $publicPackage -Recurse -Force

# Copy only the public API directory.
Copy-Item (Join-Path $backend "api") `
    -Destination $publicPackage -Recurse -Force

# Create the private configuration directory.
Write-Host "Preparing private files..."

$privateConfig = Join-Path $privatePackage "config"

New-Item -ItemType Directory `
    -Path $privateConfig -Force | Out-Null

# Copy only the configuration files required by production.
# Never copy local database credentials.
$configFiles = @(
    "app.php",
    "database.php",
    "session.php"
)

foreach ($file in $configFiles) {
    Copy-Item (Join-Path $backend "config/$file") `
        -Destination $privateConfig
}

# Copy the internal backend helper files.
Copy-Item (Join-Path $backend "helpers") `
    -Destination $privatePackage -Recurse -Force

# Verify that the required public files exist.
$requiredFiles = @(
    "index.html",
    "favicon.svg",
    ".htaccess",
    "api/bootstrap.php",
    "api/categories.php",
    "api/auth/csrf.php",
    "api/auth/login.php",
    "api/auth/logout.php",
    "api/auth/register.php",
    "api/auth/session.php",
    "api/tasks/list.php",
    "api/tasks/create.php",
    "api/tasks/update.php",
    "api/tasks/complete.php",
    "api/tasks/archive.php",
    "api/tasks/restore.php",
    "api/tasks/delete.php",
    "api/history/list.php",
    "api/history/delete.php",
    "api/history/clear.php"
)

foreach ($file in $requiredFiles) {
    if (-not (Test-Path (Join-Path $publicPackage $file))) {
        throw "Missing required deployment file: $file"
    }
}

# Check for files that should never be deployed.
$unsafeFiles = Get-ChildItem $deployment -Recurse -Force |
    Where-Object {
        $_.Name -in @(".git", "node_modules") -or
        $_.Name -like ".env*" -or
        $_.Name -like "*.local.php" -or
        $_.Name -like "*.sql" -or
        $_.Name -like "*.log"
    }

if ($unsafeFiles) {
    throw "Unsafe files found in deployment package."
}

# Load ZIP support, including hidden files.
Add-Type -AssemblyName System.IO.Compression.FileSystem

$publicZip = Join-Path $deployment "hmt-public.zip"
$privateZip = Join-Path $deployment "hmt-private.zip"

# Create the public and private ZIP archives.
[System.IO.Compression.ZipFile]::CreateFromDirectory(
    $publicPackage,
    $publicZip
)

[System.IO.Compression.ZipFile]::CreateFromDirectory(
    $privatePackage,
    $privateZip
)

Write-Host ""
Write-Host "Deployment packages created successfully!" -ForegroundColor Green
Write-Host "Public package: $publicZip"
Write-Host "Private package: $privateZip"
