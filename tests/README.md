# Laqta Drupal tests

Automated tests live alongside custom modules and in this directory.

## Run (inside Docker)

Kernel tests must be run from the `web/` directory so PHPUnit subprocesses can find `phpunit.xml`:

```bash
docker compose exec php bash -c "cd /var/www/html/web && ../vendor/bin/phpunit -c phpunit.xml ../web/modules/custom/laqta_catalog/tests ../web/modules/custom/laqta_retailer/tests"
```

Unit tests only:

```bash
docker compose exec php bash -c "cd /var/www/html/web && ../vendor/bin/phpunit -c phpunit.xml ../web/modules/custom/laqta_catalog/tests/src/Unit"
```

Set `SIMPLETEST_DB` in `phpunit.xml` / `web/phpunit.xml` (default: `pgsql://drupal:drupal@postgres:5432/drupal`).

## Test types (planned)

| Type | Scope |
|------|--------|
| Unit | Services, validators, pure domain logic |
| Kernel | Entity storage, hooks, config |
| Functional | Routes, permissions, forms |
| Functional JavaScript | Critical UI flows only |

See `LAQTA_DRUPAL_ARCHITECTURE.md` § Testing strategy.
