# Week 16 Deployment and Recovery Diagram

```mermaid
flowchart LR
 U[Fictional users] --> F[Flutter Web :7357]
 F -->|HTTPS| A[Apache + Laravel :8443]
 A --> L[/health/live/]
 A --> R[/health/ready/]
 R --> D[(Ignored SQLite)]
 T[Load runner] --> A
 A --> G[Safe logs/results]
 A -. outage .-> X[Bounded failure]
 X --> O[Authorized restart/rollback decision]
 O --> A
 O -. restart fails .-> V[Immutable Week 15 tag]
```

MariaDB remains the approved target but was unavailable and is therefore a readiness prerequisite, not part of the measured run.
