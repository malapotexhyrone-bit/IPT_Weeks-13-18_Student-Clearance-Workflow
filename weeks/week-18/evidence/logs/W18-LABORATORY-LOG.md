# Week 18 Laboratory Log

## 3 December 2026, Asia/Manila — baseline

- Continuing repository: `https://github.com/malapotexhyrone-bit/IPT_Weeks-13-18_Student-Clearance-Workflow`.
- Verified remote Week 17 branch and tag target `75ba60fb2802b386a56ed43eb0014a962be1ae7a`; created local `week-18-final-review-defense` from it.
- The existing local edit in `weeks/week-16/assessment/REFLECTION-REVIEW.md` was present before Week 18 and is excluded from this package. It appears to have an accidental filename prefix; it has not been changed or staged here.
- Student reaffirmed instructor approval and registration for Project 8; official registry was not inspected.
- Read the full Module 18 activities, assessments, reflection, guided procedures, and Project 8 guide section.

## 3 December 2026 — execution

- Environment: PHP 8.2.12, Composer 2.10.2, Flutter 3.47.8, Dart 3.13.7, Git 2.55.0. Windows controlled local test environment; isolated fictional database fixtures.
- `php artisan test --filter='Week17UatTest|ClearanceAutomationTest' --log-junit=../weeks/week-18/evidence/test-results/W18-FOCUSED.xml`: 16 passed, 86 assertions.
- `php artisan test --log-junit=../weeks/week-18/evidence/test-results/W18-BACKEND-REGRESSION.xml`: 62 passed, 317 assertions.
- `flutter analyze`: no issues; saved text result.
- `flutter test --machine`: 16 successful test events; saved JSON result.
- `composer audit --locked --no-interaction`: no known security vulnerability advisories; output saved in `test-results/W18-COMPOSER-AUDIT.txt`.
- Focused live-secret pattern scan across Week 18 artifacts: zero matched files. This is a limited scan, not a guarantee of no secrets.
- Controlled failure expected `503`, zero partial records, then success after active office restoration. This matched the focused automated test. The improvement was to make this recovery sequence and backup evidence explicit in the final demo script. No code defect or live outage is claimed.
- GitHub CLI lacked authentication; the public GitHub Release endpoint for the Week 17 tag returned 404, which does not distinguish an absent release from a private repository. Release state was not established and no release action was taken.

## Human and visual boundary

Week 17 genuine browser captures from 2 December remain available as labeled backup evidence. A fresh Week 18 Chrome check confirmed the Flutter login layout at desktop (1536 px) and narrow (764 px) widths while the controlled HTTPS API health endpoint returned 200. Two genuine app-only captures were saved under Week 18 evidence; no credentials were entered. A full Week 18 live workflow, peer review, student timed mock defense, instructor panel assessment, individual viva, student-authored reflection, and stakeholder acceptance remain pending. The central Week 18 DOCX is outside Git under `C:\Users\Admin\Documents\IPT\Evidence Document\`; its eleven pages were exported through Word and visually inspected after pagination correction.

The fresh narrow login screenshot was captured at 07:04:49 +08:00 and the desktop login screenshot at 07:05:01 +08:00 on 3 December 2026. The original captures were cropped to app-only content, visually inspected, and saved under `evidence/screenshots/application/`; no credential was entered.
