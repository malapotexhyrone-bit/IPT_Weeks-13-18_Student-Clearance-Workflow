# Week 17 UAT Plan and Role-Based Scripts

## Identification

- Student: Malapote, Xhyrone Wayne N.
- Course and section: BSIT 3-A
- Project: Project 8 — Student Clearance Workflow
- Baseline: `v16.0.0-week16-performance-deployment`, commit `9edd5df23e66885f5f79985a4145a6e390a23483`
- Environment: controlled local Flutter Web and Laravel API with fictional data
- Planned acceptance authority: instructor-designated university-office representative or instructor
- Current authority status: technical dry run authorized by the student; external stakeholder acknowledgment pending

## Responsibilities

| Role | Responsibility |
| --- | --- |
| Student developer | Prepare environment and controlled data, facilitate without coaching, record actual behavior, preserve evidence, fix only approved findings. |
| Student representative | Initiate clearance, inspect status, and submit a deficiency resolution. |
| Clearing-office representative | Review only assigned tasks, record a deficiency, re-review, and approve eligible tasks. |
| Authorized administrator | Review permanent automation failures and decide whether an eligible retry is appropriate. |
| Acceptance authority | Accept, reject, or conditionally accept the bounded workflow based on recorded criteria. |

## Preconditions

1. Use the Week 17 branch built from the verified Week 16 tag.
2. Use fictional test identities and a fresh controlled database.
3. Start the trusted local HTTPS API and Flutter Web client using repository instructions.
4. Confirm no live credential, token, private key, production URL, or real personal record is visible.
5. Record the commit, runtime versions, date, environment, and evidence filenames.
6. Do not coach a participant to say a result passed.

## Scenario scripts

### UAT-01 — Normal initiation

- Actor: student representative
- Action: sign in, enter active term `2026-2027-1`, and initiate clearance.
- Expected: one in-progress clearance appears with one pending task for each active office; repeated submission does not create duplicate tasks.
- Acceptance: correct term, office list, statuses, and understandable feedback are visible.

### UAT-02 — Deficiency, resolution, and re-review

- Actor sequence: assigned office reviewer, owning student, assigned office reviewer
- Action: reviewer records a fictional missing-item deficiency; student submits a resolution; reviewer re-reviews and approves.
- Expected: states progress from `pending` to `deficiency`, `awaiting_re_review`, and `approved`; all actors see understandable feedback.
- Acceptance: no different office or different student can change the item.

### UAT-03 — Final completion

- Actor: remaining assigned office reviewers
- Action: approve every eligible task.
- Expected: the final approval changes the overall clearance to `completed` once and records a completion event.
- Acceptance: incomplete tasks never produce a completed clearance.

### UAT-04 — Invalid input

- Actor: student representative
- Action: submit a missing or inactive term; attempt a deficiency or resolution note shorter than five characters.
- Expected: `422 VALIDATION_FAILED`, field feedback, and no partial record.

### UAT-05 — Authentication and role boundary

- Actor: unauthenticated browser, student, office reviewer, administrator
- Action: call protected endpoints without a token and with the wrong role.
- Expected: `401` for missing authentication and `403 ROLE_FORBIDDEN` for a wrong role; no state change.

### UAT-06 — Ownership and office assignment

- Actor: peer student and reviewer from another office
- Action: peer attempts to resolve another student's deficiency; wrong office attempts to review a task.
- Expected: `403 DEFICIENCY_FORBIDDEN` or `403 OFFICE_TASK_FORBIDDEN`; original state remains unchanged.

### UAT-07 — Dependency failure and recovery

- Actor: student representative and test facilitator
- Action: run initiation with no active office, then restore one controlled office and repeat.
- Expected: first request returns bounded `503` with no partial record; second request succeeds with one task.

### UAT-08 — Administrator human-action review

- Actor: authorized administrator
- Action: inspect permanent automation failures and request a retry only after the controlled dependency is restored and the item is eligible.
- Expected: non-admin access is rejected; ineligible or exhausted items are not retried indefinitely.

### UAT-09 — Responsive and recovery presentation

- Actor: representative student and office reviewer
- Action: repeat primary tasks at desktop and narrow browser widths; observe loading, empty, validation, authorization, network, and server-error states.
- Expected: labels, actions, status messages, and recovery controls remain readable and operable.

## Finding classification and disposition

| Classification | Meaning | Required disposition |
| --- | --- | --- |
| Critical defect | Data exposure, authorization bypass, corrupted workflow, or unrecoverable state | Stop UAT; fix and rerun affected and regression scenarios. |
| Major defect | Required scenario cannot be completed or produces misleading status | Reject or conditionally accept only after an authorized fix decision. |
| Minor defect | Workflow completes but usability or documentation is unclear | Record, prioritize, and retest if approved for Week 17. |
| Change request | New behavior outside approved scope | Defer unless the instructor authorizes scope change. |
| Observation | No defect; evidence or explanation useful for handover | Record without changing scope. |

## Acknowledgment record

External participant name, role, date, signature, and acceptance decision are intentionally not prefilled. They must be recorded only during a real authorized session. Until then, `UAT-RESULTS-AND-FINDINGS.md` distinguishes the developer-executed technical dry run from stakeholder acceptance.
