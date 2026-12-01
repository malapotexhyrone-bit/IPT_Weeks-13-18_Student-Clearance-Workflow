# Week 17 Evidence Index

## Build and environment

- Branch: `week-17-uat-documentation-evaluation`
- Baseline tag: `v16.0.0-week16-performance-deployment`
- Baseline commit: `9edd5df23e66885f5f79985a4145a6e390a23483`
- Week 17 commit: pending final student approval
- Execution date and runtime details: recorded in `logs/W17-LABORATORY-LOG.md`
- Data classification: fictional controlled test data only

## Test evidence

| ID | Artifact | Requirement proved | Status |
| --- | --- | --- | --- |
| W17-TEST-001 | `test-results/W17-UAT-FOCUSED.xml` | Normal representative-role path and five adverse or recovery cases | Complete: 6 tests, 43 assertions |
| W17-TEST-002 | `test-results/W17-BACKEND-REGRESSION.xml` | Complete Laravel regression | Complete: 62 tests, 317 assertions |
| W17-TEST-003 | `test-results/W17-FLUTTER-REGRESSION.json` | Flutter widget and state regression | Complete: 16 successful test events |
| W17-TEST-004 | `test-results/W17-OPENAPI-VALIDATION.txt` | OpenAPI parses and local references resolve | Complete: 15 paths, 14 schemas, 79 references |
| W17-TEST-005 | `test-results/W17-PRIVACY-AND-SECRET-SCAN.txt` | No obvious committed live secret pattern in Week 17 artifacts | Complete: no matches |

## Screenshot evidence

All application images below are genuine captures of the running Flutter Web build using fictional controlled data. Each image was visually inspected before inclusion. The app content is isolated from the ChatGPT interface, and the blue glowing GPT cursor/arrow is not present.

| ID | Filename | Visible proof | Status |
| --- | --- | --- | --- |
| W17-APP-001 | `screenshots/application/w17-student-clearance-desktop.jpg` | Initial student clearance at desktop width with four pending offices | Complete |
| W17-APP-002 | `screenshots/application/w17-office-deficiency.jpg` | Library reviewer records a fictional open deficiency | Complete |
| W17-APP-003 | `screenshots/application/w17-student-deficiency.jpg` | Student sees the office action and resolution control | Complete |
| W17-APP-004 | `screenshots/application/w17-office-re-review.jpg` | Reviewer sees the student's resolution and can re-review | Complete |
| W17-APP-005 | `screenshots/application/w17-clearance-completed.jpg` | Four offices and overall clearance are complete | Complete |
| W17-APP-006 | `screenshots/application/w17-student-clearance-narrow.jpg` | The primary student view at narrow responsive width | Complete |

Authorization and unavailable-service behavior is preserved as repeatable machine evidence in `test-results/W17-UAT-FOCUSED.xml`; it is not represented by a substitute or staged screenshot.

## Requirement mapping

| Requirement | Primary artifacts |
| --- | --- |
| Measurable UAT criteria and authority | `activities/ACTIVITY-1-MEASURABLE-UAT-CRITERIA.md` |
| Representative UAT scripts | `assessment/UAT-PLAN-AND-SCRIPTS.md` |
| Findings, dispositions, and sign-off boundary | `assessment/UAT-RESULTS-AND-FINDINGS.md` |
| Architecture alternatives and sensitivity | `activities/ACTIVITY-2-ARCHITECTURE-ALTERNATIVES.md` |
| Final architecture and trust boundaries | `diagrams/WEEK17-FINAL-ARCHITECTURE.md` |
| OpenAPI | `../../docs/openapi.yaml` |
| SA9 evaluation | `assessment/SA9-INTEGRATION-SOLUTION-EVALUATION.md` |
| AS3 report | `assessment/AS3-INTEGRATED-ADVANCED-TECHNICAL-SOLUTION-REPORT.md` |
| Maintenance and handover | `assessment/MAINTENANCE-AND-HANDOVER-PLAN.md` |
| Reflection | `assessment/REFLECTION-REVIEW.md` |

## Central evidence document

`C:\Users\Admin\Documents\IPT\Evidence Document\Week-17-Screenshot-Journey-and-Evidence.docx` contains the six verified images, test summary, requirement mapping, UAT boundary, architecture recommendation, maintenance plan, limitations, and student actions. It was exported through Microsoft Word and all 12 pages were visually inspected after spacing corrections. This file is outside the Git repository by project rule.

## Honesty boundary

Automated tests and screenshots can prove technical behavior in the controlled environment. They do not prove that an external stakeholder participated, approved findings, signed a result, or accepted the system. Those human records remain pending until they actually occur.
