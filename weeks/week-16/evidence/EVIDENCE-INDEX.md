# Week 16 Evidence Index

| ID | Evidence | What it proves |
| --- | --- | --- |
| E01 | `test-results/W16-ORDINARY-RESULTS.json` | 100/100, p95 347.79 ms, 9.61 req/s, passed. |
| E02 | `test-results/W16-PEAK-RESULTS.json` | 400/400, p95 550.07 ms, 31.25 req/s, passed. |
| E03 | `test-results/W16-BACKEND-UNAVAILABLE-RESULT.json` | Bounded outage with expected failed acceptance. |
| E04 | `test-results/W16-RECOVERY-RESULTS.json` | Restart followed by 100/100 success. |
| E05 | `test-results/W16-BACKEND-REGRESSION.xml` | 56 tests, 274 assertions. |
| E06 | `test-results/W16-FLUTTER-REGRESSION.json` | 14 Flutter tests passed. |
| E07 | `screenshots/application/w16-login-desktop.png` | Genuine app-only desktop responsive login layout. |
| E08 | `screenshots/application/w16-login-narrow.png` | Genuine page-only narrow responsive login layout. |
| E09 | `screenshots/application/w16-student-clearance-narrow.png` | Genuine app-only authenticated narrow dashboard; no ChatGPT content or secret. |
| E10 | Health controller, probe, routes, tests | Separate live/ready behavior and safe dependency failure. |
| E11 | load runner and profiles | Repeatable role-scoped workloads without stored tokens. |
| E12 | HTTPS config/start script | Controlled environment separation. |
| E13 | laboratory log | Exact build/runtime, prediction, actual failure, recovery, and limitations. |
| E14 | `assessment/REQUIREMENTS-TO-EVIDENCE-MATRIX.md` | Normal and adverse requirements mapped to expected and actual evidence. |
| E15 | `assessment/DEMONSTRATION-AND-DEFENSE-GUIDE.md` | Reproducible demonstration order and backup evidence path. |

The three application PNGs were opened after saving and visually inspected. They contain only the application page or browser application state, use fictional data, and contain no ChatGPT content or secret. A prior full-screen capture containing chat content was deleted. Screenshots supplement executable results and do not substitute for them.
