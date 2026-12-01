# AS3 — Integrated Advanced Technical Solution Report

## Executive conclusion

The Student Clearance Workflow integrates a responsive Flutter Web client with a versioned Laravel API that enforces authentication, role assignment, student ownership, office ownership, validation, explicit workflow transitions, safe errors, automation recovery, and auditable events. The Week 17 package adds a complete OpenAPI 3.1.1 contract, role-based UAT plan, dedicated full-journey and adverse-path regression, final architecture recommendation, limitations, and maintenance handover. It is conditionally suitable for controlled academic demonstration, not production use.

## Bounded workflow

The student initiates one clearance for an active term. The API creates one task for every active clearing office. Assigned office reviewers may approve a pending task or report one deficiency. Only the owning student may record the resolution. The task then requires office re-review. Overall completion occurs only after every office approves. Automation creates reminders, escalation, and completion delivery with bounded retry; permanent failure is routed to administrator human action.

## Users and permissions

| Role | Allowed actions | Explicit restrictions |
| --- | --- | --- |
| Student | Authenticate, initiate own clearance, view own latest clearance, resolve own deficiency | Cannot review tasks, view another student's clearance, or approve completion |
| Clearing-office reviewer | View own office queue, report a deficiency, re-review and approve own office task | Cannot act for another office or resolve a student's deficiency |
| Authorized administrator | Inspect permanent automation failures, request eligible retry, send minimized protected exchange | Cannot bypass workflow ownership or treat a retry as stakeholder acceptance |

## API and integration

`docs/openapi.yaml` documents every implemented health, authentication, student, office, administrator, and secure-exchange route. It defines bearer authentication, service authentication, request limits, workflow states, success responses, and safe error envelopes. Flutter obtains the role from the authenticated server response and uses only the API; it contains no confidential credential.

## Security and privacy

- Passwords are hashed using framework facilities.
- Sanctum tokens are bounded and revoked on logout or replacement login.
- Server middleware and ownership checks enforce role, office, and student boundaries.
- Validation executes on the server; Flutter validation improves feedback but is not authoritative.
- Secrets and certificate material remain outside source control.
- Logs use correlation identifiers and avoid passwords, tokens, cryptographic keys, and unnecessary personal data.
- Protected exchange minimizes fields and uses verified HTTPS, AES-256-GCM, HMAC service authentication, freshness, expiry, and replay prevention in the controlled environment.

## Reliability and recovery

Transactions protect state changes. Idempotency prevents duplicate clearance initiation when a matching key is replayed. Invalid transitions return conflicts without silently changing state. Automation has bounded retry and permanent human-action routing. Liveness and readiness distinguish a running process from a usable dependency state. Week 17 re-verifies safe unavailable-office behavior and restoration.

## Verification design

The dedicated `Week17UatTest` includes:

1. A full representative-role path with deficiency, resolution, re-review, approval, completion, administrator access, and event assertions.
2. Invalid-term rejection with no partial record.
3. Missing-authentication rejection.
4. Wrong-office rejection with no deficiency.
5. Another-student rejection with the deficiency remaining open.
6. Unavailable-office failure followed by configuration recovery and successful initiation.

The complete backend regression, Flutter regression, OpenAPI validation, credential scan, and genuine browser screenshots supplement the focused test.

## Architecture recommendation

Retain the modular monolith with queued automation. The current workload and available operational ownership do not justify separate services. The code already uses service boundaries that support later extraction when independent scaling, broker operations, centralized tracing, and cross-service recovery are available.

## Documentation and handover

The repository includes setup instructions, sanitized environment examples, migrations, fictional seeders, locked dependencies, API documentation, tests, diagrams, weekly evidence, known limitations, recovery guidance, and a maintenance plan. The central Word evidence document remains outside Git and embeds selected genuine screenshots with captions and requirement mapping.

## Known limitations

- No external stakeholder UAT acknowledgment or acceptance decision has occurred.
- The deployment is local controlled nonproduction.
- MariaDB staging, production HTTPS, institutional identity, centralized alerting, backup restoration, full rollback, endurance, and official operational ownership remain pending.
- The controlled notification gateway and receiver do not prove production service reliability.
- Prior performance figures apply only to the recorded Week 16 environment and workload.

## Maintenance recommendation

Keep the API, tests, OpenAPI file, diagrams, README, configuration examples, and limitations synchronized in every change. Run dependency audits and regression checks after package updates. Preserve weekly tags without rewriting them. Before broader staging, require a named workflow owner, technical maintainer, security/privacy owner, tested database and backup path, centralized monitoring, and an approved incident and rollback process.

## AI acknowledgment

AI assistance supported code and documentation preparation, test design, organization, and review. The student remains responsible for understanding, running, verifying, revising, and defending the submitted work according to institutional policy.

## Final status

Technical completion depends on actual passing results and verified screenshots recorded in the evidence index. Human UAT acceptance remains pending until a real authorized participant completes and acknowledges the session.
