# Week 16 Reflection Review

**Student:** Malapote, Xhyrone Wayne N.

**Course/Section:** BSIT 3-A

**Project:** Project 8 — Student Clearance Workflow

**Week:** 16 — Performance, Reliability, and Deployment Evaluation

## Final reflection — student approved

Week 16 helped me understand that performance and reliability testing involves more than checking whether an application works. I learned to measure response time, throughput, error rates, resource usage, and system behavior during ordinary and peak workloads. The ordinary workload recorded a p95 response time of 347.79 ms, while the peak workload recorded 550.07 ms. Both met the selected thresholds, but these results only represent the controlled local environment and do not prove production capacity.

I also learned the importance of separating liveness and readiness checks. Liveness confirms that the application is running, while readiness verifies that essential dependencies, such as the database, are available. During the controlled failure test, requests failed within bounded time limits instead of waiting indefinitely. After restarting the API, all 100 recovery requests completed successfully. However, this only verified restart recovery—not database restoration or complete version rollback.

The evaluation also revealed an important limitation: Apache worker memory increased from approximately 48.3 MB to 397.7 MB. This means a longer endurance test is needed to determine whether the increase indicates a memory problem. MariaDB testing, backup restoration, full rollback, complete HTTPS deployment, and monitoring ownership also remain unfinished.

Based on the evidence, I recommend the Student Clearance Workflow only for a controlled academic nonproduction demonstration. Before considering a broader deployment, I would retest the system with MariaDB, investigate memory usage, rehearse backup restoration and rollback, and establish proper monitoring and escalation responsibilities. This activity taught me to make readiness decisions based on measurable evidence and to state limitations honestly instead of claiming that a system is production-ready without sufficient testing.

## Technical-defense review questions

1. **Why did you use p95?**

   It represents the slower experience of most requests better than an average, which can hide outliers.

2. **Why are liveness and readiness different?**

   The application process may be running while its database is unavailable. Readiness prevents traffic from reaching that unhealthy dependency state.

3. **What did the recovery test prove?**

   It proved bounded failure and successful restart recovery for the tested configuration. It did not prove database restoration or version rollback.

4. **Why is the recommendation conditional?**

   The test was short, local, and used SQLite. MariaDB, endurance behavior, backup restoration, complete rollback, production HTTPS, and monitoring ownership remain unverified.

## Required module prompt responses

1. **Which decision had the greatest effect on reliability or security, and what evidence changed or confirmed your view?**

   Separating liveness from readiness had the greatest effect. The focused readiness test confirmed that the application can remain executable while a required database dependency is unavailable, and that the safe response is a correlated HTTP 503 rather than a false healthy status.

2. **Which failure or limitation was most difficult to reproduce, and how would you improve the test design?**

   The unexplained Apache memory increase was harder to interpret than the controlled outage because the short profiles provide only before-and-after observations. I would add a longer endurance profile with scheduled Apache, PHP, database, latency, and error samples so a trend can be separated from normal caching or process growth.

3. **What part can you explain and modify independently, and which artifact demonstrates it?**

   The reproducible contribution to rehearse is the workload definition in `tools/week16-workload-profiles.json` and its execution by `tools/run-week16-load-test.php`. A safe modification would change a declared request count, mix, or threshold, rerun the controlled profile, and explain how the evidence and conclusion changed. I must personally confirm this capability during rehearsal.

4. **What should an authorized maintainer verify next, and why is it outside the current evidence?**

   The maintainer should restore MariaDB in an isolated authorized environment, run an endurance test, rehearse backup restoration and full rollback, and assign alert ownership. Those actions require database-owner authority, a compatible backup, longer observation time, and managed infrastructure outside the local academic evidence boundary.

## Student confirmation

- [x] I reviewed and approved the final reflection wording.
- [ ] I checked the figures against the Week 16 result files.
- [ ] I can explain each answer without reading it word for word.
- [ ] I understand that the recommendation is not a production-readiness claim.
