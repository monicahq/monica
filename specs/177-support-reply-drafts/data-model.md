# Data model: Draft replies to support requests

## `support_reply_drafts` (new)

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint | primary key |
| `uuid` | uuid | unique, the `id` the API answers with |
| `support_request_id` | foreign key | `foreignIdFor(SupportRequest::class)->unique()->constrained()->cascadeOnDelete()` |
| `author_user_id` | foreign key, nullable | who saved it last, `nullOnDelete()` |
| `author_name` | string | written down, as `support_messages.author_name` |
| `body` | text | Markdown, trimmed, 1 to 20 000 characters as a reply |
| `created_at`, `updated_at` | timestamps | `updated_at` is when it was last saved |

Migration `2026_12_06_000000_create_support_reply_drafts_table.php`, `up()` only.

## Model `SupportReplyDraft`

- `HasUuids`, `#[Fillable]`, factory.
- `supportRequest()`, `author()` relationships.

## `SupportRequest`

- `replyDraft()`: has one.

## Rules

| Rule | Where |
| --- | --- |
| Only an administrator saves, sends or discards | each action, `isAdministrator()` else not found |
| At most one draft per request; saving replaces | `SaveSupportReplyDraft`, unique index |
| Saving changes neither status nor `last_activity_at`, notifies nobody | `SaveSupportReplyDraft` |
| Sending with no draft is not found | `SendSupportReplyDraft` |
| A sent draft is deleted in the reply's transaction | `SendSupportReply` (research R3) |
| Discarding with no draft is not found | `DiscardSupportReplyDraft` |

## Administrator log

| Case | Wording |
| --- | --- |
| `SupportReplyDraftSaved` | “Saved a draft reply to the support request :reference of :name” |
| `SupportReplyDraftDiscarded` | “Discarded the draft reply to the support request :reference of :name” |

Icon `mail`, grouped with the other support entries.
