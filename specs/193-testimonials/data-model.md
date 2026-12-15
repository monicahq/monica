# Data model: Testimonials

Two tables, one migration each (`2026_12_14_000000_create_testimonials_table.php`, `..._000001_create_testimonial_events_table.php`), `up()` only.

## `testimonials` (`App\Models\Testimonial`, route key `uuid`, `HasUuids`, no `ResolvesModelInAccount`, R4 and R8)

One row is one submitted version (R3).

| Column | Type | Notes |
| --- | --- | --- |
| uuid | | |
| user_id | foreignIdFor(User), nullable, nullOnDelete | null once the author's account is deleted |
| display_name | string(100) | the only name ever shown |
| body | text | plain text, 1 to 1,000 characters, always escaped on output |
| website | string(2048), nullable | `http` or `https` only |
| photo_disk, photo_path | string, nullable | `testimonials/{uuid}/{random}.webp`, built by the model, never from a request |
| moderation_status | string | `TestimonialModerationStatusEnum`: pending, approved, rejected |
| publication_status | string | `TestimonialPublicationStatusEnum`: unpublished, published, removal_requested |
| resubmitted_from | string, nullable | `TestimonialModerationStatusEnum` the row was in when its author edited it: rejected or approved. Drives the Resubmitted and Edited after approval labels |
| rejection_reason | text, nullable | shown to the author |
| version | unsigned integer, default 1 | raised by every edit (R6) |
| consent_destination | string | `Testimonial::DESTINATION`, `monicahq.com` |
| submitted_at, consented_at | timestamp | the agreement covers the version of `submitted_at` |
| consent_revoked_at | timestamp, nullable | set by withdrawal and by account deletion |
| approved_at, rejected_at, published_at, withdrawn_at, author_deleted_at | timestamp, nullable | the last of each; kept when a later step supersedes it, so "not approved on 8 December" can be written |

Index `(moderation_status, publication_status, submitted_at)` for the five views, and `user_id`.

## `testimonial_events` (`App\Models\TestimonialEvent`)

| Column | Type | Notes |
| --- | --- | --- |
| testimonial_id | foreignIdFor(Testimonial) | cascade, so confirming a removal erases the history with the row |
| kind | string | `TestimonialEventKindEnum`: submitted, resubmitted, approved, rejected, published, withdrawn |
| actor_name | string, nullable | snapshot of the administrator's name, null for the author (principle VIII) |
| created_at | timestamp | |

## Views and transitions

| View | Rows |
| --- | --- |
| Pending review | pending, unpublished; label New, Resubmitted or Edited after approval from `resubmitted_from` |
| Approved | approved, unpublished |
| Published | published |
| Rejected | rejected, unpublished |
| Removal requests | removal_requested; "Account deleted" when `user_id` is null |

| Event | Moderation | Publication | Also |
| --- | --- | --- | --- |
| Submit | pending | unpublished | consent recorded, admins emailed |
| Edit, not published | pending, `resubmitted_from` set | unpublished | `version` + 1, consent recorded again |
| Edit, published | old row unchanged; new row pending | old row removal_requested | R3 |
| Approve, reject | approved, rejected | unchanged | author emailed |
| Mark as published | unchanged | published | refused while the author has a removal_requested row |
| Withdraw, not published | row deleted with its photo | | |
| Withdraw, published | unchanged | removal_requested | consent revoked, admins emailed |
| Confirm removal | row deleted with its photo and events | | |
| Account deleted | unpublished rows deleted; published ones withdrawn | | `author_deleted_at` set |

A row in `removal_requested` is never approved, rejected or published again.
