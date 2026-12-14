# HTTP contracts

`{testimonial}` is the uuid. The user routes name no id: they act on the signed in user's own testimonial, so another account's is never reachable. Every admin route sits behind `administrator`; the admin API also needs the `administration` key scope (R8). Submit and revise carry `throttle:testimonials` (R11).

## Web, user (`routes/web.php`)

| Verb | URL | Name | Does |
| --- | --- | --- | --- |
| GET | `settings/testimonials` | `settings.testimonials.index` | The form when there is none, else the testimonial, its progress and its actions |
| POST | `settings/testimonials` | `settings.testimonials.create` | SubmitTestimonial |
| GET | `settings/testimonials/edit` | `settings.testimonials.edit` | The form, filled |
| PUT | `settings/testimonials` | `settings.testimonials.update` | ReviseTestimonial |
| DELETE | `settings/testimonials` | `settings.testimonials.destroy` | WithdrawTestimonial |
| GET | `settings/testimonials/photo` | `settings.testimonials.photo.show` | Streams the author's own photo |

Fields of the form: `display_name`, `body`, `website`, `photo`, `remove_photo`, `consent` (must be accepted).

## Web, admin (`routes/administrator.php`)

| Verb | URL | Name | Does |
| --- | --- | --- | --- |
| GET | `admin/testimonials/{view?}` | `admin.testimonials.index` | `view` is pending (default), approved, published, rejected or removals |
| GET | `admin/testimonials/{testimonial}` | `admin.testimonials.show` | Review, details, activity, the block for the website |
| POST | `admin/testimonials/{testimonial}/approval` | `admin.testimonials.approval.create` | ApproveTestimonial, `version` |
| POST | `admin/testimonials/{testimonial}/rejection` | `admin.testimonials.rejection.create` | RejectTestimonial, `version`, `reason` |
| POST | `admin/testimonials/{testimonial}/publication` | `admin.testimonials.publication.create` | PublishTestimonial, `version` |
| DELETE | `admin/testimonials/{testimonial}` | `admin.testimonials.destroy` | ConfirmTestimonialRemoval |
| GET | `admin/testimonials/{testimonial}/photo` | `admin.testimonials.photo.show` | Downloads the photo as `{slug}.webp` |

A refusal comes back as `back()->withErrors()`. The sidebar entry "Testimonials" sits in the To handle group, with the count of pending rows plus removal requests (FR navigation count), and shows while the setting is on or any row exists.

## API, user (`routes/api.php`, prefix `v1`, `auth:sanctum`)

| Verb | URL | Body | Answer |
| --- | --- | --- | --- |
| GET | `testimonial` | | 200, resource; 404 when there is none |
| POST | `testimonial` | multipart: `display_name`, `body`, `website`, `photo`, `consent` | 201, resource |
| POST | `testimonial/revisions` | same, plus `remove_photo` | 200, resource |
| DELETE | `testimonial` | | 204 |
| GET | `testimonial/photo` | | 200, file |

## API, admin (prefix `v1/admin`, `auth:sanctum`, `administrator`)

| Verb | URL | Body / query | Answer |
| --- | --- | --- | --- |
| GET | `testimonials` | `view`, `page`, `per_page` | 200, `data[]` oldest first, `meta.counts` per view |
| GET | `testimonials/{testimonial}` | | 200, with `author`, `events[]`, `for_the_website` |
| POST | `testimonials/{testimonial}/approval` | `version` | 200, resource |
| POST | `testimonials/{testimonial}/rejection` | `version`, `reason` | 200, resource |
| POST | `testimonials/{testimonial}/publication` | `version` | 200, resource |
| DELETE | `testimonials/{testimonial}` | | 204 |
| GET | `testimonials/{testimonial}/photo` | | 200, file |

User resource: `id`, `display_name`, `body`, `website`, `has_photo`, `moderation_status`, `publication_status`, `rejection_reason`, `version`, `submitted_at`, `consented_at`, `consent_destination`, `approved_at`, `published_at`, `withdrawn_at`. The admin resource adds `author` (`name`, `email`, null once the account is gone), `author_deleted_at`, `resubmitted_from`, `events[]` and `for_the_website` (`quote`, `name`, `website`, `avatar`, R9). The user resource never carries `author` or `events`.

Refusals: 404 for a non administrator and for a row in the wrong view, 403 from the policy, 422 for validation, a missing reason, a stale `version` or the feature being off on a submit or revise.
