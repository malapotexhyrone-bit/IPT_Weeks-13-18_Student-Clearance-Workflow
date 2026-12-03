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

## Trust boundary and monitoring detail

```mermaid
flowchart LR
  subgraph B[Browser trust boundary]
    U[Fictional student office admin]
    F[Flutter Web client]
  end

  subgraph A[Controlled API trust boundary]
    H[Apache HTTPS 8443]
    API[Laravel API]
    LIVE[/health/live/]
    READY[/health/ready/]
    LOG[Protected correlated logs]
  end

  subgraph D[Controlled data boundary]
    DB[(Ignored seeded SQLite)]
  end

  subgraph O[Evidence and approval]
    RUN[Versioned load runner]
    JSON[Sanitized JSON results]
    OP[Student test operator]
    ADMIN[Authorized restart or rollback decision]
    OWNER[Database owner]
    PREV[Immutable Week 15 tag]
  end

  U -->|fictional credentials| F
  F -->|HTTPS; token held in memory| H
  H --> API
  API --> LIVE
  API --> READY
  READY -->|dependency probe| DB
  API -->|state and correlation ID| LOG
  RUN -->|role-scoped requests| H
  RUN --> JSON
  OP --> RUN
  API -. controlled outage .-> FAIL[Bounded transport failure]
  FAIL -->|preserve evidence; close traffic| ADMIN
  ADMIN -->|restart same build| H
  ADMIN -. still unhealthy .-> PREV
  OWNER -->|authorized repair or restore only| DB
```

Passwords, tokens, certificate keys, and real student records are excluded from tracked evidence. Database repair, backup restoration, and a real rollback require authorized human decisions.
