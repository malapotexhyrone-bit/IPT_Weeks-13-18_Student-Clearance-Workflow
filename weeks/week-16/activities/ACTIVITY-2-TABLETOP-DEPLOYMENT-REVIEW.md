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
