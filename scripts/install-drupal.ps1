# Install Drupal on Windows (PowerShell)
$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
Set-Location $Root

if (Test-Path ".env") {
    Get-Content ".env" | ForEach-Object {
        if ($_ -match '^\s*([^#][^=]+)=(.*)$') {
            [Environment]::SetEnvironmentVariable($matches[1].Trim(), $matches[2].Trim(), "Process")
        }
    }
}

$POSTGRES_DB = if ($env:POSTGRES_DB) { $env:POSTGRES_DB } else { "drupal" }
$POSTGRES_USER = if ($env:POSTGRES_USER) { $env:POSTGRES_USER } else { "drupal" }
$POSTGRES_PASSWORD = if ($env:POSTGRES_PASSWORD) { $env:POSTGRES_PASSWORD } else { "drupal" }
$WEB_PORT = if ($env:WEB_PORT) { $env:WEB_PORT } else { "8080" }

Write-Host "Starting containers..."
docker compose up -d --build

$Settings = Join-Path $Root "web\sites\default\settings.php"
if (-not (Test-Path $Settings)) {
    Copy-Item (Join-Path $Root "web\sites\default\default.settings.php") $Settings
    Add-Content $Settings @"

`$settings['config_sync_directory'] = '../config/sync';
`$settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: 'local-dev-hash-salt-change-in-production';

`$databases['default']['default'] = [
  'database' => getenv('DRUPAL_DB_NAME') ?: 'drupal',
  'username' => getenv('DRUPAL_DB_USER') ?: 'drupal',
  'password' => getenv('DRUPAL_DB_PASSWORD') ?: 'drupal',
  'host' => getenv('DRUPAL_DB_HOST') ?: 'postgres',
  'port' => getenv('DRUPAL_DB_PORT') ?: '5432',
  'driver' => 'pgsql',
  'prefix' => '',
  'namespace' => 'Drupal\\Core\\Database\\Driver\\pgsql',
];

`$settings['trusted_host_patterns'] = [
  '^localhost$',
  '^127\.0\.0\.1$',
];
"@
}

$FilesDir = Join-Path $Root "web\sites\default\files"
New-Item -ItemType Directory -Force -Path $FilesDir | Out-Null

Write-Host "Installing Drupal..."
docker compose exec -T php vendor/bin/drush site:install standard `
  --root=/var/www/html/web `
  --db-url="pgsql://${POSTGRES_USER}:${POSTGRES_PASSWORD}@postgres:5432/${POSTGRES_DB}" `
  --site-name="Laqta" `
  --site-mail="admin@laqta.local" `
  --account-name="admin" `
  --account-pass="admin" `
  --yes

docker compose exec -T php vendor/bin/drush --root=/var/www/html/web cr

Write-Host "Done. Open http://localhost:$WEB_PORT"
