# What this package owns

The connection to Google Docs: reading, writing and formatting documents.

- `docs.googleapis.com/v1/documents`: Google's address for documents.
- `google_docs_default_account`: the setting that says which account writes when none is named.

## How to call it

- Call `hexa_package_google_docs\Services\GoogleDocsService`: `fetchDocument` reads a document as text or HTML.
- Call `hexa_package_google_docs\Services\GoogleDocsWriteService`: creates, updates, exports and deletes documents; `forAccount` picks the account.
- Call `hexa_package_google_docs\Services\GoogleDocumentFormattingService`: gives a document's headings and paragraphs their size and spacing.
- Call `hexa_package_google_docs\Services\GoogleDocumentWorkflowService`: checks sharing and text for an editor, and makes a copy to share.
