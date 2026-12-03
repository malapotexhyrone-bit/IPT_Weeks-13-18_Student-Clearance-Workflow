# Activity 1 — Ordinary-Use and Peak-Use Workload Models

The controlled workload represents normal clearance processing and a short enrollment or graduation peak. It exercises liveness, readiness, student clearance status, office task queues, and the administrator failure queue with fictional records only. Tests ran on one Windows computer against `https://localhost:8443/api/v1` and an isolated SQLite database because the existing XAMPP MariaDB data directory could not start safely.

| Profile | Users | Requests | Mix | Thresholds |
| --- | ---: | ---: | --- | --- |
| Ordinary | 4 | 100 | 10% live, 10% ready, 40% student, 30% office, 10% admin | p95 ≤ 750 ms; errors ≤ 1%; ≥ 5 req/s |
| Peak | 16 | 400 | 5% live, 10% ready, 45% student, 30% office, 10% admin | p95 ≤ 1,200 ms; errors ≤ 2%; ≥ 10 req/s |

| Measure | Ordinary | Peak |
| --- | ---: | ---: |
| Success | 100/100 | 400/400 |
| p50 | 290.72 ms | 419.36 ms |
| p95 | 347.79 ms | 550.07 ms |
| p99 | 437.18 ms | 590.67 ms |
| Throughput | 9.61 req/s | 31.25 req/s |
| Error rate | 0% | 0% |

## One-page interpretation

Both profiles passed their declared local thresholds. Peak throughput was about 3.25 times the ordinary result while p95 latency increased by about 202 ms. This supports only a bounded conclusion: the build handled the modeled short academic peak on this computer and dataset without errors.

This is not a production capacity claim. It excludes real network delay, multiple servers, a production database, endurance, and a large university dataset. The Apache worker working set grew from approximately 48.3 MB to 397.7 MB across the observations, so memory behavior needs investigation before broader readiness. The appropriate recommendation is conditional readiness for controlled academic demonstration only.

## Decision record addendum

**Decision question:** What short, reproducible workload can show whether the bounded Student Clearance Workflow remains responsive and reliable during ordinary office use and a foreseeable enrollment or graduation deadline without being misrepresented as a production-capacity test?

### Assumptions, constraints, dependencies, and authority

- The measured system is the approved Project 8 workflow using fictional records only.
- One Windows computer hosts Flutter Web, Apache, Laravel, and the disposable database.
- The measured database is ignored SQLite because the existing XAMPP MariaDB data directory could not be started safely. Results therefore do not describe MySQL performance.
- The workload covers status checks, office queues, health checks, and the administrator failure queue. It does not create real student records or call a production service.
- The student developer may run and stop the controlled test. An authorized administrator would own a real restart or rollback. The instructor is the acceptance authority for this academic evidence, not for operational deployment.

### Workload question boundaries

| Type | Question | Week 16 treatment |
| --- | --- | --- |
| Baseline | Can one user complete the bounded journey correctly? | Covered by functional and Flutter regression tests; not used as a capacity claim. |
| Load | Can the short ordinary and peak mixes meet declared latency, throughput, and error thresholds? | Executed and measured. |
| Stress | Where does the system stop meeting thresholds? | Deferred because intentionally exhausting the shared student computer was outside the safe boundary. |
| Spike | What happens after a sudden jump above the modeled peak? | Not executed; the 16-user peak is a short load profile, not a spike test. |
| Endurance | Does memory or latency degrade during sustained use? | Not executed. Apache memory growth makes this the next investigation. |

### Complete profile definition

| Profile | Users | Requests and duration | Controlled data volume | Think time and warm-up | Thresholds |
| --- | ---: | --- | --- | --- | --- |
| Ordinary | 4 | 100 over 10.401 s | 2 fictional students, 4 offices, 1 active term, existing automation queue | 100 ms between batches; health/readiness precheck serves as warm-up | p95 ≤ 750 ms; errors ≤ 1%; ≥ 5 req/s |
| Peak | 16 | 400 over 12.801 s | Same controlled dataset to isolate concurrency from data growth | No batch delay after the readiness precheck | p95 ≤ 1,200 ms; errors ≤ 2%; ≥ 10 req/s |

### Approaches compared

| Criterion | Versioned PHP runner — selected | External GUI or new load package — rejected for this week |
| --- | --- | --- |
| Functional fit | Exercises authenticated role-specific API requests and health checks. | Could provide richer graphs but would require rebuilding the authenticated setup. |
| Security and privacy | Tokens remain in memory and fictional data is used. | Imported environments can accidentally retain tokens or machine-specific values. |
| Reliability | Fixed timeouts, deterministic mixes, and machine-readable output. | Reproducibility depends on another installation and exported configuration. |
| Performance evidence | Records p50, p95, p99, throughput, errors, status counts, and endpoint timing. | Better time-series visualization, but no requirement justified a new dependency. |
| Effort and skills | Uses installed PHP/cURL already required by Laravel. | Adds installation, training, and configuration work. |
| Ownership | Repository maintainer owns the small script. | Ownership and upgrades expand to another tool. |
| Verification | Another learner can run the documented command and compare JSON results. | Reproduction requires matching a separate tool version and import process. |

The selected approach has no distributed generators, graphical time series, or long-duration scheduling. Those disadvantages prevent a production-capacity conclusion.

### Adverse case and interpretation categories

The adverse profile targeted an unused HTTPS port. Expected safe behavior was bounded transport failure with no retry loop, data mutation, or secret exposure. It produced 100 bounded failures with p95 512.83 ms and was followed by a successful recovery run.

**Observed fact:** Both short profiles passed their local thresholds. Peak throughput was approximately 3.25 times ordinary throughput while p95 increased by approximately 202 ms.

**Reasoned conclusion:** The build handled the modeled short peak on this computer, dataset, and SQLite configuration. The evidence does not establish a breaking point, sustained stability, MariaDB performance, multi-host behavior, or production capacity.

**Recommendation:** Retain conditional academic nonproduction readiness and run an endurance profile with periodic Apache, PHP, database, latency, and error samples after MariaDB is safely restored in an isolated environment.
