# Activity 2 — Tabletop Deployment Review

## Evaluated scenario

Flutter Web at `http://127.0.0.1:7357` calls the certificate-validated Laravel API at `https://localhost:8443/api/v1`. Apache uses Week 16 environment overrides, an ignored SQLite database, array cache/session storage, and synchronous queues.

## Roles

- Student developer: build, test, record evidence, and stop when thresholds fail.
- Authorized administrator: approve restart or rollback in a managed environment.
- Database/XAMPP owner: repair MariaDB and verify backup/restore.
- Instructor: assess whether the controlled evidence meets the assignment.

## Tabletop sequence

1. Verify version, secrets, certificate, database, and fictional data.
2. Check `/health/live` and `/health/ready` separately.
3. Run ordinary and peak profiles and observe logs/resources.
4. Simulate a safe API outage and confirm bounded failure.
5. Restart the same build, verify readiness, and rerun the ordinary profile.
6. If recovery fails, preserve evidence and return to the immutable Week 15 tag in a separate clean worktree after approval.

## One-page interpretation

The safe outage produced 100 bounded failures with p95 512.83 ms instead of hanging. After restart, readiness returned and the recovery profile passed 100/100 requests with p95 361.43 ms and 9.53 req/s. The Flutter interface also displayed an unavailable-service state and recovered on retry during visual testing.

This deployment is not production-ready. MariaDB failed to start, the Flutter development host is HTTP, centralized alerts and backup restoration were not tested, and Apache memory growth remains unexplained. The exercise proved service restart, not full code/database rollback. The result supports conditional academic nonproduction readiness only.

## Decision and deployment addendum

**Decision question:** Can the incomplete Week 16 release package be configured, detected as unhealthy, recovered, and reviewed safely enough for a controlled academic demonstration, and which blockers prevent broader deployment?

### Approaches compared

| Criterion | Repeatable isolated configuration — selected | Repair existing XAMPP MariaDB data — rejected |
| --- | --- | --- |
| Fit | Preserves the API and Flutter workflow while isolating evidence. | Better resembles the intended stack. |
| Security | Uses ignored configuration and fictional data. | Could expose or alter unrelated existing data. |
| Reliability | Recreated from migrations and seeders. | Recovery state and corruption indicators were not understood. |
| Effort | Uses installed Apache, PHP, certificate, and SQLite support. | Requires authorized diagnosis, backup, and recovery work. |
| Ownership | Student owns the disposable evidence environment. | Database owner must approve repair and restoration. |
| Verification | Configuration and results are versioned and reproducible. | A repair attempt could change evidence and be difficult to reverse. |

The selected option sacrifices MySQL realism to avoid unsafe data repair. That disadvantage remains in the readiness decision.

### Environment comparison

| Area | Development/default | Week 16 controlled deployment | Broader-use requirement |
| --- | --- | --- | --- |
| Client | Flutter debug or tests | Release web build on `127.0.0.1:7357` | Approved HTTPS web host |
| API | Laravel local process | Apache HTTPS on `localhost:8443` | Managed host and certificate lifecycle |
| Database | Intended XAMPP MariaDB | Ignored, migrated, seeded SQLite | Repaired isolated MariaDB test environment |
| Secrets | Local ignored `.env` | Certificate/key and settings outside tracked source | Managed secret injection and rotation |
| Cache/session/queue | Framework-configured | Array/array/synchronous | Approved persistent stores and worker ownership |
| Logs | Laravel local logs | Laravel, Apache, JSON results, correlation IDs | Central retention, access control, and alerts |
| Backup | Developer responsibility | No backup restore executed | Verified compatible backup and restore owner |
| Release | Working branch | Exact commit plus immutable Week 15 tag | Approved promotion, rollback authority, and change window |

### Deployment checklist

- [x] Confirm branch, baseline tag, controlled scope, and fictional data.
- [x] Confirm no tracked `.env`, private key, token, or production URL.
- [x] Validate Apache configuration and certificate-validated API endpoint.
- [x] Migrate and seed the disposable database.
- [x] Check `/health/live` and `/health/ready` separately.
- [x] Run ordinary and peak profiles and preserve machine-readable results.
- [x] Simulate an unavailable endpoint and preserve the failed result.
- [x] Restart the same API configuration and rerun the recovery profile.
- [x] Run backend and Flutter regression checks.
- [ ] Restore and test MariaDB in an isolated authorized environment.
- [ ] Execute backup restoration and a full code/data rollback rehearsal.
- [ ] Assign centralized alert and escalation ownership.

### Monitoring map and incident-detection walkthrough

| Signal | Detection | Expected response | Exercise owner |
| --- | --- | --- | --- |
| Liveness | `/health/live` is not HTTP 200 | Stop routing and inspect the process/configuration. | Student in the lab; authorized administrator in managed use |
| Readiness | `/health/ready` returns HTTP 503 with a correlation ID | Keep traffic closed, check the dependency, preserve the correlated log. | Administrator and database owner |
| Reliability | Errors exceed 1% ordinary or 2% peak | Stop, preserve JSON/logs, classify dependency versus application failure. | Student test operator |
| Latency | p95 exceeds 750 ms ordinary or 1,200 ms peak | Preserve results and investigate endpoint/dependency timing. | Student test operator |
| Resources | Apache/PHP/database memory grows continuously | Run endurance sampling and withhold broader readiness. | Maintainer with host access |
| Automation | Permanent delivery enters the failure queue | Route to the administrator; do not retry indefinitely. | Authorized administrator |

The operator checks liveness/readiness, starts the workload, and watches results and protected logs. The outage produces bounded connection failures, so no request reaches the API and no data mutation occurs. The operator preserves evidence, restarts the same configuration, checks readiness, and reruns the ordinary profile. If readiness or thresholds remain failed, traffic stays closed and the previous immutable tag is prepared in a clean worktree after approval.

### Prioritized improvement plan

| Priority | Improvement | Completion evidence |
| ---: | --- | --- |
| 1 | Repair and retest MariaDB without touching unverified data. | Isolated migration, readiness check, and repeated workload. |
| 2 | Investigate Apache memory growth with endurance sampling. | Time-series memory, latency, and error record. |
| 3 | Rehearse backup restoration and full version rollback. | Timestamped exercise and post-rollback health/regression results. |
| 4 | Assign alerts, retention, and escalation ownership. | Approved monitoring map and notification test. |
| 5 | Move the Flutter host to approved HTTPS. | Browser evidence of the complete trusted path. |

**Observed fact:** The outage produced 100 bounded failures. Recovery returned readiness and 100 successful requests.

**Reasoned conclusion:** The exercise proves detection and restart recovery for the controlled configuration, not MariaDB recovery, restore, rollback, or centralized monitoring.

**Recommendation:** Permit only a controlled academic demonstration and treat every unchecked deployment item as a blocker for broader use.
