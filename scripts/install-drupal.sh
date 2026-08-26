#!/usr/bin/env bash
# Install Drupal into the Docker Compose stack (first-time setup).
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if [ -f .env ]; then
  set -a
  # shellcheck source=/dev/null
  source .env
  set +a
fi

POSTGRES_DB="${POSTGRES_DB:-drupal}"
POSTGRES_USER="${POSTGRES_USER:-drupal}"
POSTGRES_PASSWORD="${POSTGRES_PASSWORD:-drupal}"
DRUPAL_SITE_NAME="${DRUPAL_SITE_NAME:-Laqta}"
DRUPAL_SITE_MAIL="${DRUPAL_SITE_MAIL:-admin@laqta.local}"
DRUPAL_ADMIN_USER="${DRUPAL_ADMIN_USER:-admin}"
DRUPAL_ADMIN_PASS="${DRUPAL_ADMIN_PASS:-admin}"

echo "Starting containers..."
docker compose up -d --build

SETTINGS="$ROOT/web/sites/default/settings.php"
if [ ! -f "$SETTINGS" ]; then
  cp "$ROOT/web/sites/default/default.settings.php" "$SETTINGS"
  cat >> "$SETTINGS" <<'PHP'

$settings['config_sync_directory'] = '../config/sync';
$settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: 'local-dev-hash-salt-change-in-production';

$databases['default']['default'] = [
  'database' => getenv('DRUPAL_DB_NAME') ?: 'drupal',
  'username' => getenv('DRUPAL_DB_USER') ?: 'drupal',
  'password' => getenv('DRUPAL_DB_PASSWORD') ?: 'drupal',
  'host' => getenv('DRUPAL_DB_HOST') ?: 'postgres',
  'port' => getenv('DRUPAL_DB_PORT') ?: '5432',
  'driver' => 'pgsql',
  'prefix' => '',
  'namespace' => 'Drupal\\Core\\Database\\Driver\\pgsql',
];

$settings['trusted_host_patterns'] = [
  '^localhost$',
  '^127\.0\.0\.1$',
];

PHP
fi

mkdir -p "$ROOT/web/sites/default/files"
chmod 777 "$ROOT/web/sites/default/files" 2>/dev/null || true

echo "Installing Drupal site..."
docker compose exec -T php vendor/bin/drush site:install standard \
  --root=/var/www/html/web \
  --db-url="pgsql://${POSTGRES_USER}:${POSTGRES_PASSWORD}@postgres:5432/${POSTGRES_DB}" \
  --site-name="$DRUPAL_SITE_NAME" \
  --site-mail="$DRUPAL_SITE_MAIL" \
  --account-name="$DRUPAL_ADMIN_USER" \
  --account-pass="$DRUPAL_ADMIN_PASS" \
  --yes

docker compose exec -T php vendor/bin/drush --root=/var/www/html/web cr

echo "Done. Open http://localhost:${WEB_PORT:-8080}"
