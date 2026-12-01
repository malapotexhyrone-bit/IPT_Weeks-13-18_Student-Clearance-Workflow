# Activity 1 — Measurable UAT Criteria

## Decision question

What measurable evidence is sufficient for an authorized reviewer to decide whether the Student Clearance Workflow is fit for a controlled academic demonstration without treating the prototype as production ready?

## Scope and authority

The bounded process is clearance initiation, office-task creation, office review, deficiency reporting, student resolution, office re-review, approval, completion, and administrator review of permanent automation failures. Data is fictional and the environment is nonproduction.

The student may prepare and technically execute the scenarios. Final organizational acceptance belongs to the instructor or the assigned university-office representative designated by the instructor. No such person's acknowledgment is claimed in this record; the acceptance decision remains pending actual participation.

## Measurable criteria

| ID | Actor | Scenario | Acceptance criterion | Required evidence | Decision authority |
| --- | --- | --- | --- | --- | --- |
| UAT-01 | Student | Initiate clearance | A valid active term creates exactly one clearance and one pending task per active office; the response is `201`. | API response, database assertions, browser state | Authorized office representative or instructor |
| UAT-02 | Office reviewer | Record deficiency | The assigned reviewer can record a 5–1000 character deficiency; the task becomes `deficiency`. | API response, event record, office UI | Authorized office representative |
| UAT-03 | Student | Resolve deficiency | Only the owning student can submit a valid resolution; the task becomes `awaiting_re_review`. | API response, ownership adverse test, student UI | Authorized office representative or instructor |
| UAT-04 | Office reviewer | Re-review and approve | The assigned office can approve after resolution; an open deficiency prevents approval. | API response and conflict-path test | Authorized office representative |
| UAT-05 | System | Complete clearance | Overall status becomes `completed` only after every office task is approved, and completion is recorded once. | Full-journey test and event assertions | Authorized office representative or instructor |
| UAT-06 | Security boundary | Reject misuse | Missing authentication returns `401`; wrong role, wrong office, and another-student actions return `403` without state change. | Repeatable adverse tests | Instructor or authorized administrator |
| UAT-07 | Reliability boundary | Unavailable dependency and recovery | No active office returns a bounded `503` and creates no partial records; after restoring one controlled office, the same operation succeeds. | Failure and recovery test results | Instructor or authorized administrator |
| UAT-08 | Flutter Web | Usability and responsive presentation | Login and primary workflow remain readable and operable at desktop and narrow widths, with loading, empty, validation, authorization, network, and server-error feedback. | Genuine browser screenshots and existing widget tests | Representative user and instructor |
| UAT-09 | Administrator | Human-action review | Only an administrator can inspect permanent automation failures and request eligible bounded retries. | API authorization tests and administrator UI | Authorized administrator |
| UAT-10 | Maintainer | Reproducibility | A maintainer can set up the repository from sanitized instructions, validate `docs/openapi.yaml`, and rerun the Week 17 and regression tests without live secrets. | README, OpenAPI file, logs, commands, test reports | Instructor or designated maintainer |

## Two feasible UAT approaches

### Approach A — Scripted technical dry run plus supervised stakeholder session

The student first executes the repeatable API and Flutter checks, then an authorized participant follows a role-based script while the student records observations without coaching the result.

Advantages: reproducible baseline, clear separation between technical verification and user acceptance, safe controlled data, and easier defect reproduction. Disadvantages: requires scheduling an authorized participant and cannot claim acceptance until that session occurs.

### Approach B — Unscripted demonstration followed by verbal feedback

The student demonstrates the workflow and asks for general comments.

Advantages: lower preparation time and flexible conversation. Disadvantages: inconsistent coverage, weak traceability, easy omission of adverse paths, and no reliable acceptance threshold.

## Decision

Use Approach A. It has stronger evidence and prevents a successful demonstration from being misrepresented as stakeholder acceptance. Approach B is rejected as the primary method because it cannot reliably support acceptance or rejection decisions.

## Adverse case and safe behavior

When no active clearing office is configured, initiation must return `503 CLEARING_OFFICES_UNAVAILABLE`, create no clearance or office task, retain a correlation identifier, and allow a later successful request after the controlled configuration is restored.

## One-page interpretation

### Observed facts

The application already enforces student ownership, office assignment, role boundaries, server validation, bounded automation retries, correlation identifiers, and safe error envelopes. The dedicated Week 17 test is designed to exercise the normal deficiency-resolution journey and five adverse or recovery paths. Actual results are recorded only after execution.

### Reasoned conclusion

Measurable criteria are necessary because “the workflow works” does not identify which role acted, which state transition occurred, what failure was attempted, or what evidence supports the result. A scripted technical dry run can prove repeatable behavior, but it cannot substitute for an authorized user's acceptance judgment.

### Recommendation

Complete the technical dry run and preserve screenshots, then arrange one supervised session with the instructor-designated acceptance authority. Record the participant's role, date, scenario results, findings, disposition, and acknowledgment. Until that occurs, describe the build as technically prepared for UAT and conditionally suitable for controlled academic demonstration, not accepted for organizational use.

## Limitations and next improvement

The controlled local environment does not prove production identity integration, institutional data governance, centralized alerting, backup restoration, endurance, or operational staffing. The next improvement is a real acknowledged UAT session followed by retesting of any approved change.
