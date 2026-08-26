# Laqta Drupal tests

Automated tests live alongside custom modules and in this directory.

## Run (inside Docker)

```bash
docker compose exec php ./vendor/bin/phpunit -c web/core/phpunit.xml.dist \
  --testsuite unit,kernel,functional
```

Module-specific tests:

```bash
docker compose exec php ./vendor/bin/phpunit -c web/core/phpunit.xml.dist \
  web/modules/custom/laqta_core/tests
```

## Test types (planned)

| Type | Scope |
|------|--------|
| Unit | Services, validators, pure domain logic |
| Kernel | Entity storage, hooks, config |
| Functional | Routes, permissions, forms |
| Functional JavaScript | Critical UI flows only |

See `LAQTA_DRUPAL_ARCHITECTURE.md` § Testing strategy.
