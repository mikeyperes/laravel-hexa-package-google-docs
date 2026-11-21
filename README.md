# .

Shared Google Docs reading, writing, permission validation, editorial scanning, and document-copy workflows.

## Identity

- Kind: Laravel support package
- Version: `1.1.18`
- Composer name: `hexawebsystems/laravel-hexa-package-google-docs`
- PHP namespace: `hexa_package_google_docs`
- Requires: `php` ^8.2, `hexawebsystems/laravel-hexa-package-google-drive` *
- Installed: in a Hexa Core app, `packages/hexawebsystems/.`

## Features

- **GoogleDocsOAuthController** (`src/Http/Controllers/GoogleDocsOAuthController.php`): class.
- **GoogleDocsSettingController** (`src/Http/Controllers/GoogleDocsSettingController.php`): class.
- **GoogleDocsServiceProvider** (`src/Providers/GoogleDocsServiceProvider.php`): class.
- **GoogleDocsOAuthService** (`src/Services/GoogleDocsOAuthService.php`): class.
- **GoogleDocsService** (`src/Services/GoogleDocsService.php`): class.
- **GoogleDocsWriteService** (`src/Services/GoogleDocsWriteService.php`): class.
- **GoogleDocumentFormattingService** (`src/Services/GoogleDocumentFormattingService.php`): class.
- **GoogleDocumentWorkflowService** (`src/Services/GoogleDocumentWorkflowService.php`): class.

## How it is used

Pages and endpoints:

- `GET /settings/google-docs` (`settings.google-docs`)
- `POST /settings/google-docs/accounts` (`settings.google-docs.accounts`)
- `POST /settings/google-docs/default-account` (`settings.google-docs.default-account`)
- `POST /settings/google-docs/general` (`settings.google-docs.general`)
- `POST /settings/google-docs/oauth` (`settings.google-docs.oauth`)
- `GET /settings/google-docs/oauth/redirect` (`settings.google-docs.oauth.redirect`)
- `GET /settings/google-docs/oauth/callback` (`settings.google-docs.oauth.callback`)
- `POST /settings/google-docs/service-account` (`settings.google-docs.service-account`)
- `POST /settings/google-docs/test-read` (`settings.google-docs.test-read`)
- `POST /settings/google-docs/test-write` (`settings.google-docs.test-write`)
- `POST /settings/google-docs/create-folder` (`settings.google-docs.create-folder`)
- `POST /settings/google-docs/smoke` (`settings.google-docs.smoke`)

## Settings

Hexa Core settings read or written by the package: `google_docs_account_`, `google_docs_default_account`, `google_docs_default_format`, `google_docs_max_preview_chars`, `google_docs_timeout_seconds`, `google_docs_user_agent`.

Config `config/google-docs.php`: `version`, `enabled`, `default_format`, `timeout_seconds`, `user_agent`, `max_preview_chars`, `auth_mode`, `owner_email`, `default_folder_id`.

## What it calls

- Other Hexa packages: `hexa_package_google_drive`.
- Outside services: `developers.google.com`, `docs.google.com`, `docs.googleapis.com`, `drive.google.com`, `oauth2.googleapis.com`, `support.google.com`, `www.googleapis.com`.

## Code layout

- Service provider: `hexa_package_google_docs\Providers\GoogleDocsServiceProvider`.
- Folders: `src/Http/Controllers/`, `src/Providers/`, `src/Services/`.
- Views: `resources/views/` (2 entries).

## Tests

`tests/` holds 7 test file(s). Run them from the host app with `php artisan test packages/hexawebsystems/./tests`.
