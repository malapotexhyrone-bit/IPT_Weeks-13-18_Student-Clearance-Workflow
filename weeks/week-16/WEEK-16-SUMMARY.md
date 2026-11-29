# Week 16 Summary — Performance, Reliability, and Deployment Evaluation

Week 16 adds liveness/readiness endpoints, a repeatable load runner, ordinary and peak profiles, trusted-localhost Apache configuration, controlled failure/recovery evidence, and a conditional readiness evaluation.

- Ordinary: 100/100; p95 347.79 ms; 9.61 req/s.
- Peak: 400/400; p95 550.07 ms; 31.25 req/s.
- Outage: 100 bounded failures; p95 512.83 ms.
- Recovery: 100/100; p95 361.43 ms; 9.53 req/s.
- Backend: 56 tests/274 assertions. Flutter: 14 tests. Supporting checks passed.

The build is conditionally ready for controlled academic nonproduction demonstration with isolated SQLite. It is not ready for staging/production until MariaDB, memory growth, backup/restore, full rollback, HTTPS, and monitoring ownership are addressed.

Before submission, the student must review and confirm `assessment/REFLECTION-REVIEW.md`, reproduce key checks, confirm the submission format, and approve the final Week 16 commit/push. The tag and release require later separate approval.
