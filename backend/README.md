# Student Clearance Workflow Laravel API

This Laravel 12 API owns authentication, authorization, validation, workflow state, audit events, automation recovery, health checks, and protected exchange for Project 8. Flutter Web is a public client and does not make trusted role or ownership decisions.

## Requirements

- PHP 8.2.12 or a compatible PHP 8.2 runtime
- Composer 2.10.2 or a compatible Composer 2 runtime
- Required PHP extensions reported by `composer check-platform-reqs`
- MariaDB/MySQL for the intended local setup; isolated SQLite is used only by automated tests and the documented Week 16 controlled evaluation

## Local setup

1. Run `composer install` from `backend`.
2. Copy `.env.example` to `.env`; never commit the real `.env`.
3. Create the controlled local database and update only the ignored `.env` with local credentials.
4. Run `php artisan key:generate`.
5. Run `php artisan migrate --seed` to create schema and fictional accounts.
6. Generate a one-time local password with `php ../tools/reset-demo-password.php <fictional-email>`. Only its hash is stored.
7. Follow the repository HTTPS instructions and confirm both health endpoints before starting UAT.

## API contract

The implemented Week 17 contract is `../docs/openapi.yaml` and uses OpenAPI 3.1.1. The controlled base URL is `https://localhost:8443/api/v1`. Do not publish real tokens, local keys, certificate private material, or production endpoints in examples or evidence.

## Verification

```text
php artisan test --filter=Week17UatTest
php artisan test
vendor/bin/pint --test
composer validate --strict
composer audit --locked
```

The Week 17 focused test covers the representative-role deficiency journey, completion, invalid input, missing authentication, wrong-office access, another-student access, unavailable-office failure, and recovery. Full results are stored under `../weeks/week-17/evidence/test-results/`.

## Roles and ownership

- Students initiate and view only their clearance and resolve only their deficiencies.
- Office users view and act only on tasks assigned to their office.
- Administrators inspect permanent automation failures, request eligible bounded retry, and initiate the controlled protected exchange.
- Every authorization decision is enforced by the API even when Flutter hides an unavailable action.

## Recovery boundary

Invalid input, authentication failure, authorization failure, workflow conflict, and dependency unavailability return safe structured errors with a correlation identifier. Transactions prevent partial workflow state. Automation retries are bounded; permanent failure is routed for human action. Broader staging still requires MariaDB, backup restoration, centralized monitoring, production HTTPS, institutional identity, and named operational ownership.
