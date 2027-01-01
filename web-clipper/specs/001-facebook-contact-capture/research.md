# Research: Monica Web Clipper V1

Checked on 2027-01-01 against `monicahq/monica` and the browsers' documentation. Items marked **To confirm** have a task.

## Browser

| # | Decision | Rationale | Rejected |
| --- | --- | --- | --- |
| R1 | Chrome 148 and Firefox 142 as minimum versions | Chrome has the `browser` namespace [since 148](https://developer.mozilla.org/en-US/docs/Mozilla/Add-ons/WebExtensions/Chrome_incompatibilities), so both run the same calls without a polyfill. Mozilla's linter warns below 142 about the data disclosure key | `webextension-polyfill`, a runtime dependency for old versions only |
| R2 | The selection comes from the context menu event only | FR-005 forbids injection. Chrome [removes line breaks](https://issues.chromium.org/issues/40740672) from it, so parsing collapses white space first and gives one result in both browsers (SC-006) | `scripting.executeScript` on a click: one more permission, and code in the page |
| R3 | The window is an extension page opened with `windows.create` | It stays open when the person returns to the page. A toolbar popup closes | Side panel: two different APIs |
| R4 | The draft is in `storage.session` | It survives the background script stopping and goes when the browser closes (FR-012) | Memory: lost when Chrome stops the service worker |
| R5 | Access to the instance is an optional host permission, asked from the click on "Connect" | Both browsers require a user action. The manifest must declare wide optional patterns to be able to ask for one address | A fixed list: impossible with self-hosted instances |
| R6 | No framework for the pages | Two screens with native controls. Text is set with `textContent`, never as HTML | Preact: a dependency for two forms |
| R7 | Bun bundles and tests. Biome formats and lints | Monica already uses Bun. Two tools cover what the CI asks for | WXT: a framework and its conventions for two manifests |

## Sign-in

| # | Decision | Rationale |
| --- | --- | --- |
| R8 | `identity.launchWebAuthFlow` from the settings page, authorization code with PKCE and `state` | Monica's server accepts public clients and S256. The browser catches the return address without loading it |
| R9 | The addresses come from `/.well-known/oauth-authorization-server`, and the client identifier from `/api/v1/status` | This is how the mobile apps do it. Every address must be on the configured origin, or the sign-in stops |
| R10 | Renewal takes an exclusive `navigator.locks` lock, shared by the pages and the background script | Monica ends a connection when a replaced refresh token returns after 30 seconds (FR-003a) |
| R11 | Chrome: create the store item first, without publishing, and put [its public key](https://developer.chrome.com/docs/extensions/reference/manifest/key) in the development manifest. The return address is `https://<identifier>.chromiumapp.org/` | The identifier is the same in development and in the store. **To confirm**: whether the store package must omit the key |
| R12 | Firefox: `web-clipper@monicahq.com` as identifier | The return address derives from it. **To confirm**: read it with `identity.getRedirectURL()` in both browsers before M-1 is written |

## Parsing

R13. Only these patterns make a proposal. Everything else stays in the note.

| Field | Pattern |
| --- | --- |
| Email | A complete address |
| Phone | International format, starting with `+`. A national number has no country, so it stays text |
| Birthday | A date with its month in words, right after a label such as "Birthday" or "Born on", in English or French. The year is optional |

Names, job, employer and city are typed by the person. Once Chrome has joined the lines, "Works at Dunder Mifflin Lives in Scranton" no longer says where a value ends.

## Monica's API

| # | Finding | Consequence |
| --- | --- | --- |
| R14 | Fields are keyed by identifiers that change with each template. Each one also has a `key` | Supplied templates are mapped by `key`. In another template, an email, a phone or an address is found by its type when only one field has it. Anything else goes to the note |
| R15 | Saving a repeated field deletes the rows that are not sent | Every existing row is sent back with its `id`, values and labels. A repeated field holding a sensitive or file field is never written |
| R16 | A section update leaves out the fields and reminders it is not given | Only the accepted fields are sent |
| R17 | `first_name` is the only name required to create a contact | The window asks for it |
| R18 | 60 requests a minute for each person | One save makes about ten. A 429 is shown with its delay, never retried for a write |
| R19 | No fingerprint and no idempotency key yet (M-2, M-3) | The order of [data-model.md](./data-model.md#save) closes most of the gap |
