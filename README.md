# PFEBSIT 002 Weeks 13-18 Student Clearance Workflow

This repository is the continuing Project 8 Student Clearance Workflow for PFEBSIT 002 Weeks 13-18. Each completed week is preserved as a named Git tag and GitHub release so its submitted source and evidence remain reproducible while the system advances in later weeks.

## Weekly versions

| Week | Version | Module title | Status |
| --- | --- | --- | --- |
| 13 | `v13.0.0-week13-automation` | Advanced Automation and Scripting | Complete |
| 14 | `v14.0.0-week14-secure-integration` | Secure Data Exchange and Encryption | Tagged; GitHub Release missing |
| 15 | `v15.0.0-week15-testing-hardening` | Integration Testing and Security Hardening | Tagged and released |
| 16 | `v16.0.0-week16-performance-deployment` | Performance Reliability and Deployment Evaluation | Complete and tagged; release publication not verified in Week 17 |
| 17 | `v17.0.0-week17-uat-documentation-evaluation` | Final Integration UAT Documentation and Evaluation | Tagged; stakeholder acceptance pending |
| 18 | `v18.0.0-week18-final-review-defense` | Final Integration Review Examination and Technical Defense | Technical defense package prepared locally; human examination pending |

Week 18 continues from the verified Week 17 tag on `week-18-final-review-defense`. Published weekly tags remain immutable.

## Current status

Week 18, **Final Integration Review Examination and Technical Defense**, prepares a controlled final demonstration, recovery script, evidence map, peer-review worksheet, timed mock-defense prompts, E3 defense brief, and individual-contribution review. The application code is the tagged Week 17 build. The 3 December 2026 technical rerun passed 16 focused tests with 86 assertions and 62 complete backend tests with 317 assertions; Flutter analysis found no issues and 16 Flutter tests succeeded. The Week 18 package is local and awaiting student review, commit, and push.

Human stakeholder UAT acknowledgment, any instructor-authorized peer review, the student's timed mock defense and reflection, panel evaluation, and individual viva remain pending until they actually occur. The recommendation remains controlled academic nonproduction use only. MariaDB staging, institutional identity, production HTTPS, centralized alerts, backup restoration, full rollback, endurance, and named operational ownership remain unverified.

Start at `weeks/week-18/WEEK-18-SUMMARY.md`, `weeks/week-18/evidence/EVIDENCE-MAP.md`, and `weeks/week-18/assessment/FINAL-DEMONSTRATION-AND-RECOVERY.md`. Genuine Week 17 browser captures are linked with their original date and are backup evidence, not relabeled as new Week 18 captures.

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
  week-16/                     performance, deployment, monitoring, and recovery evidence
  week-17/
    activities/                measurable UAT criteria and architecture alternatives
    assessment/                UAT, SA9, AS3, maintenance, handover, and reflection
    diagrams/                  final architecture and trust boundaries
    evidence/                  logs, screenshots, results, and evidence index
    WEEK-17-SUMMARY.md
    SUBMISSION-CHECKLIST.md
  week-18/                     final demo, evidence map, E3 preparation, activities, and results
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

Week 16 results remain preserved under `weeks/week-16/evidence/`. Week 17 focused UAT passes 6 tests with 43 assertions; the complete Laravel regression passes 62 tests with 317 assertions; all 16 recorded Flutter tests succeed. OpenAPI validation covers 15 paths, 14 schemas, and 79 resolved local references. The result files and pending screenshot evidence are indexed under `weeks/week-17/evidence/`. Passing automated results do not replace the pending external UAT acknowledgment.

## Data and safety

Only fictional test data is permitted. No production university system, real student record, live credential, or production endpoint is connected. Logs must use correlation identifiers and exclude passwords, tokens, keys, and unnecessary personal data.

## AI acknowledgment

AI assistance is used for planning, implementation support, documentation, and review. The student must inspect, run, understand, and defend the submitted work under institutional policy.
