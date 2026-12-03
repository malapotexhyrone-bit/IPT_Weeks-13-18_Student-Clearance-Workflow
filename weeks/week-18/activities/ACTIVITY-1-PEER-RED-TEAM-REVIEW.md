# Activity 1 — Peer Red-Team Review

**Status:** A self-audit and peer worksheet are prepared. No other student's work was inspected, and no peer contribution to this individual submission is claimed. The Project 8 guide prohibits collaboration on implementation, evidence, documentation, or defense unless the instructor explicitly permits a limited peer-learning activity. Obtain that permission before any actual peer exchange; otherwise submit the self-audit and mark the peer part pending.

## Decision record and review matrix

Question: how should unsupported claims be found before the formal defense? Option A is a controlled self-audit against the module, test files, and evidence index. It is immediately repeatable but can miss the author's blind spots. Option B is an instructor-authorized bounded peer challenge that examines claims and questions without coauthoring submitted work. It can reveal unclear explanations but requires explicit permission and careful protection of individual work. Use A now; B only if authorized. The acceptance authority for the final result is the instructor-designated examiner.

| Challenge | Finding from current evidence | Disposition / question for permitted peer |
| --- | --- | --- |
| Is normal clearance complete? | Week 17 journey test and browser captures cover deficiency, re-review, approvals, completion. | Ask reviewer to identify the final status proof. |
| Are four adverse paths present? | Invalid `422`, unauthenticated `401`, wrong office `403`, other student `403`, unavailable office `503` and recovery in focused XML. | Ask which path has browser evidence versus test evidence. |
| Is notification real? | One completion record and bounded delivery behavior tested. | Correct any claim of real external delivery. |
| Is Week 17 UAT accepted? | Technical dry run only; human acknowledgment pending. | Do not equate automation with stakeholder acceptance. |
| Is production readiness proven? | Week 16 controlled local workload only; several operational gates unverified. | State the specific staging and ownership gaps. |
| Can the demo recover? | Preflight and stop/restore/retry script prepared; backup images dated Week 17. | Rehearse outage without altering shared data. |

## One-page interpretation

**Observed:** The 3 December focused run passed 16 tests and 86 assertions. It covers the normal path, five adverse/recovery conditions, automation retry, human action, and notification record. The complete backend regression passed 62 tests and 317 assertions. The Week 17 captures show a genuine running Flutter Web journey and narrow layout. No peer review occurred in this Week 18 work.

**Reasoned conclusion:** Technical evidence is sufficient to rehearse a bounded defense, but it cannot establish an independent peer challenge, stakeholder acceptance, or panel evaluation. A claim of production readiness or actual external notification would be unsupported. The selected self-audit preserves the individual-project boundary and makes these gaps visible.

**Recommendation:** Ask the instructor whether a limited peer critique is permitted and, if so, record reviewer role, date, exact questions, findings, corrections, and the student's own response without sharing or importing another student's implementation. If not permitted, keep this peer step pending and use the self-audit in the defense. The next realistic improvement is a permitted timed rehearsal with a recorded actual outcome.
