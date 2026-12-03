# Changelog

This changelog follows the continuing Weeks 13-18 Student Clearance Workflow. Each completed week is preserved by its own version tag and GitHub release.

## Unreleased - Week 18 Final Integration Review Examination and Technical Defense

### Prepared

- Added a final requirement-to-evidence map, controlled demonstration and recovery script, data-flow diagram, E3 portfolio brief, peer red-team self-audit, timed mock-defense worksheet, and individual-contribution/reflection review.
- Preserved the Week 17 application code and genuine browser captures as the technical baseline; the Week 18 documents identify their original capture provenance.

### Verified

- Reran the representative-role journey and automation failure cases: 16 tests, 86 assertions.
- Reran the full Laravel regression: 62 tests, 317 assertions. Flutter analysis found no issues; 16 Flutter tests succeeded.
- The unavailable-office failure returned a safe `503` without partial records and recovered after restoration in isolated test data. The final demo script now states the stop, restore, retry, and backup-evidence path.

### Boundaries

- Human stakeholder UAT acknowledgment, permitted peer review, student rehearsal/reflection, panel evaluation, and individual viva remain pending.
- The controlled academic build and local notification adapter do not establish production readiness or external message delivery.

## Week 17 Final Integration UAT Documentation and Evaluation (tagged)

### Added

- Dedicated representative-role UAT regression covering the complete deficiency-resolution journey and five adverse or recovery cases.
- OpenAPI 3.1.1 documentation for the implemented health, authentication, student, office, administrator, and secure-exchange routes.
- Measurable UAT criteria, role-based scripts, technical findings record, architecture comparison, sensitivity analysis, final diagram, SA9, AS3, reflection, and maintenance/handover plan.
- Week 17 evidence index, laboratory log, summary, and module-mapped submission checklist.

### Boundaries

- External stakeholder participation, findings, acknowledgment, and acceptance remain pending and are not replaced by automated tests or screenshots.
- The build remains conditional for controlled academic nonproduction demonstration only.

## Week 16 Performance Reliability and Deployment Evaluation (tagged)

### Added

- Separate liveness and dependency-aware readiness endpoints with safe 503 behavior.
- Dependency-free PHP load runner and ordinary/peak workload profiles with explicit thresholds.
- Controlled trusted-localhost Apache configuration and isolated SQLite evaluation environment.
- Genuine app-only responsive Flutter screenshot, deployment diagram, activities, assessment, logs, results, summary, and checklist.

### Verified

- Ordinary: 100/100, p95 347.79 ms, 9.61 req/s; peak: 400/400, p95 550.07 ms, 31.25 req/s.
- Bounded outage: 100 expected failures; recovery: 100/100, p95 361.43 ms, 9.53 req/s.
- Backend 56 tests/274 assertions; Flutter 14 tests; analysis, Pint, Composer validation/audit, and release build passed.
- Five newly published Symfony advisories were corrected and the final locked audit is clean.

### Limitations

- MariaDB failed to start safely, so performance measurements use isolated SQLite and do not claim MySQL capacity.
- Apache memory growth, endurance, backup restore, full rollback, all-HTTPS hosting, and centralized alerts remain unresolved.
- Week 16 completion commit and annotated tag are present on the remote. Public GitHub Release publication was not verified during the Week 17 starting-state audit.

## Unreleased - Week 15 Integration Testing and Security Hardening

### Prepared

- Created `week-15-testing-hardening` from the fetched and synchronized Week 14 baseline at `2fe765a`.
- Verified the existing baseline: 47 Laravel tests with 201 assertions, Laravel Pint, locked Composer audit, Flutter analysis, and six Flutter widget tests pass.
- Added a layered test-strategy decision record, eighteen-case requirements-to-test traceability matrix, measurable acceptance criteria, and honest pre-execution limitations.
- Added system and Flutter flow diagrams covering trust boundaries, credentials, sensitive data, dependencies, logs, failure paths, recovery, and human decisions.
- Added a Week 15 laboratory log, controlled fictional dataset, evidence index, and pre-change baseline record.
- Recorded that the Week 14 tag exists while its matching public GitHub Release is absent; no release was created without approval.

### Added

- Added a Postman 2.1 collection with 36 requests, a no-secrets local environment template, and 234 passing assertions against a disposable local database.
- Added six focused API hardening tests, a ranked five-item hardening register, and preserved before/after JUnit evidence.
- Added safe correlated API not-found and rate-limit responses, standard login validation, defensive response headers, and exact idempotent replay without duplicate workflow records.
- Added a second fictional student to verify cross-student object authorization.
- Preserved collection execution failures and corrected reruns without exposing generated credentials or tokens.
- Added eight focused Flutter widget scenarios for loading, empty, forbidden, not-found, network, timeout, server-error, and retry/recovery states.
- Added genuine desktop login and responsive unavailable-HTTPS-API browser captures from the actual Flutter Web build.

### Verified

- Focused hardening: 6 passed, 52 assertions after the preserved 6-failure pre-fix run.
- Full backend regression: 53 passed, 254 assertions.
- Pint, Composer locked audit, and Flutter analysis pass; the complete Flutter regression passes 14 tests.
- The API hardening checkpoint was approved, committed as `138adc9eab16f2cd0a7dc1c42eac69e7b30cb43b`, and pushed to `origin/week-15-testing-hardening`.
- The Flutter and browser-evidence checkpoint was approved, committed as `ad55e71a1f0b4c5e0552270dd18fdee8e8ea1056`, and pushed to `origin/week-15-testing-hardening`.
- The final audit identified `CVE-2026-128083` in Laravel 12.70.2. Laravel was updated within the existing 12.x constraint to 12.73.0; the lockfile validated, the advisory scan became clean, Pint passed, and the 53-test/254-assertion regression passed again.

### Documented

- Organized the Week 15 package under `weeks/week-15/` without duplicating the application source.
- Completed Activity 1 with the requirements-to-results interpretation and Activity 2 with the bounded hardening review.
- Completed the IA6 report with strategy, collection, controlled data, results, logs, defects, five fixes, regression evidence, and remaining risks.
- Added the Week 15 summary and full submission checklist while leaving the student's personal reflection and optional terminal screenshot honestly pending.

### Pending

- Final Week 15 consolidation was approved and pushed as `ec402134e297671b8aace89c938193fbd12b0ae2`.
- Student-personalized reflection and, if available, the genuine focused Flutter terminal screenshot.
- Separate approval before creating `v15.0.0-week15-testing-hardening` and its GitHub Release.

## Unreleased - Week 14 Secure Data Exchange and Encryption

### Added

- Administrator-only secure-exchange sender and HMAC-authenticated controlled receiver.
- Minimized clearance payload protected with AES-256-GCM authenticated encryption.
- Certificate-validated local HTTPS scripts, ignored key material, and safe configuration placeholders.
- Short request and message validity windows, unique receipt storage, and replay rejection.
- Safe receipt records containing message metadata and a payload hash without plaintext or ciphertext.
- Twelve focused security tests covering the success path and eleven adverse or authorization cases.
- Password login with Laravel hashing, generic invalid-credential responses, five-attempt-per-minute throttling, two-hour Sanctum tokens, and token revocation on logout.
- Responsive Flutter sign-in screen whose dashboard is selected only from the server-owned role and office assignment.
- Administrator Flutter action for the protected clearance exchange plus a safe local fictional-password reset tool.
- Five authentication tests and six Flutter widget tests; the full backend suite now passes 47 tests and 201 assertions.
- Six visually inspected real Flutter browser captures covering desktop/narrow login, invalid credentials, student role, Library role, and an accepted administrator secure exchange.
- Consolidated Week 14 report covering both activities, SA8, IA5, threat and risk records, decisions, reproduction, limitations, and defense preparation.
- Added controlled Flutter Web evidence for validation, loading, empty, authorization, and network-error presentation, with the simulation boundary recorded separately from live backend evidence.

### Security

- Updated Symfony HTTP Foundation, HTTP Kernel, Routing, and YAML from 7.4.22 to 7.4.23 after Composer reported seven advisories published on 4 November 2026.
- Re-ran Composer audit with no known advisories, Laravel Pint, and the complete 47-test, 201-assertion regression suite.

### Pending

- Student-verified reflection, final tag, and release. The combined central evidence DOCX is complete outside Git, and the final evidence/handoff checkpoint is pushed.

## v13.0.0-week13-automation - Week 13 Advanced Automation and Scripting

### Added

- Fresh Week 13 repository connected to the supplied GitHub remote.
- Laravel 12 backend scaffold compatible with the installed PHP 8.2 runtime.
- Flutter Web-only frontend scaffold.
- MariaDB/MySQL example configuration without secrets.
- Week 13 scope, trigger decision, retry policy, screen flow, API draft, activity record, and evidence index.
- Laravel Sanctum token-authentication foundation and student role middleware.
- MariaDB migrations for offices, academic terms, role assignments, clearances, office tasks, and correlated clearance events.
- Fictional seed records for four clearing offices, one active term, and the three bounded roles.
- Transactional `POST /api/v1/clearances` with validation, correlation identifiers, idempotency-key hashing, duplicate protection, and safe errors.
- Seven clearance-initiation feature tests covering the normal path and six adverse paths.
- Deficiency records with open/resolved states and controlled resolution notes.
- Assigned-office deficiency reporting and approval APIs plus owning-student resolution API.
- Transactional task state transitions, correlated audit events, and single final clearance completion.
- Nine office-workflow feature tests covering normal, unauthorized, invalid, and completion paths.
- Scheduled office reminders, stalled-task escalation, and idempotent completion-notification records.
- Database-backed delivery attempts with structured safe logs, bounded backoff, and duplicate-effect guards.
- Controlled transient recovery and permanent-failure routing to a human-action item.
- Administrator-only failure inspection and eligible manual retry with preserved history.
- Ten automation feature tests; the full regression suite now passes 28 tests and 117 assertions.
- Responsive Flutter Web role selection and student, office-reviewer, and administrator dashboards.
- Flutter API client with in-memory demo tokens and safe loading, empty, validation, unavailable-service, and authorization states.
- Local-only fictional demo-session endpoint plus role-scoped current-user, current-clearance, and assigned-office task reads.
- CORS configuration for the controlled local Flutter origins.
- Four Flutter widget tests and four Laravel integration tests; the full backend suite now passes 32 tests and 134 assertions.
- Labeled real application screenshots for role selection, normal creation, validation, authorization failure, and unavailable-service recovery.

### Student-owned follow-up

- Personalize the reflection, reproduce the checks, rehearse the defense walkthrough, and confirm the instructor's required submission format.

### Future versions

- Week 14 through Week 18 are not implemented in this version. They will be added only through their respective approved weekly work.
