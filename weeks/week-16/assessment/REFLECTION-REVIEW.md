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

## Student confirmation

- [x] I reviewed and approved the final reflection wording.
- [ ] I checked the figures against the Week 16 result files.
- [ ] I can explain each answer without reading it word for word.
- [ ] I understand that the recommendation is not a production-readiness claim.
