# Maintenance and Handover Plan

## Handover boundary

The Week 17 package supports a controlled academic nonproduction demonstration. It is not approval to process real student records or deploy to university production infrastructure.

## Maintainer responsibilities

| Frequency or trigger | Task | Evidence | Responsible role |
| --- | --- | --- | --- |
| Before each demonstration | Verify sanitized environment, database state, certificate trust, API readiness, and Flutter API URL. | Health responses and laboratory log | Student developer or designated maintainer |
| After dependency change | Run Composer audit, Laravel tests, Flutter analysis, Flutter tests, and OpenAPI validation. | Machine-readable reports | Maintainer |
| After workflow change | Update OpenAPI, UAT criteria, diagrams, tests, README, and limitations together. | Git diff and regression report | Maintainer |
| Daily in broader staging | Review readiness, safe application logs, automation human-action queue, and disk/database signals. | Monitoring record | Authorized administrator |
| On permanent automation failure | Inspect dependency, preserve correlation ID, decide whether retry is eligible, and record the outcome. | Human-action record | Authorized administrator |
| Before broader staging | Test MariaDB, full HTTPS hosting, centralized alerts, backup restoration, rollback, endurance, and operational ownership. | Approved staging report | Institutional technical owner |
| On security advisory | Assess affected version, update through supported dependency tooling, rerun focused and regression checks, and record residual risk. | Advisory and test evidence | Maintainer and security owner |

## Setup and recovery sequence

1. Clone the fixed repository and check out the approved weekly tag.
2. Install dependencies from committed manifests and lockfiles.
3. Create local environment files from sanitized examples and generate local secrets outside source control.
4. Create the controlled database, run migrations and fictional seeders, and generate one-time demo passwords using the supplied tool.
5. Start the trusted local HTTPS API and confirm `/api/v1/health/live` and `/api/v1/health/ready`.
6. Start Flutter Web with the controlled `API_BASE_URL` and verify desktop and narrow login.
7. If readiness fails, stop the demonstration, inspect the safe error and logs, restore the controlled dependency, and rerun readiness before retrying the workflow.

## Change control

Every change must identify its requirement, affected role, API or data impact, security consequence, test update, documentation update, and rollback method. Published weekly tags are immutable. Changes after Week 17 belong to a new approved commit and the Week 18 version, not a rewritten Week 17 tag.

## Known limitations and residual risks

- No external stakeholder UAT acknowledgment has been obtained.
- The verified environment is local and nonproduction.
- MariaDB staging, institutional identity, production HTTPS, centralized monitoring, backup restoration, and full rollback remain unverified.
- The notification gateway is controlled and does not establish real delivery reliability.
- Performance evidence is bounded to the Week 16 machine, workload, and duration.
- Logs are locally available; retention, access review, and incident escalation need an institutional owner.
- Support contacts are defined by role because no official named operational owner has been authorized.

## Support roles

- Workflow owner: instructor-designated university-office representative.
- Technical maintainer: person authorized to manage the Laravel, Flutter, database, and deployment configuration.
- Security and privacy owner: institutional role authorized to approve data use, secrets, identity, and incident handling.
- Administrator: role authorized to inspect permanent failures and approve eligible retries.

## Conditional handover statement

The repository, API contract, tests, controlled data, diagrams, logs, limitations, and recovery instructions are sufficient for another developer to reproduce the assessed local build. Broader use remains blocked until an authorized stakeholder accepts the bounded workflow and the documented staging and operational conditions are verified.
