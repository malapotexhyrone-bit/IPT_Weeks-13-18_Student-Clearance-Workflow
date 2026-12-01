# Activity 2 — Architecture Alternatives and Final Recommendation

## Decision question

Should the final academic prototype retain its current modular Laravel API with a Flutter Web client, or be split into independently deployed workflow and notification services before Week 18?

## Assumptions and constraints

- One student must explain, operate, test, and maintain the solution.
- The environment is controlled nonproduction and uses fictional data.
- Flutter Web remains the required browser interface.
- Existing evidence covers authentication, authorization, authenticated exchange, automation, hardening, performance, health checks, and recovery.
- Production infrastructure, centralized secrets, institutional identity, and operational support are unavailable.

## Alternatives

### Alternative A — Modular monolith with queued automation

Flutter Web calls one versioned Laravel API. Workflow services, authorization, persistence, automation jobs, health checks, and structured logs remain separate modules within one deployable backend. Permanent delivery failures enter a human-action queue.

### Alternative B — Split workflow and notification services

Flutter Web calls an API gateway. Workflow persistence and automation delivery run as separate services connected through a broker. Each service has independent deployment, health, scaling, secrets, logs, and recovery responsibilities.

## Weighted score

Scores use 1 for poor fit and 5 for strong fit. Weighted total equals score multiplied by weight.

| Criterion | Weight | A score | A weighted | B score | B weighted |
| --- | ---: | ---: | ---: | ---: | ---: |
| Functional fit | 20 | 5 | 100 | 5 | 100 |
| Security and data ownership | 15 | 4 | 60 | 3 | 45 |
| Reliability in available environment | 15 | 4 | 60 | 3 | 45 |
| Performance for measured workload | 10 | 4 | 40 | 4 | 40 |
| Implementation and change effort | 15 | 5 | 75 | 1 | 15 |
| Available skills and operability | 10 | 5 | 50 | 2 | 20 |
| Ease of verification | 10 | 5 | 50 | 2 | 20 |
| Future scaling flexibility | 5 | 3 | 15 | 5 | 25 |
| **Total out of 500** | **100** |  | **450** |  | **310** |

## Sensitivity analysis

If future scaling flexibility rises from 5% to 25%, subtracting proportionally from implementation effort and ease of verification, Alternative A remains ahead because the current workload does not require independent scaling and the operational environment cannot support a broker and multiple services responsibly. Alternative B becomes preferable only when all of the following are true: notification volume needs independent scaling, an organization owns the broker and services, centralized observability exists, service credentials can be managed safely, and cross-service recovery is tested.

## Trade-offs

Alternative A reduces deployment and diagnostic complexity, keeps transactions local, and matches the student's demonstrated skills. Its disadvantages are shared scaling, a larger failure domain, and the risk of weak module boundaries if the code grows without discipline.

Alternative B isolates delivery failures and supports independent scaling. Its disadvantages are distributed transactions, duplicated operational controls, additional secrets and network paths, higher test cost, and more failure modes than the current evidence can support.

## Final recommendation

Retain Alternative A for the Week 17 and Week 18 academic build. Preserve explicit service classes, versioned API routes, queued delivery boundaries, idempotency, safe logs, and human-action routing so a future authorized team can extract a service only when measured demand and operational ownership justify it.

## Failure case

Notification or clearing-office dependency failure must not roll back an already valid workflow state or trigger unbounded retry. The current design records bounded attempts and routes permanent failure to human action. A split design would additionally require broker redelivery, dead-letter ownership, and distributed trace evidence that are not available.

## One-page interpretation

### Observed facts

The current backend passed prior functional, security, load, health, and recovery checks. Week 16 measured 400 successful peak requests with p95 of 550.07 ms in the controlled environment. The application already isolates workflow behavior into services and queues automation delivery without requiring separate deployments.

### Reasoned conclusion

The architecture question is not whether microservices can scale; it is whether the added distribution improves the bounded Student Clearance Workflow under present constraints. It does not. The measured workload is within the current design's demonstrated capacity, while a split would add credentials, network dependencies, deployment units, and recovery obligations without an available operations team.

### Recommendation

Keep the modular monolith for the assessed prototype and document extraction conditions for future review. Reconsider a split only after broader staging produces evidence of a specific scaling or ownership problem that cannot be solved safely within the current deployment.

## Residual risk and review condition

The recommendation does not establish production readiness. Review it after institutional identity integration, MariaDB staging, centralized monitoring, backup restoration, HTTPS hosting, and a real operational-owner decision are available.
