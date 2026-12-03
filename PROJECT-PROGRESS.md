# Project Progress

## Active Week 18 work

- Week: 18 Final Integration Review Examination and Technical Defense
- Branch: `week-18-final-review-defense`
- Baseline and previous tag: `v17.0.0-week17-uat-documentation-evaluation` at `75ba60fb2802b386a56ed43eb0014a962be1ae7a`
- Planned tag: `v18.0.0-week18-final-review-defense`; no Week 18 commit, push, tag, or release yet
- Student reconfirmed instructor approval and registration for Project 8 on 3 December 2026; official registry not inspected

### Technical work and evidence

- Retained the tagged Week 17 application code as the final technical baseline.
- Added Week 18 demonstration/recovery, evidence map, diagram, activities, E3 defense brief, contribution/reflection worksheet, summary, checklist, laboratory log, and machine-readable results under `weeks/week-18/`.
- Focused journey and automation tests: 16 passed, 86 assertions. Full backend: 62 passed, 317 assertions. Flutter analysis: no issues; 16 test events succeeded.
- Existing Week 17 genuine browser images are referenced with their 2 December capture provenance; a fresh Week 18 desktop/narrow login check and two app-only captures are complete; the full live workflow rehearsal remains pending.
- The existing unrelated local edit in `weeks/week-16/assessment/REFLECTION-REVIEW.md` predates Week 18 and is excluded from its staging list.

### Pending human and release actions

- Student reviews the Week 18 package, verifies personal contribution/reflection, rehearses the live demonstration and timed mock defense, and arranges any instructor-authorized peer review and formal E3 panel/viva.
- Week 17 stakeholder UAT acknowledgment remains pending. The central eleven-page Week 18 evidence DOCX was exported through Word and visually inspected; it remains outside Git.
- Student approval is required before the Week 18 commit and push; separate explicit approval is required for its immutable tag and GitHub Release.
- Local controlled tests do not prove production readiness, real notification delivery, external stakeholder acceptance, or a completed examination.

## Active Week 17 work

- Week: 17 Final Integration UAT Documentation and Evaluation
- Branch: `week-17-uat-documentation-evaluation`
- Baseline/tag: `v16.0.0-week16-performance-deployment` at `9edd5df23e66885f5f79985a4145a6e390a23483`
- Planned tag: `v17.0.0-week17-uat-documentation-evaluation`
- State: technical package and evidence complete for student review; no Week 17 commit or push yet

### Prepared work

- Added a full representative-role UAT test with the deficiency-resolution journey, final completion, administrator access, invalid input, authentication, office assignment, student ownership, unavailable-office failure, and recovery.
- Added OpenAPI 3.1.1 documentation for the actual routes.
- Added Activity 1, Activity 2, final architecture, UAT plan/results boundary, SA9, AS3, maintenance/handover, reflection review, evidence index, laboratory log, summary, and checklist.
- Kept stakeholder findings, acknowledgment, and acceptance pending because no authorized external participant has yet completed UAT.

### Verified results

- Week 17 focused UAT: 6 tests, 43 assertions.
- Complete Laravel regression: 62 tests, 317 assertions.
- Flutter analysis completed; 16 recorded Flutter tests succeeded.
- Laravel Pint, strict Composer validation, locked dependency audit, OpenAPI validation, and scoped secret-pattern scan passed.
- Six genuine Flutter Web application screenshots were visually inspected; desktop, deficiency, resolution, re-review, completion, and narrow states are preserved without the blue GPT cursor/arrow.
- The central 12-page Week 17 evidence DOCX was rendered through Microsoft Word, corrected for spacing, and visually inspected page by page.

### Pending student and human actions

- Student reviews the package, verifies the reflection in their own words, and approves or rejects the proposed Week 17 commit/push.
- The student arranges actual UAT with the instructor-designated acceptance authority; findings and acknowledgment remain pending until that session occurs.
- Request separate approval later for the Week 17 tag and GitHub Release.

### Known limits

- The Week 16 Git tag is verified on the remote; its GitHub Release publication was left pending in the Week 16 chat and is not part of Week 17 work.
- External stakeholder UAT and acknowledgment remain pending.
- MariaDB staging, institutional identity, production HTTPS, centralized alerts, backup restoration, full rollback, endurance, and named operational ownership remain unverified.

## Active Week 16 work

- Week: 16 Performance Reliability and Deployment Evaluation
- Branch: `week-16-performance-deployment`
- Baseline/tag: `v15.0.0-week15-testing-hardening` at `d62a32a25ed675139d8f306fb3e7bc20d5bcd931`
- Planned tag: `v16.0.0-week16-performance-deployment`
- State: baseline Week 16 package pushed at `bffec145787ddad76afb387810cc0a1d0a04b19c`; module-compliance addendum implemented locally and pending final student review

### Verified results

- Ordinary: 100/100, p95 347.79 ms, 9.61 req/s.
- Peak: 400/400, p95 550.07 ms, 31.25 req/s.
- Safe outage: 100 bounded failures; recovery: 100/100, p95 361.43 ms, 9.53 req/s.
- Backend: 56 tests, 274 assertions. Flutter: 14 tests. Supporting checks passed.
- App-only desktop login, narrow login, and narrow dashboard screenshots visually inspected; prior full-screen capture with chat content was deleted.

### Decisions and blockers

- Used ignored SQLite because the existing XAMPP MariaDB data directory could not start safely; no destructive repair was attempted.
- Readiness is conditional for controlled academic nonproduction demonstration only.
- MariaDB retesting, Apache memory/endurance investigation, backup restore, full rollback, full HTTPS, and alert ownership remain pending.
- The student approved the original first-person reflection. Exact module-prompt responses, decision records, monitoring/deployment records, setup instructions, and browser evidence were added in the compliance addendum; follow-up commit/push and the later tag/release require review and approval.

## Active Week 15 work

- Week: 15 Integration Testing and Security Hardening
- Project: Project 8 Student Clearance Workflow
- Branch: `week-15-testing-hardening`
- Baseline commit: `2fe765ac2d82037fda596443339c87db12087f7f`
- Preparation commit: `6b18a0b5da52a1d582f308aa09ed5c791afb036a` (pushed)
- API hardening commit: `138adc9eab16f2cd0a7dc1c42eac69e7b30cb43b` (pushed)
- Flutter and browser-evidence commit: `ad55e71a1f0b4c5e0552270dd18fdee8e8ea1056` (pushed)
- Previous tag: `v14.0.0-week14-secure-integration`
- Planned tag: `v15.0.0-week15-testing-hardening`
- Project approval: student-confirmed instructor approval and registration on 2026-11-07; official registry not inspected

### Verified starting point

- Fetched `origin` and tags on 2026-11-10.
- Verified `main` and `origin/main` are zero commits ahead or behind at `2fe765a`.
- Verified the Week 14 annotated tag exists at the current baseline.
- GitHub's public release endpoint returned `404 Not Found` for the Week 14 tag. The tag exists, but the matching GitHub Release is absent; no release action was taken.
- Verified the working tree was clean before creating `week-15-testing-hardening`.

### Executed baseline

| Check | Result |
| --- | --- |
| Laravel tests | 47 passed, 201 assertions, 12.56 seconds |
| Laravel Pint | passed |
| Composer locked dependency audit | no known security advisories found |
| Flutter analysis | no issues found |
| Flutter widget tests | 6 passed |

The verified environment is PHP 8.2.12, Composer 2.10.2, Flutter 3.47.8, Dart 3.13.7, Git 2.55.0.windows.3, Node.js 24.19.0, and npm 11.17.0.

### Preparation checkpoint work

- Created the Week 15 evidence directory structure.
- Added the Week 15 test-strategy decision record and requirements-to-test traceability matrix.
- Added the bounded workflow, trust-boundary diagram, Flutter flow, failure prediction, controlled data, evidence index, laboratory log, and pre-change baseline record.
- Updated the active-week README, changelog, progress record, and checklist without claiming planned tests have passed.

### Preparation checkpoint status

- Preparation checkpoint: explicitly approved by the student on 2026-11-10 at 19:58 +08:00
- Commit and push: completed at `6b18a0b5da52a1d582f308aa09ed5c791afb036a`; local and remote branch references matched
- Merge, tag, and release: not authorized
- Central evidence DOCX: preparation version completed with a genuine VS Code capture and seven-page visual inspection after layout correction

### API hardening checkpoint work

- Added an executable Postman 2.1 collection with 36 requests and a no-secrets environment template.
- Added six focused hardening tests and preserved the pre-fix result: 6 failed, 20 assertions.
- Fixed five ranked weaknesses: safe correlated not-found responses, exact idempotent replay, layered login throttling with a standard `429`, standard login validation, and defensive API headers.
- Post-fix focused result: 6 passed, 52 assertions.
- Final isolated collection run: 36 requests, 234 assertions, 0 failures.
- Complete backend regression: 53 passed, 254 assertions.
- Supporting checks: Pint passed; Composer locked audit reported no known advisories; Flutter analysis found no issues; six existing widget tests passed.
- Preserved three collection-run failures and their diagnoses: raw JSON password escaping, sandbox network separation, and non-persistent rate-limit cache.
- Final report and environment secret checks found no bearer token, access-token value, one-time password, or populated sensitive template value.

### Current checkpoint state

- Preparation, API hardening, and Flutter/browser checkpoints are pushed through `ad55e71a1f0b4c5e0552270dd18fdee8e8ea1056`.
- Activity 1, Activity 2, IA6, the weekly summary, checklist, strategy, diagrams, evidence, and results are organized under `weeks/week-15/`.
- The final audit identified `CVE-2026-128083` in Laravel 12.70.2. Laravel was updated to 12.73.0, the lockfile validated, the audit became clean, and the 53-test/254-assertion regression passed again.
- The technical package was approved, committed as `ec402134e297671b8aace89c938193fbd12b0ae2`, and pushed to `origin/week-15-testing-hardening`.
- Merge, tag, and release are not authorized.
- The central evidence DOCX incorporates the Flutter results, two browser captures, final repository map, and approval boundary; its 13 pages were rendered and visually inspected after layout corrections.

### Next milestone

Propose the exact Week 15 tag, target commit, release title, and release notes only when the student separately authorizes tag and GitHub Release creation. Do not begin Week 16 until requested.

### Week 15 constraints

- The existing checkpoints are pushed; the reorganized final Week 15 documentation package remains local and uncommitted pending final review.
- Controlled local services do not represent production university systems.
- The Week 14 Git tag exists, but the matching GitHub Release is absent.
- A genuine focused Flutter terminal screenshot remains an optional manual evidence gap; the machine-readable 14-test result is preserved.
- No instructor grade, stakeholder acceptance, production readiness, completed viva, or completed student reflection is claimed.

## Preserved Week 14 record

- Week: 14 — Secure Data Exchange and Encryption
- Project: Project 8, Student Clearance Workflow
- Repository: `https://github.com/malapotexhyrone-bit/IPT_Weeks-13-18_Student-Clearance-Workflow`
- Local folder: `C:\Users\Admin\Documents\IPT\IPT_Weeks-13-18_Student-Clearance-Workflow`
- Branch: `week14-secure-integration`
- Week 13 baseline: commit `6a73790b433ec65d34189aa3e3d7add80280b761`, tag `v13.0.0-week13-automation`
- Checkpoint 1: approved, committed as `7cf96482235715d81f6b99dea45d21b44cf6fe98`, and preserved on `origin/week14-secure-integration`
- Checkpoint 2: approved, committed as `5f7bbc030578bd557b94ee342bd65f7a23be54eb`, and pushed to `origin/week14-secure-integration`
- Checkpoint 3: approved, committed as `d6d65e8`, and pushed to `origin/week14-secure-integration`
- Final evidence and submission handoff checkpoint: approved, committed as `298f6efedca30653478bea76c12d75ebdff8ccf9`, and pushed to `origin/week14-secure-integration`
- Approval: student confirmed instructor approval and registration for Project 8 on 2026-11-07; official registry not inspected

## Checkpoint 1 completed locally

- Added minimized AES-256-GCM clearance envelopes and a controlled receiver.
- Added HMAC service authentication, freshness checks, expiry checks, and replay prevention.
- Added administrator authorization to the sender and safe receipt storage.
- Added controlled localhost HTTPS scripts, ignored secret/certificate paths, and safe configuration examples.
- Ran a real TLS 1.3 sender/receiver demonstration with fictional data.
- Expanded secure-exchange coverage to 12 tests / 44 assertions.
- Passed the complete backend suite: 44 tests / 178 assertions.
- Updated affected Symfony packages to 7.4.23 after an initial seven-advisory audit; the final audit reports no known advisories.
- Preserved real setup failures and recovery rather than converting them into successful first-attempt claims.

## Checkpoint 2 completed locally

- Replaced the active Week 13 demo-session route and role selector with email/password authentication.
- Added generic credential errors, a dummy hash check for unknown accounts, five-attempt-per-minute throttling, two-hour Sanctum tokens, and logout revocation.
- Added a safe tool that generates a one-time-displayed password for an existing fictional account while storing only its hash.
- Updated Flutter to derive student, assigned-office, or administrator navigation only from the authenticated server response.
- Added the administrator protected-exchange form and HTTPS API client default.
- Focused authentication result: 5 tests / 31 assertions.
- Complete backend result: 47 tests / 201 assertions.
- Flutter result: analysis reports no issues; 6 widget tests pass.
- Preserved the failed guard-cache test, off-screen widget interactions, and missing test import as corrected verification findings.
- Captured six real Chrome views: desktop login, generic invalid-credential response, student dashboard, assigned Library-office dashboard, accepted administrator secure exchange, and narrow login.
- Used a trusted controlled localhost certificate without disabling certificate checks; the Flutter page remained on local HTTP while its credential-bearing API requests used verified HTTPS.
- Permanently deleted all three temporary plaintext browser-credential files after capture; only Laravel password hashes remain in the database.

## Evidence locations

- Week 14 index: `evidence/week-14/EVIDENCE-INDEX.md`
- Test and transport records: `evidence/week-14/test-results/`
- Setup/recovery record: `evidence/week-14/logs/`
- Real VS Code captures: `evidence/week-14/screenshots/source-code/` and `evidence/week-14/screenshots/tests/`
- Real Flutter browser captures: `evidence/week-14/screenshots/application/`
- Main Week 14 assessment report: `docs/WEEK14-SECURE-INTEGRATION-REPORT.md`
- Central combined evidence document: `C:\Users\Admin\Documents\IPT\Evidence Document\Week-14-Screenshot-Journey-and-Evidence.docx` (outside Git)
- Week 14 submission handoff: `docs/WEEK14-SUBMISSION-HANDOFF.md`

## Checkpoint 3 completed locally

- Reconciled the module's authenticated-encryption laboratory with the Project 8 requirement to justify every cryptographic control.
- Completed Activity 1 with five corrected cryptographic uses, alternatives, assumptions, one adverse case, limitations, and a labeled one-page interpretation.
- Completed Activity 2 with source, configuration, HTTPS, tamper, secret, dependency, browser, and residual-risk review plus a labeled one-page interpretation.
- Completed the SA8 architecture case with threat summary, trust boundaries, control selection, alternatives, decision consequences, and review conditions.
- Completed the IA5 build record with code excerpts, protected configuration, verification results, failure recovery, evidence map, and reproduction steps.
- Prepared reflection prompts for the student's own verified wording and a Week 14 technical-defense question set.

## Final evidence checkpoint completed

- Created one combined 39-page Week 14 DOCX with the exact student identification, the full weekly journey, requirement mapping, and thirteen screenshots. Four transient UI states are clearly labeled controlled simulations rather than live backend outcomes.
- Rendered the complete document through Microsoft Word and visually inspected the content and evidence pages; corrected the alternating-page clipping found during QA.
- Ran document audits: eight inline images were detected, heading order was corrected, and no high-severity accessibility finding remains. The remaining medium notices concern the eight screenshot layout tables, which intentionally have no data-table header row.
- Kept the original screenshot files in `evidence/week-14/screenshots/` and kept the central DOCX outside Git as required.
- Added five accurately labeled Flutter Web states for validation, loading, empty, authorization, and network-error presentation. Four use controlled intercepted fictional responses and are not represented as live backend results.

## Pending milestones

1. Student personalizes and verifies the reflection worksheet in their own words and rehearses the defense questions.
2. Propose the exact Week 14 tag, release title, target commit, and release notes for separate approval.

## Known constraints and honest gaps

- The student confirmed instructor approval/registration for Project 8; the official instructor registry has not been inspected.
- The receiver is a controlled localhost integration, not a production university service.
- The controlled localhost certificate is trusted only in the current user's Windows certificate store and is not a production deployment certificate.
- The Flutter development page is served over local HTTP; credential-bearing application API calls were verified over HTTPS. This does not claim a production all-HTTPS deployment.
- The Week 13 tag exists, but no GitHub release was found during the Week 14 starting-state inspection; no release was created without separate approval.
- No final Week 14 submission or defense readiness is claimed.
