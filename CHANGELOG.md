# Changelog

## 1.1.25 - 2027-01-01
- Added: `composer.json` states the version, so every application can read which version it has installed.

## 1.1.24 - 2026-12-27
- Changed: the Google Drive package (3.4 or newer) says whether a link is in Drive or of a Google document. This package kept a list of Google's sites for that. The same links are accepted.

## 1.1.23 - 2026-12-27
- Removed: the address of one app in the name the package sends to Google until an app saves its own. Apps that sent it have it saved.

## 1.1.22 - 2026-12-27
- Removed: the fixed address every new document was shared with. The address saved on the settings page is used; with none saved, a new document is shared with nobody else.

## 1.1.21 - 2026-12-27
- Changed: `composer.json` declares Hexa Core `^11.5.28`, the lowest version that holds everything this package calls. It was used without being declared.
- Changed: `composer.json` declares `google/apiclient` `^2.15`, Google's client, which the sign-in uses.
- Fixed: `doc/google-docs-public-reader.md` called the package a read-only beta. It now says what the package does: it reads public documents and writes documents as a signed-in account.

## 1.1.20 - 2026-11-28
- Changed: Verify the current guided OAuth reconnect flow in the frontend architecture test.

## 1.1.19 - 2026-11-28
- Changed: Route Google Docs public exports and OAuth SDK calls through Hexa Core's guarded HTTP client.

## 1.1.18 - 2026-09-16
- Added: This changelog starts here; earlier history is in Git.
