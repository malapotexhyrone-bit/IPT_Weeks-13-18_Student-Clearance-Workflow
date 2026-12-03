# E3 Final Portfolio and Defense Brief

## Evidence chain

The review question is whether the bounded Project 8 workflow can be explained from requirement through decision, implementation, verification, and limitation. Use `../evidence/EVIDENCE-MAP.md` as the entry point. The complete Flutter Web workflow and controlled API are the live demonstration, while machine-readable reports and dated genuine captures are backup evidence. The instructor or authorized panel, not the student or this document, evaluates the examination.

| Decision | Why | Alternative and disadvantage | Evidence | Remaining risk |
| --- | --- | --- | --- | --- |
| Laravel API owns role and state checks | Browser requests are untrusted | Client-only checks would be bypassable | `backend/routes/api.php`, role tests | Institutional identity not integrated |
| One modular API plus Flutter Web | Simple bounded academic deployment | Separate workflow/notification services add broker and recovery duties | Week 17 AS3, Week 16 measured workload | No scale claim beyond measured workload |
| Sequential office completion and auditable transitions | Completion needs every office approval | Auto-approval would erase human accountability | `Week17UatTest`, clearance events | Actual office policy needs authorization |
| Bounded automation with human action | Dependency failure must not retry forever | Unlimited retry risks duplicates and noise | `ClearanceAutomationTest`, Week 13 logs | Real delivery not verified |
| Local HTTPS and authenticated encryption for controlled exchange | Minimize and protect integration payload | Plain local HTTP cannot demonstrate transport protection | Week 14 IA5 tests and TLS record | No production certificate or service |
| Live demo with dated backup evidence | Permits truthful recovery from demo outage | Screenshot-only presentation cannot prove live API | demo script, focused XML, original Week 17 captures | Live Week 18 performance pending |

## Oral explanation route

Open with the workflow boundary and role matrix. Trace a student request through Laravel validation, database task creation, office review, deficiency resolution, re-review, all approvals, completion event, and the notification record. Show why another student and a wrong office are rejected. Explain the unavailable-office `503` and zero partial records, then restoration. Identify the correlation/evidence trail without exposing secrets. State that one controlled run and local performance measurements do not prove stakeholder acceptance or production reliability.

## Portfolio verification

Source: `backend/`, `frontend/`, manifests and lockfiles, migrations and fictional seeders. Contract: `docs/openapi.yaml`. Decisions and maintenance: Week 17 SA9/AS3 and maintenance plan. Automation: Week 13 report and `ClearanceAutomationTest`. Security: Week 14 SA8/IA5 and secure-exchange tests. Hardening: Week 15 IA6. Performance/deployment: Week 16 report and measurements. UAT: Week 17 technical dry run; real stakeholder acknowledgment pending. Week 18: focused/full regression, evidence map, demo script, peer review worksheet, viva prompts, reflection and handover. Original screenshots stay in their week folders. No claim is made that a panel, peer, or stakeholder has signed off.

## Examination and ethical boundary

The student must personally perform the live demo, answer viva questions, check the reflection and individual-contribution statement, disclose AI assistance under institutional policy, and preserve actual examiner results. Do not use real records, credentials, or fabricated logs. The controlled academic build is not authorized for production use.
