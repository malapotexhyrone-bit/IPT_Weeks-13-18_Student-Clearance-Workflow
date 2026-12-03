# Week 17 UAT Results and Findings

## Status boundary

This record contains the developer-executed technical UAT dry run. It does not claim that an external stakeholder, university office, instructor, or acceptance authority participated or approved the system. The signed or acknowledged UAT decision remains pending.

## Technical scenario results

The result fields below are updated from actual execution artifacts, not anticipated behavior.

| Scenario | Expected result | Actual technical result | Status | Evidence |
| --- | --- | --- | --- | --- |
| Normal deficiency-resolution journey | Initiate, report, resolve, re-review, approve all tasks, complete once | Completed through representative student, two reviewers, and administrator; completion and four event types asserted | Pass | `evidence/test-results/W17-UAT-FOCUSED.xml` |
| Invalid term | `422`, no partial records | Returned `422`; zero clearance and office-task records asserted | Pass | Focused test report |
| Missing authentication | `401`, no state change | Returned `401 UNAUTHENTICATED` | Pass | Focused test report |
| Wrong office | `403`, no deficiency created | Returned `403 OFFICE_TASK_FORBIDDEN`; zero deficiencies asserted | Pass | Focused test report |
| Another student | `403`, deficiency remains open | Returned `403 DEFICIENCY_FORBIDDEN`; original deficiency remained open | Pass | Focused test report |
| Unavailable offices and recovery | `503` with no partial record, then success after restoration | Returned bounded `503` with zero partial records; succeeded with one task after restoring one office | Pass | Focused test report |
| Backend regression | All existing and Week 17 tests pass | 62 tests and 317 assertions passed with zero failures | Pass | `evidence/test-results/W17-BACKEND-REGRESSION.xml` |
| Flutter regression | Existing widget and state tests pass | Flutter analysis reported no blocking issue and all 16 recorded tests succeeded | Pass | `evidence/test-results/W17-FLUTTER-REGRESSION.json` |
| OpenAPI validation | Specification parses and references resolve | OpenAPI 3.1.1 parsed; 15 paths, 14 schemas, and 79 local references resolved | Pass | `evidence/test-results/W17-OPENAPI-VALIDATION.txt` |

## Controlled browser walkthrough

On 2 December 2026, the running Flutter Web build was exercised with fictional accounts and the controlled Week 17 SQLite data. The observed journey progressed from four pending office tasks to a Library deficiency, student resolution, Library re-review, approval by all offices, and overall completion. Six clean application screenshots preserve the visible states in `evidence/screenshots/application/`. This developer-executed walkthrough is technical evidence only and is not stakeholder acceptance.

## Findings register

| ID | Source | Classification | Finding | Disposition | Retest |
| --- | --- | --- | --- | --- | --- |
| W17-F01 | Documentation audit | Observation | Stakeholder acceptance cannot be inferred from automated tests or screenshots. | Keep sign-off pending and use an explicit acknowledgment boundary. | Verify all Week 17 records use the same boundary. |
| W17-F02 | API handover audit | Minor documentation gap | The implemented API did not yet have one complete OpenAPI 3.1.1 handover file. | Add `docs/openapi.yaml` matching actual routes, roles, requests, responses, and error envelopes. | Parse and inspect the final specification. |
| W17-F03 | UAT traceability audit | Minor evidence gap | Prior tests covered the component paths but no single Week 17 test joined the representative-role deficiency journey and recovery boundary. | Add `Week17UatTest.php` with one full journey and five adverse or recovery cases. | Run focused and complete backend regression. |

## Stakeholder findings and acceptance

- Participant: pending actual authorized participant
- Participant role: pending designation by instructor
- Session date: not conducted
- Acceptance decision: pending
- Approved fixes: none, because no stakeholder session has occurred
- Stakeholder retest: pending only if an authorized finding is approved for correction

## Conditional conclusion

When the technical result table is complete, it can establish that the prepared scenarios are reproducible and that the implementation behaves as specified in the controlled environment. It cannot establish organizational usability or acceptance. The external session and acknowledgment remain required for a complete UAT claim.
