# Final Demonstration and Recovery Script

## Decision and boundary

**Question:** How can one student present the complete approved clearance workflow, its controls, and recovery in a short, repeatable live demonstration? Retain the current Laravel and Flutter Web build with fictional seeded data. A slideshow-only alternative is reliable when a service fails but cannot demonstrate live validation or API behavior. A new distributed demo environment would add deployment and secret-management risk without improving the assessed local workflow. Use a live controlled build with a clearly labeled backup evidence path; stop on a failed preflight rather than fabricating a successful state.

Actors: student, assigned clearing-office reviewer, authorized administrator. Trigger: authenticated student submits an active academic term. Trusted inputs: server-authenticated identity and role, active term and office configuration. Untrusted inputs: browser fields and API requests. Outputs: clearance, office tasks, deficiency and resolution, approvals, completion event, automation delivery or human-action record. Dependencies: local database, trusted local HTTPS API, Flutter browser, queue/notification adapter. Human points: reviewer decides deficiency and approval; administrator inspects permanent delivery failures; instructor-designated authority decides UAT acceptance. Non-goals: real university records, production delivery, production deployment, identity integration, or an invented approval decision.

## Preflight and controlled data

1. Confirm branch and exact commit with `git rev-parse HEAD` and `git status --short`; never reset a dirty tree blindly. The Week 17 baseline is `75ba60f` until an approved Week 18 commit exists.
2. Use only fictional seeded accounts and ignored local `.env` and certificate files. Do not display passwords, tokens, keys, or private URLs. Confirm `backend/.env.example` is the only configuration example intended for Git.
3. Start the controlled database and trusted local HTTPS API using the root README and Week 14 setup guide. Check `/api/v1/health/live` and `/api/v1/health/ready` before login. Start Flutter Web as described in `frontend/README.md`.
4. Confirm the browser trusts the local certificate. Verify desktop and narrow widths, form feedback, and that the API URL is controlled. Generate fresh local fictional passwords only through the supplied reset tool; keep the displayed value out of capture and Git.
5. Reserve about 10 minutes: 1 minute boundary, 5 minutes workflow, 2 minutes adverse/recovery, 2 minutes evidence and limits. These are rehearsal targets, not an instructor time limit.

## Live narrative and measurable expected results

| Step | Actor and action | Expected observable result | Supporting repeatable test |
| --- | --- | --- | --- |
| 1 | Student signs in and initiates active-term clearance | One clearance and one task per active office; no duplicate on replay | `Week17UatTest`, `ApiHardeningTest` |
| 2 | Assigned office reports fictional deficiency | Open deficiency visible to owning student; other office cannot change it | `Week17UatTest` |
| 3 | Student records fictional resolution | Task awaits re-review; another student is forbidden | `Week17UatTest` |
| 4 | Same office re-reviews and approves; remaining offices approve | Overall status completes only when every office is approved | `Week17UatTest` |
| 5 | Automation scan/worker processes completion | One student completion-notification record; duplicate scan has no duplicate record | `ClearanceAutomationTest` |
| 6 | Administrator views failed delivery queue | Only admin can inspect; retryable failures route to bounded recovery; permanent failures remain for human action | `ClearanceAutomationTest` |

At each step narrate the browser state, API route from `docs/openapi.yaml`, state change, and evidence location. Show a sanitized correlation ID or event type in the existing logs or test evidence; never open raw logs until secrets and personal data have been checked. The controlled notification record does not prove real delivery.

## Prepared failure and recovery

Prediction before execution: with no active clearing office, `POST /api/v1/clearances` returns `503 CLEARING_OFFICES_UNAVAILABLE`, creates zero clearances and zero tasks, and does not loop. Restore an active office in isolated controlled test data and retry: a clearance and one office task are created. This exact failure and recovery passed in `Week17UatTest` in `W18-FOCUSED.xml`. The Week 18 improvement is this explicit stop, check, restore, and retry script plus a backup evidence path. No unverified application code change is claimed. For a live rehearsal, use a disposable database or test fixture; do not alter real or shared office configuration.

If the API or browser is unavailable during review, stop the live walkthrough, identify the dependency, show the saved XML and genuine Week 17 browser screenshots with their original date and build, then explain the expected recovery and its limits. Do not present old captures as a current live session. Continue only after readiness succeeds. If a delivery is permanently failed, the administrator reviews the human-action item and decides whether an eligible bounded retry is appropriate; there is no automatic unlimited retry.

## Reproduction and limitations

Run in `backend`: `php artisan test --filter='Week17UatTest|ClearanceAutomationTest'` and `php artisan test`. Run in `frontend`: `flutter analyze` and `flutter test`. Expected counts for this run are 16/86 focused, 62/317 full backend, and 16 Flutter successful events; future dependency changes require fresh results. Browser checks and peer/student performance require actual execution. The local gateway, local data, and prior Week 16 measurements do not support production claims.
