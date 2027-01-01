# Contract: Monica API Used by the Extension

The reference is Monica's own, at `/docs/api` on every instance. This file lists what the extension relies on. Test fixtures are real answers copied from Monica's feature tests.

## Sign-in

| Request | Used for |
| --- | --- |
| `GET /api/v1/status` | Recognize a Monica. After M-1, the client identifier of the extension |
| `GET /.well-known/oauth-authorization-server` | `authorization_endpoint`, `token_endpoint`, `revocation_endpoint` |
| Authorization, in the browser's window | `response_type=code`, `client_id`, `redirect_uri`, `scope=api`, `state`, `code_challenge`, `code_challenge_method=S256`, `device_name` |
| Token endpoint | `authorization_code` with `code_verifier`, then `refresh_token` |
| Revocation endpoint | `token` (the refresh token) and `client_id`, when disconnecting |

M-1 is not designed yet. The extension needs from it: a public client, the exact Chrome and Firefox return addresses, the `api` scope, and a member of the status giving `client_id` and `scope`. Its absence means "too old".

## Data, under `/api/v1`

| Request | Used for |
| --- | --- |
| `GET vaults` | The list, and `is_default` |
| `GET templates`, `GET templates/{template}/versions/{number}` | The fields of a new contact. Keep `applies_to` contact, active, with a published version |
| `GET vaults/{vault}/contacts?query=` | Find a contact by name |
| `GET vaults/{vault}/contacts/{contact}` | Current name, and `links.web` |
| `GET vaults/{vault}/contacts/{contact}/pages` | Current values. `input` has the shape a section takes back |
| `POST vaults/{vault}/contacts` | `first_name`, `last_name`, `structure_version_id` |
| `PUT vaults/{vault}/contacts/{contact}/name` | Only the accepted name parts |
| `PUT vaults/{vault}/contacts/{contact}/sections/{section}` | `fields`, `labels`, `label_wordings`, `year_is_unknown`, keyed by field. A repeated field takes its rows: `id`, `values`, `labels`, `label_wordings`, `unknown_year`, `calendars` |

## Keys of the supplied templates

`birthday`, `emails` › `email`, `phones` › `phone`, `addresses` › `address`, `job_role`, `organisation`, `online_profiles` › `online_profile_label` and `online_profile_link`, `notes` › `note`. The key `website` is never written (FR-009).

## Answers

| Answer | Shown as |
| --- | --- |
| 401 | Renew once, then ask to sign in again |
| 403, 404 | The contact or vault is no longer reachable. Choose again |
| 422 | Monica's message, beside the field when it names one |
| 429 | The delay of `Retry-After` |
| 3xx | Refused. The token never follows it |
| 5xx, timeout, no network | For a write, unknown result: see [Save](../data-model.md#save) |
