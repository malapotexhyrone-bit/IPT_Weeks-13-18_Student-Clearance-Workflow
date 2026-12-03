# Final Data Flow and Trust Boundaries

```mermaid
flowchart LR
  Student[Student browser] -->|HTTPS login and clearance input| API[Laravel API]
  Office[Assigned office browser] -->|HTTPS deficiency and approval| API
  Admin[Administrator browser] -->|HTTPS failure review and eligible retry| API
  API -->|validated state changes| DB[(Controlled database)]
  API -->|correlated safe events| Logs[(Protected local logs)]
  DB -->|pending deliveries| Worker[Bounded automation worker]
  Worker -->|minimized notification| Gateway[Controlled notification adapter]
  Worker -->|permanent failure| Human[Administrator human action]
  API -.->|minimized encrypted exchange, local TLS| Receiver[Controlled receiver]
```

The browser/API edge is a trust boundary: no client role or validation result is authoritative. The API/database and worker/gateway edges are separate boundaries; database credentials, app key, service secret, and local certificate stay outside source control. Deficiency text is sensitive and should not appear in general logs. Structured events use a correlation identifier; the code and Week 13 evidence identify the exact fields and retry bound. Reviewer approval and administrator retry are human decisions. The controlled receiver demonstrates a local encrypted exchange, not an institutional integration.

The Flutter flow is login → role-specific dashboard → student initiation/status or office queue/review or admin failure review. Student resolution returns to office re-review. Desktop and narrow evidence from Week 17 is indexed without changing capture provenance. Loading, empty, validation, authentication, authorization, and network/server feedback are covered by the Flutter tests and prior browser record; Week 18 live visual confirmation remains a separate step.
