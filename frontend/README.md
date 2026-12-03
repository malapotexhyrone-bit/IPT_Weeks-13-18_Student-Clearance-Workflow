# Student Clearance Flutter Web Client

This Flutter Web client provides student, clearing-office, and authorized-administrator interfaces for Project 8. The Laravel API owns authentication, role selection, authorization, validation, and workflow state.

## Requirements

- Flutter 3.47.8 with web support enabled
- Dart 3.13.7
- A supported Chrome browser
- The controlled Laravel API available through trusted local HTTPS

## Run locally

```text
flutter pub get
flutter analyze
flutter test
flutter run -d chrome --web-port=7357 --dart-define=API_BASE_URL=https://localhost:8443/api/v1
```

Do not embed passwords, private keys, service secrets, or production endpoints in `--dart-define` or source code. Use only fictional seeded accounts and a browser that trusts the controlled localhost certificate.

## Build and verify

```text
flutter build web --release --dart-define=API_BASE_URL=https://localhost:8443/api/v1
```

Verify loading, success, empty, validation, authentication, authorization, network, server-error, and retry states. Check the login and principal workflow at desktop and narrow widths. Week 17 UAT scripts and genuine browser screenshots are indexed under `weeks/week-17/evidence/`; they use fictional data and do not substitute for the pending stakeholder acknowledgment.
