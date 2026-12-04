# Data model: Support requests redrawn, and linked to GitHub issues

## `support_issue_links` (new)

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint | primary key |
| `uuid` | uuid | unique, route key |
| `support_request_id` | foreign key | `foreignIdFor(SupportRequest::class)->constrained()->cascadeOnDelete()` |
| `owner` | string(100) | as typed, `monicahq` |
| `repository` | string(100) | as typed, `erica` |
| `number` | unsigned int | `1287` |
| `user_id` | foreign key, nullable | who linked it, `nullOnDelete()` |
| `user_name` | string | written down, so the history reads after the user has gone |
| `unlinked_at` | timestamp, nullable | null while active |
| `unlinked_by_user_id` | foreign key, nullable | `nullOnDelete()` |
| `unlinked_by_name` | string, nullable | |
| `created_at`, `updated_at` | timestamps | `created_at` is the linking time |

Index on (`support_request_id`, `unlinked_at`) for the panel and the filter.

## Model `SupportIssueLink`

- `HasUuids`, `#[RouteKey('uuid')]`, `#[Fillable]`, factory with an `unlinked()` state.
- `supportRequest()`, `user()`, `unlinkedBy()` relationships.
- `reference` accessor: `owner/repository#number`. `url` accessor: `https://github.com/owner/repository/issues/number`.


## `SupportRequest`

- `issueLinks()`: has many, every row, oldest first, for the history.
- `activeIssueLinks()`: has many where `unlinked_at` is null, oldest first, for the panel, the API and the filter.

## Rules

| Rule | Where |
| --- | --- |
| Format: `owner/repository#number` or a GitHub `issues` or `pull` address | `GithubIssueReference::parse()` |
| No second active link to the same owner, repository and number, case ignored | `LinkSupportIssue` |
| Only an administrator links or unlinks | `LinkSupportIssue`, `UnlinkSupportIssue` (as `AddSupportNote`) |
| Unlinking an inactive link, or a link of another request, is not found | `UnlinkSupportIssue` |
| Neither changes the status nor `last_activity_at` | both actions |

## Administrator log

`AdministratorActionEnum` gains `SupportIssueLinked` (“Linked :issue to the support request :reference
of :name”) and `SupportIssueUnlinked` (“Unlinked :issue from the support request :reference of :name”),
icon `mail` like the other support entries.
