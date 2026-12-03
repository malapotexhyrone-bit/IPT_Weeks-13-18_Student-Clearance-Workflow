# Week 17 Final Architecture and Trust Boundaries

```mermaid
flowchart LR
    Student[Student browser] -->|HTTPS + bearer token| Flutter[Flutter Web]
    Reviewer[Office reviewer browser] -->|HTTPS + bearer token| Flutter
    Admin[Authorized administrator browser] -->|HTTPS + bearer token| Flutter
    Flutter -->|Versioned JSON API| API[Laravel API]
    API --> Auth[Authentication and role middleware]
    Auth --> Workflow[Clearance workflow services]
    Workflow --> DB[(Controlled database)]
    Workflow --> Queue[Bounded automation delivery]
    Queue --> Gateway[Controlled notification gateway]
    Queue --> Human[Human-action queue]
    Admin -->|Review and eligible retry| Human
    API -->|Minimized AES-256-GCM envelope over verified HTTPS| Receiver[Controlled receiver]
    API --> Logs[Structured safe logs]
    Queue --> Logs
```

## Trust boundaries

1. Browser to API: public-client code contains no secret; the API authenticates the token and authorizes every role and ownership action.
2. API to database: server-side validation and transactions protect state changes; the test database contains fictional data only.
3. Automation to gateway: delivery is bounded, correlated, and idempotent; permanent failures require human action.
4. Sender to receiver: service authentication, freshness, expiry, replay prevention, AES-256-GCM integrity, and verified local HTTPS protect the controlled exchange.
5. Logs and evidence: correlation identifiers and safe error codes are retained, while tokens, passwords, keys, and unnecessary personal data are excluded.

## Human decision points

- The assigned office decides whether to report a deficiency or approve an eligible task.
- The student supplies a resolution but cannot approve the result.
- The assigned office re-reviews the resolution.
- An authorized administrator decides whether an eligible permanent automation failure should be retried after the dependency is inspected.
- The instructor-designated acceptance authority decides whether UAT is accepted; the system and student cannot self-approve organizational fitness.

## Failure paths

- Invalid input returns `422` without a partial state change.
- Missing authentication returns `401`; wrong role, wrong office, or wrong owner returns `403`.
- Invalid workflow transitions return `409`.
- No active office returns a bounded `503` with no partial clearance.
- Permanent notification failure is recorded for human action rather than retried indefinitely.

## Non-goals

Production hosting, institutional single sign-on, real student records, cross-campus integration, financial processing, automated sanctions, and final university-policy approval are outside the demonstrated scope.
