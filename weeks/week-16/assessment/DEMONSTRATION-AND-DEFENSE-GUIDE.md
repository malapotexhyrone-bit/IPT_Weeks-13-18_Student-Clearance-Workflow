# Week 16 Demonstration and Defense Guide

## Controlled demonstration sequence

1. State the boundary: Project 8, fictional data, controlled localhost, and no production university connection.
2. Show the desktop login, narrow login, and narrow student-dashboard evidence.
3. Explain the ordinary and peak request mix, thresholds, and why the profiles are not stress or endurance tests.
4. Open the ordinary and peak JSON results and identify p95, throughput, errors, environment, and timestamps.
5. Show `/health/live` and `/health/ready` code/tests and explain why they are separate.
6. Show the bounded unavailable result, predict the safe behavior, and explain why no application mutation occurred.
7. Show the recovery result and distinguish restart from code rollback or data restoration.
8. Present the environment comparison, monitoring map, rollback plan, limitations, and conditional recommendation.

## Backup evidence path

If Apache, Flutter, or the database is unavailable during review, use the preserved screenshots, JSON results, regression files, laboratory log, diagram, and assessment report. State that saved evidence is being shown and do not claim a live demonstration.

## Technical-defense questions

- Why is p95 more useful than an average here?
- What can the ordinary and peak results prove, and what can they not prove?
- Why can an application be live but not ready?
- How were secrets, tokens, and fictional data handled?
- What made the controlled outage bounded and safe?
- What is the difference between restart, recovery, restore, and rollback?
- Why was SQLite used, and why are its results not attributed to MariaDB?
- Which evidence caused broader readiness to be withheld?
- Which file would you modify to change the request mix or threshold?

## Student completion checkpoint

- [ ] I reproduced at least one health check and one saved workload command.
- [ ] I can explain the selected approach and rejected alternative.
- [ ] I can identify `tools/week16-workload-profiles.json` and explain one safe modification.
- [ ] I can explain conditional readiness without reading the report word for word.

Preparation is complete. These personal-rehearsal boxes must be completed by the student; repository changes cannot truthfully pre-complete an oral defense.
