# Week 16 Evidence Index

| ID | Evidence | What it proves |
| --- | --- | --- |
| E01 | `test-results/W16-ORDINARY-RESULTS.json` | 100/100, p95 347.79 ms, 9.61 req/s, passed. |
| E02 | `test-results/W16-PEAK-RESULTS.json` | 400/400, p95 550.07 ms, 31.25 req/s, passed. |
| E03 | `test-results/W16-BACKEND-UNAVAILABLE-RESULT.json` | Bounded outage with expected failed acceptance. |
| E04 | `test-results/W16-RECOVERY-RESULTS.json` | Restart followed by 100/100 success. |
| E05 | `test-results/W16-BACKEND-REGRESSION.xml` | 56 tests, 274 assertions. |
| E06 | `test-results/W16-FLUTTER-REGRESSION.json` | 14 Flutter tests passed. |
| E07 | `screenshots/application/w16-student-clearance-narrow.png` | Genuine app-only narrow dashboard; no ChatGPT content or secret. |
| E08 | Health controller, probe, routes, tests | Separate live/ready behavior and safe failure. |
| E09 | load runner and profiles | Repeatable role-scoped workloads without stored tokens. |
| E10 | HTTPS config/start script | Controlled environment separation. |
| E11 | laboratory log | Actual failure, recovery, and limitations. |

The PNG was opened after saving and visually inspected. A prior full-screen capture containing the Codex chat was deleted and is not proposed for staging. Screenshots supplement executable results and do not substitute for them.
