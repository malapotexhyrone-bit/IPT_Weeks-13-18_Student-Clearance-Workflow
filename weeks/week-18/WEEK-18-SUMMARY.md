# Week 18 Summary — Final Integration Review and Technical Defense

**Project:** Student Clearance Workflow (Project 8)

**Student:** Malapote, Xhyrone Wayne N., BSIT 3-A

**Baseline:** Week 17 annotated tag `v17.0.0-week17-uat-documentation-evaluation`, commit `75ba60fb2802b386a56ed43eb0014a962be1ae7a`
**Scope:** controlled academic, nonproduction demonstration

## Final bounded solution

Flutter Web connects to the Laravel API. A student initiates clearance; one task is created per active office. An assigned office can report a deficiency; the student resolves it; that office re-reviews and approves. Completion occurs only after every office approves. The automation subsystem creates reminder, escalation, and completion-notification records; failures are retried within a bound or routed to an administrator. The API owns authentication, validation, role checks, and state transitions. Controlled fictional data only is used.

## Week 18 result

The Week 17 code is retained as the final technical baseline. Week 18 adds a traceable evidence map, demonstration and recovery script, architecture and security defense, peer-review worksheet, timed mock-defense prompts, individual-contribution record, E3 portfolio guide, and honest handover. No application feature or security behavior was changed merely for presentation. A controlled unavailable-office failure was rerun and shown to leave no partial clearance; restoration permits a successful retry. The documentation improvement is an explicit preflight, stop/recover step, and backup-evidence path, which closes the former demonstration-plan gap without claiming a code defect.

## Verification on 3 December 2026 (Asia/Manila)

| Check | Observed result | Record |
| --- | --- | --- |
| Full journey and automation focus | 16 passed, 86 assertions | `evidence/test-results/W18-FOCUSED.xml` |
| Complete Laravel regression | 62 passed, 317 assertions | `evidence/test-results/W18-BACKEND-REGRESSION.xml` |
| Flutter analysis | No issues found | `evidence/test-results/W18-FLUTTER-ANALYZE.txt` |
| Flutter widget/state regression | 16 successful test events | `evidence/test-results/W18-FLUTTER-TEST.json` |

The focused suite includes the normal deficiency-resolution path, invalid term, missing authentication, wrong-office action, another-student action, unavailable-office failure and recovery, duplicate protection, completion notification, bounded transient retry, permanent human action, and administrator-only failure review. These tests use isolated controlled data. Week 17 has genuine desktop and narrow Flutter Web screenshots of the same application code; they are linked in the Week 18 evidence map with their original capture provenance. A fresh Week 18 live browser check confirmed the login screen at 1536-pixel desktop and 764-pixel narrow window widths; two genuine app-only captures are under `evidence/screenshots/application/`. The full clearance journey was not rerun live in the Week 18 browser check, so the dated Week 17 workflow captures remain labeled backup evidence.

## Decisions and limitations

Retain the modular Laravel API and Flutter Web client. The alternative of separating the workflow and notification services adds operational dependencies without evidence that the measured local workload requires them. The controlled gateway does not prove real message delivery. Week 16 performance applies only to its recorded machine and workload. External stakeholder UAT acceptance, panel evaluation, individual viva, peer review, timed student mock defense, and student-authored final reflection are pending actual human participation. MariaDB staging, institutional identity, production HTTPS, central alerts, backup restoration, full rollback, endurance, and named operational ownership remain unverified. This package is not a production authorization.

## Student handover

Reproduce the demo using `assessment/FINAL-DEMONSTRATION-AND-RECOVERY.md`; review `assessment/E3-PORTFOLIO-AND-DEFENSE.md` and the evidence map. The student must personally verify the contribution record and reflection, perform the timed rehearsal, arrange any permitted peer review and the instructor-led assessment, and record actual outcomes. The Week 18 package remains uncommitted and unpushed pending final student review; the tag and GitHub Release require separate explicit approval.
