# Week 17 Laboratory and UAT Log

## Entry 001 — Starting-state audit

- Date: 2026-12-02, Asia/Manila
- Repository: `https://github.com/malapotexhyrone-bit/IPT_Weeks-13-18_Student-Clearance-Workflow`
- Verified Week 16 branch and remote commit: `9edd5df23e66885f5f79985a4145a6e390a23483`
- Verified remote annotated tag: `v16.0.0-week16-performance-deployment`
- Week 17 branch created from the Week 16 tag: `week-17-uat-documentation-evaluation`
- Initial working tree: clean
- Week 16 GitHub Release: prior chat left public publication pending confirmation; no release action taken during Week 17.

## Entry 002 — Requirement and implementation review

- Read the complete Module 17 section, including activities, assessments, reflection prompts, completion checklist, and Project 8 guidance.
- Reviewed the prior Week 15 and Week 16 chats, actual Git history, progress records, API routes, workflow services, tests, Flutter screens, and evidence.
- Decision: preserve the current application architecture and add Week 17 test, OpenAPI, UAT, evaluation, and handover artifacts instead of introducing an unnecessary framework or service.

## Entry 003 — Prepared technical UAT implementation

- Added `backend/tests/Feature/Week17UatTest.php`.
- Added `docs/openapi.yaml` using OpenAPI 3.1.1.
- Added role-based UAT criteria, scripts, architecture comparison, final diagram, SA9, AS3, maintenance plan, reflection review, evidence index, and checklist.
- Human acceptance remains explicitly pending.

## Entry 004 — Focused and regression verification

- Date: 2026-12-02, Asia/Manila
- Focused Week 17 UAT: 6 tests, 43 assertions, zero failures.
- Complete Laravel regression: 62 tests, 317 assertions, zero failures.
- Flutter analysis completed before the test command continued.
- Flutter regression: 16 test starts, 16 successful completions, final success `true`.
- Laravel Pint: passed.
- Composer manifest validation: valid under `--strict`.
- Locked Composer security audit: no known advisories.

## Entry 005 — Contract and privacy verification

- OpenAPI 3.1.1 YAML parsed successfully.
- Validated 15 paths, 14 schemas, and 79 resolved local references.
- Scoped Week 17 secret-pattern scan found no match.
- The scan supports review but does not prove the absence of every possible secret; manual screenshot inspection remains required.

## Entry 006 — Controlled browser walkthrough and screenshots

- Started the controlled HTTPS Laravel API and Flutter Web build with the ignored Week 16/17 SQLite data.
- Used fictional student Ari Santos and fictional office accounts.
- Executed the visible journey from four pending offices through a Library deficiency, student resolution, Library re-review, four approvals, and overall completion.
- Captured six app-only images: initial desktop, office deficiency, student deficiency, office re-review, final completion, and narrow responsive view.
- Visually inspected every selected image. None contains credentials, unrelated windows, the ChatGPT interface, or the blue glowing GPT cursor/arrow.
- Authorization and unavailable-service paths remain represented by repeatable automated-test evidence rather than a staged screenshot.

## Entry 007 — Central evidence document

- Created `C:\Users\Admin\Documents\IPT\Evidence Document\Week-17-Screenshot-Journey-and-Evidence.docx` with the required student identification.
- Embedded the six verified screenshots and mapped them to Activity 1, Activity 2, SA9, AS3, focused tests, OpenAPI, architecture, maintenance, limitations, and student actions.
- Exported the DOCX through Microsoft Word for visual QA and inspected all 12 rendered pages.
- Corrected footer crowding on two screenshot pages and repeated the render inspection.
- Final document has readable captions and tables, no clipped content, and an explicit pending-human-acceptance boundary.

## Remaining execution entries

The technical package is ready for the student's final review. External stakeholder UAT, acknowledgment, student reflection verification, commit/push approval, and later tag/release approval remain pending.
