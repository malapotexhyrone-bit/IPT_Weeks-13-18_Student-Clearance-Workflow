# Week 17 Reflection Review

## Reliability or security decision

The most important decision was to keep all role, office-assignment, and student-ownership authorization on the Laravel API instead of trusting the Flutter interface. The Week 17 full-journey and adverse tests make this decision visible: the intended actors can move the workflow, while a reviewer from another office and another student receive `403` responses without changing stored state.

## Difficult failure or limitation

The hardest limitation is stakeholder acceptance because it cannot be reproduced by code. Automated tests can prove repeatable behavior, but they cannot prove that a representative user finds the workflow suitable or that an authorized office accepts it. The UAT design therefore keeps technical results and human acknowledgment separate.

## Independent contribution

I can explain and modify the role-based clearance journey represented by `backend/tests/Feature/Week17UatTest.php`, the actual API contract in `docs/openapi.yaml`, and the acceptance criteria in `activities/ACTIVITY-1-MEASURABLE-UAT-CRITERIA.md`. These artifacts show how requirements connect to implementation, verification, and limitations.

## What a maintainer should verify next

Before broader use, an authorized maintainer should verify real stakeholder UAT, MariaDB staging, institutional identity, production HTTPS, centralized monitoring, backup restoration, rollback, and operational ownership. Those tasks are outside the current evidence because this project uses a controlled local environment and no production university authorization.

## Student verification

The student must read this first-person reflection, revise any wording that does not match personal understanding, and be able to explain the cited artifacts during the defense. This record does not claim that the student has already rehearsed or approved the wording.
