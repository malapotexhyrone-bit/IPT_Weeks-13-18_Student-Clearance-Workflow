# PFEBSIT 002 Weeks 13-18 Student Clearance Workflow

This repository is the continuing Project 8 Student Clearance Workflow for PFEBSIT 002 Weeks 13-18. Each completed week is preserved as a named Git tag and GitHub release so its submitted source and evidence remain reproducible while the system advances in later weeks.

## Weekly versions

| Week | Version | Module title | Status |
| --- | --- | --- | --- |
| 13 | `v13.0.0-week13-automation` | Advanced Automation and Scripting | Complete |
| 14 | `v14.0.0-week14-secure-integration` | Secure Data Exchange and Encryption | Tagged; GitHub Release missing |
| 15 | `v15.0.0-week15-testing-hardening` | Integration Testing and Security Hardening | Tagged and released |
| 16 | `v16.0.0-week16-performance-deployment` | Performance Reliability and Deployment Evaluation | Baseline package pushed; compliance addendum under final review; tag/release pending |
| 17 | `v17.0.0-week17-uat-documentation-evaluation` | Final Integration UAT Documentation and Evaluation | Not started |
| 18 | `v18.0.0-week18-final-review-defense` | Final Integration Review Examination and Technical Defense | Not started |

Week 15 is preserved by immutable tag and GitHub Release. Week 16 continues from that verified baseline on `week-16-performance-deployment`.

## Current status

Week 16, **Performance Reliability and Deployment Evaluation**, is implemented and verified in a controlled localhost environment. Ordinary and peak profiles passed their thresholds: 100/100 requests at p95 347.79 ms and 400/400 at p95 550.07 ms. A safe outage produced bounded failures, and the recovered service passed 100/100 requests at p95 361.43 ms. The final backend regression passes 56 tests with 274 assertions; Flutter passes 14 tests and analysis, formatting, validation, audit, and release-build checks pass.

The readiness recommendation is conditional academic nonproduction use only. XAMPP MariaDB could not start safely, so the measured deployment used an ignored SQLite database. MariaDB retesting, Apache memory investigation, backup/restore, complete HTTPS, and monitoring ownership remain prerequisites. The baseline Week 16 package is published at commit `bffec145787ddad76afb387810cc0a1d0a04b19c`; the module-compliance addendum requires final student review before a follow-up commit and push.

## Approved stack

- Flutter 3.47.8 and Dart 3.13.7 for the browser client
- Laravel 12 on PHP 8.2.12 for the API and automation
- XAMPP MariaDB 10.4.32 using the MySQL driver
- Git tags and GitHub releases preserving one verified version for each completed week

Laravel 12 was selected because it supports PHP 8.2. Laravel 13 requires PHP 8.3 and is therefore not used in this environment.

## Repository layout

```text
backend/                       Laravel API and automation
frontend/                      Flutter Web client
docs/                          preserved earlier-week decisions and reports
weeks/
  week-15/
    activities/                Activity 1 and Activity 2 interpretations
    assessment/                IA6, strategy, and hardening register
    diagrams/                  system, trust-boundary, and Flutter flow design
    evidence/
      api-tests/               controlled data and executed collection
      logs/                    laboratory and recovery record
      screenshots/             genuine setup, source, test, and application captures
      test-results/            baseline, failures, targeted, and regression evidence
    WEEK-15-SUMMARY.md
    SUBMISSION-CHECKLIST.md
evidence/week-14/
    screenshots/source-code/  real VS Code captures
    screenshots/application/  real browser captures
    screenshots/setup/        setup proof
    screenshots/tests/        real verification captures
    api-tests/                 repeatable request evidence
    logs/                      sanitized execution logs
    test-results/              saved test output
```

## Local setup

1. Start MySQL from XAMPP.
2. Create a controlled local database named `student_clearance_workflow`.
3. In `backend`, copy `.env.example` to `.env` and run `php artisan key:generate`.
4. Keep local credentials only in `.env`; never commit that file.
5. Run `composer install`, then `php artisan migrate --seed` to create the schema and fictional demonstration records.
6. Generate the controlled localhost certificate and ignored secrets by following `docs/WEEK14-SECURE-EXCHANGE-DESIGN.md` and the scripts under `tools/`.
7. Start the certificate-validated HTTPS endpoint on `https://localhost:8443` with the Week 14 local HTTPS script.
8. Run the sender/receiver demonstration only with fictional seeded data.
9. Run `php tools/reset-demo-password.php <fictional-email>` to generate a one-time-displayed local password; only its hash is stored.
10. In `frontend`, run `flutter pub get`, then `flutter run -d chrome --web-port=7357 --dart-define=API_BASE_URL=https://localhost:8443/api/v1`. The browser must trust the controlled localhost certificate; do not bypass certificate warnings for final evidence.

## Verification

```text
cd backend
php artisan test

cd ../frontend
flutter analyze
flutter test
```

The Week 16 backend regression passes 56 tests with 274 assertions. Flutter passes 14 tests, and Flutter analysis, the release build, Laravel Pint, Composer validation, and the locked security audit pass. Ordinary, peak, unavailable, and recovery results are preserved as machine-readable files. Genuine browser evidence covers desktop and narrow login layouts plus the authenticated narrow student dashboard. Evidence and limitations are indexed under `weeks/week-16/evidence/`.

## Data and safety

Only fictional test data is permitted. No production university system, real student record, live credential, or production endpoint is connected. Logs must use correlation identifiers and exclude passwords, tokens, keys, and unnecessary personal data.

## AI acknowledgment

AI assistance is used for planning, implementation support, documentation, and review. The student must inspect, run, understand, and defend the submitted work under institutional policy.
