# Laqta Drupal

Independent **Drupal 9** implementation of [Laqta](https://laqta.app) — retail price comparison and offers intelligence.

The reference product lives in `C:\Laqta` (ASP.NET + React). **This repository is completely separate:** its own Git history, database, Docker stack, and deployment.

## Stack

| Layer | Technology |
|-------|------------|
| CMS | Drupal 9.5 |
| Runtime | PHP 8.1 |
| Database | PostgreSQL 15 |
| HTTP | Nginx + PHP-FPM |
| Tooling | Composer, Drush 11, Docker Compose |

See [`LAQTA_DRUPAL_ARCHITECTURE.md`](LAQTA_DRUPAL_ARCHITECTURE.md) for product analysis, entity model, and implementation phases.

## Prerequisites

- Docker Desktop (with Compose)
- Git
- (Optional) PHP/Composer on the host — not required if using Docker only

Local Postgres uses port **5433** so it does not conflict with the reference Laqta project on **5432**.

## Quick start

### 1. Environment

```bash
cd C:\laqta-drupal
copy .env.example .env
```

Edit `.env` if you need different ports or admin credentials.

### 2. Install PHP dependencies (host or Docker)

**Docker (recommended on Windows):**

```bash
docker run --rm -e COMPOSER_PROCESS_TIMEOUT=0 -v "%cd%:/app" -w /app composer:2 install --ignore-platform-reqs
```

### 3. Start containers

```bash
docker compose up -d --build
```

Services:

| Service | Purpose | Port |
|---------|---------|------|
| `postgres` | Database | 5433 |
| `php` | PHP-FPM + Drush | internal |
| `web` | Nginx | 8080 |

### 4. Install Drupal

**Linux/macOS / Git Bash:**

```bash
bash scripts/install-drupal.sh
```

**Manual (any OS):**

```bash
# Copy settings (once)
copy web\sites\default\default.settings.php web\sites\default\settings.php

# Add database + config_sync lines to settings.php — see scripts/install-drupal.sh

docker compose exec php drush site:install standard \
  --root=/var/www/html/web \
  --db-url=pgsql:drupal:drupal@postgres:5432/drupal \
  --site-name=Laqta \
  --account-name=admin \
  --account-pass=admin \
  --yes

docker compose exec php vendor/bin/drush --root=/var/www/html/web cr
```

Open **http://localhost:8081** (default; override with `WEB_PORT` in `.env`)

### 5. Enable Laqta modules (after install)

```bash
docker compose exec php vendor/bin/drush --root=/var/www/html/web en laqta_core -y
```

Further modules are enabled per implementation phase.

## Day-to-day commands

```bash
# Cache rebuild
docker compose exec php vendor/bin/drush --root=/var/www/html/web cr

# Cron
docker compose exec php vendor/bin/drush --root=/var/www/html/web cron

# Export configuration
docker compose exec php vendor/bin/drush --root=/var/www/html/web cex -y

# Import configuration
docker compose exec php vendor/bin/drush --root=/var/www/html/web cim -y

# Status
docker compose exec php vendor/bin/drush --root=/var/www/html/web status
```

## Tests

```bash
docker compose exec php ./vendor/bin/phpunit -c web/core/phpunit.xml.dist --testsuite unit
```

See [`tests/README.md`](tests/README.md).

## Project layout

```text
laqta-drupal/
├── config/sync/          # Exported Drupal configuration
├── docker/               # Nginx + PHP images
├── scripts/              # Install helpers
├── tests/                # Project-level test docs
├── web/
│   ├── core/
│   ├── modules/custom/   # laqta_* modules
│   └── themes/custom/    # laqta_theme
├── composer.json
└── docker-compose.yml
```

## Configuration & secrets

- **Never commit** `.env`, `settings.php`, or uploaded files.
- Use `.env.example` for documented variables.
- Exportable config lives in `config/sync/`.
- Database credentials and `hash_salt` are injected via Docker env → `settings.php`.

## Git

This repository is rooted at `C:\laqta-drupal`. It is **not** nested inside `C:\Laqta`.

Remote: [https://github.com/laithkh03/Laqta-drupal.git](https://github.com/laithkh03/Laqta-drupal.git)

```bash
git rev-parse --show-toplevel
# Expected: C:/laqta-drupal
```

## License

GPL-2.0-or-later (Drupal core and this project's custom code, consistent with Drupal ecosystem).
