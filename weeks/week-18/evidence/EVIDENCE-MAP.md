# Week 18 Evidence Map

**Baseline:** `75ba60f`, Week 17 annotated tag. **Run:** 3 December 2026, Asia/Manila; PHP 8.2.12, Composer 2.10.2, Flutter 3.47.8, Dart 3.13.7. **Data:** isolated fictional test records. **Week 18 final commit:** pending student approval.

| Requirement → decision | Implementation | Verification and actual result | Limitation |
| --- | --- | --- | --- |
| Student initiation and one task per active office → server owns state | `backend/app/Services/ClearanceInitiationService.php`; Flutter student dashboard | `W18-FOCUSED.xml`: normal journey; Week 17 `w17-student-clearance-desktop.jpg` | Current browser image was captured 2 December, not a Week 18 live session |
| Deficiency, resolution, re-review, all-office completion → human office decision | office review/resolution controllers and workflow tests | focused XML; Week 17 deficiency, re-review and completed images | Actual university office policy not approved by this record |
| Least privilege and validation → API-side checks | `backend/routes/api.php`, controllers, role middleware | focused XML: `422`, `401`, wrong-office `403`, other-student `403`; full XML | Controlled identities only |
| Safe failure/recovery → no partial clearance | clearance initiation service | focused XML: `503`, zero records, restoration succeeds | Isolated fixture, not production outage |
| Reminder, escalation, completion record, bounded retry → automation worker and human action | `ClearanceAutomationService`, `AutomationDeliveryService` | focused XML: delivery and human-action tests; Week 13 logs | Controlled notification adapter, no real delivery proof |
| Protected exchange → local HTTPS, authenticated encryption, replay checks | secure exchange code and example config | Week 14 IA5 and secure-exchange tests in full XML | No production certificate/service |
| Responsive Flutter and feedback states → role-specific widgets | `frontend/lib/` | `W18-FLUTTER-ANALYZE.txt`; `W18-FLUTTER-TEST.json` (16 successes); genuine Week 17 desktop/narrow images | Fresh Week 18 desktop/narrow login check completed; full Week 18 workflow browser run pending |
| Measured deployment reliability → controlled workload and recovery | Week 16 evaluation | Week 16 measurements and recovery record | One local machine/workload; operational gates pending |
| UAT → technical scripts plus authorized acceptance | Week 17 plan/results | 6 Week 17 journey tests included in focused XML | Stakeholder UAT and acknowledgment pending |
| Technical defense and individual reflection → evidence-first rehearsal | Week 18 demo, Activities 1–2, E3 brief | Prepared documents; actual student/peer/panel outcomes pending | Human performance cannot be inferred |

## Original browser images and provenance

Two fresh app-only login captures are under `screenshots/application/`. `w18-live-login-narrow.png` was captured on 3 December 2026 at 07:04:49 +08:00 from a 764-pixel Chrome window; `w18-live-login-desktop.png` was captured at 07:05:01 +08:00 from a 1536-pixel maximized window. The saved images crop only browser chrome, bookmarks, and cursor from the genuine Windows captures. No credential was entered. Both show the live Flutter Web login screen; the controlled HTTPS API health endpoint returned 200. They support responsive layout and a running app, not the full workflow or login success.

Use the six genuine images under `../../week-17/evidence/screenshots/application/`: `w17-student-clearance-desktop.jpg`, `w17-office-deficiency.jpg`, `w17-student-deficiency.jpg`, `w17-office-re-review.jpg`, `w17-clearance-completed.jpg`, and `w17-student-clearance-narrow.jpg`. They were captured on 2 December 2026 from the running controlled Flutter Web build and visually checked in Week 17. They remain in their original folder; no copy is relabeled as a Week 18 capture. Week 17 evidence index has the state-by-state mapping. Source screenshots from earlier weeks show implementation, not live behavior.

## Reproduction and evidence integrity

Focused and full Laravel JUnit XML and Flutter machine JSON are under `evidence/test-results/`. Run commands and adverse paths are in `assessment/FINAL-DEMONSTRATION-AND-RECOVERY.md`. Automated results were rerun on the unchanged Week 17 application code after branching. The XML test results do not prove browser usability or stakeholder acceptance. The central Week 18 DOCX identifies the two fresh login captures and six reused Week 17 images by date. Its eleven pages were exported through Word and visually inspected; the original images remain in their respective repository folders. No live secret-pattern scan is described as a guarantee of secret absence; inspect all proposed staged files and captures manually before commit.
