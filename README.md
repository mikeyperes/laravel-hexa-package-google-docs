# laravel-hexa-package-google-docs

Reads, writes, formats and copies Google Docs, and checks a document's sharing and its text for an editor. It keeps several Google accounts apart, one of them the default. Files and folders in general belong to the Google Drive package.

## Identity

- Kind: Laravel package, a connector to one outside service
- Package slug: `google-docs`
- Composer name: `hexawebsystems/laravel-hexa-package-google-docs`
- PHP namespace: `hexa_package_google_docs`
- Version: `1.1.24`
- Installed on: Billing, Code, Publish

## Required packages and tools

- PHP `^8.2`.
- `hexawebsystems/laravel-hexa-package-google-drive` `^3.4`: whether a link is Google's, the file calls behind sharing and copies, and its service account when the first account has none of its own.
- `hexawebsystems/laravel-hexa-core` `^11.5.28`: guarded web requests (`SafeOutboundHttpClient`, `SafeOutboundGuzzleClient`), encrypted credentials, settings, sign-in checks, page scripts, documentation page and the package list.
- `google/apiclient` `^2.15`: Google's client, for the Google sign-in.

## Features

### Reading

`GoogleDocsService::fetchDocument($value, $format)` reads a document by its link or ID as `txt` or `html`. A public document needs no key; a private one is read with the default account. Main file: `src/Services/GoogleDocsService.php`.

### Writing

`GoogleDocsWriteService` creates a document from HTML, updates, exports or deletes it, makes a folder, and changes the document itself with Google's own requests. Pictures in the HTML are fetched only from public addresses: up to 12, 4 MB each. Main file: `src/Services/GoogleDocsWriteService.php`.

- `createDocumentFromHtml($title, $html, $folderId, $accountId, $publicEditable)`
- `updateDocumentFromHtml()`, `export()`, `exportDocumentContent()`, `deleteDocument()`, `createFolder()`
- `getNativeDocument()`, `batchUpdateNativeDocument()`, `insertNativeImageFromFile()`

### Several accounts

`forAccount($accountId)` gives a writer for one account and leaves the default as it is. Each account has its own login, way of signing in, folder and sharing address; a new one takes nothing over from another. The first one is called `legacy`. A program that later edits or deletes a document must remember which account made it.

### Text style

`GoogleDocumentFormattingService` gives headings and paragraphs their real size and spacing and checks that Google kept them. Main file: `src/Services/GoogleDocumentFormattingService.php`.

### Documents for an editor

`GoogleDocumentWorkflowService::inspectPublicEditable($url, $requirements)` says whether anyone with the link can edit a document and checks its text: headings, the number of words (`max_word_count`), a featured image (`require_featured_image`). `createPublicEditableCopy()` makes a copy that can be shared. Main file: `src/Services/GoogleDocumentWorkflowService.php`.

## How it is used

Every route needs a signed-in user whose role allows that route name (`web`, `auth`, `locked`, `system_lock`, `two_factor`, `role`).

| Route | Name | What it does |
| --- | --- | --- |
| `GET /settings/google-docs` | `settings.google-docs` | The settings page, with every account |
| `POST /settings/google-docs/accounts` | `settings.google-docs.accounts` | Adds an account by its email address |
| `POST /settings/google-docs/create-folder` | `settings.google-docs.create-folder` | Makes a folder in Drive and, if wanted, the default one |
| `POST /settings/google-docs/default-account` | `settings.google-docs.default-account` | Checks an account and makes it the default |
| `POST /settings/google-docs/general` | `settings.google-docs.general` | Saves the reading settings and one account's way of signing in, address and folder |
| `POST /settings/google-docs/oauth` | `settings.google-docs.oauth` | Saves an account's Client ID, Client secret and refresh token, and tests them |
| `POST /settings/google-docs/service-account` | `settings.google-docs.service-account` | Saves a service account key and tests it |
| `POST /settings/google-docs/smoke` | `settings.google-docs.smoke` | The **Full write test** button: creates and deletes a document |
| `POST /settings/google-docs/test-read` | `settings.google-docs.test-read` | Reads one document |
| `POST /settings/google-docs/test-write` | `settings.google-docs.test-write` | The **Test connection** button: names the signed-in account |
| `GET /settings/google-docs/oauth/callback` | `settings.google-docs.oauth.callback` | Where Google comes back to |
| `GET /settings/google-docs/oauth/redirect` | `settings.google-docs.oauth.redirect` | The **Refresh token** button: goes to Google's sign-in |

It also adds a card to Core's settings page. The package has no commands.

To connect an account the first time:

1. In Google Cloud, open Clients (https://console.cloud.google.com/auth/clients) and create one of the type Web application.
2. Under Authorized redirect URIs add this app's address followed by `/settings/google-docs/oauth/callback`. Keep the Client ID and Client secret.
3. In the same project turn on the Google Drive API and the Google Docs API.
4. On `/settings/google-docs` open Manage settings on the account and save the Client ID and Client secret.
5. Press **Refresh token**, choose that same Google account, and finish within 10 minutes in the same browser.
6. Press **Full write test**.

The settings page explains each error Google can show.

## Settings

Changed on the settings page. For every account:

- `google_docs_default_format`: `txt` or `html`. Default `txt`.
- `google_docs_timeout_seconds`: 5 to 60. Default `15`.
- `google_docs_user_agent`: how it names itself to Google. Default: `HexaGoogleDocs/1.1`, without an app's address.
- `google_docs_max_preview_chars`: 200 to 5000. Default `1600`.
- `google_docs_default_account`: the account used when a program names none. Default `legacy`.

For one account, as `google_docs_<name>` for `legacy` and `google_docs_account_<id>_<name>` for the others: `auth_mode` (`public_read`, `oauth_user` or `service_account`), `owner_email` (who gets access to a new document, nobody when it is empty; it does not choose the account), `default_folder_id`, `connected_email` and `label`.

The Client ID, Client secret, refresh token and service account key are kept encrypted in Core's credential store, under `google-docs` or `google-docs-<account>`.

`config/google-docs.php` holds `version`, `enabled` (`HWS_GOOGLE_DOCS_ENABLED`, default `true`; `false` turns the whole package off) and the defaults of the settings above: `default_format`, `timeout_seconds`, `user_agent`, `max_preview_chars`, `auth_mode`, `owner_email` and `default_folder_id`, each with its own `HWS_GOOGLE_DOCS_...` name.

## Stored data

No tables. Core keeps the settings and credentials.

## What it calls

- `docs.google.com`, `docs.googleapis.com`, `www.googleapis.com` (Drive) and `oauth2.googleapis.com`.
- `GoogleDriveApiClient` and `GoogleDriveService` of Google Drive.
- Hexa Core: `SafeOutboundHttpClient`, `SafeOutboundGuzzleClient`, `CredentialService`, `Setting`, `PackageAssetRegistry`, `PackageRegistryService` and `DocumentationService`.

## Code layout

- `src/Services`: reading, writing, sign-in, style and the editor's checks.
- `src/Http/Controllers`: the settings page and Google's sign-in.
- `src/Providers`: registration.
- `resources/views`, `resources/js`: the settings page and its script.
- `doc`: an older note on reading and on several accounts.

## Tests

Covered: reading within its size limit, text style, the limits on pictures and their addresses, the guarded requests to Google, sharing and copies, the text checks, and the settings page. No live request.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-google-docs`
