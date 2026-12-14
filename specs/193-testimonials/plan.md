# Implementation Plan: Testimonials

**Branch**: `main` (specification only) | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

An instance setting switches testimonials on. A user writes one in Settings, an administrator approves or rejects it in a queue of five views and publishes it by hand, and withdrawal or account deletion sends a published one to a removal queue. It follows support (`specs/114-support-requests`) for the queue, the API and the MCP tools. Decisions are in [research.md](research.md), tables in [data-model.md](data-model.md), surfaces in [contracts/http.md](contracts/http.md) and [contracts/mcp.md](contracts/mcp.md). No quickstart: the spec's scenarios are the validation (R16).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.4, Laravel 13, Blade, Tailwind 4, Alpine.js and Alpine Ajax |
| Packages | `laravel/sanctum`, `laravel/mcp`, `intervention/image` through `ResizeImage`. No new dependency |
| Storage | The two tables of data-model.md; photos on the default filesystem disk |
| Testing | PHPUnit, `RefreshDatabase`, `Notification::fake()`, `Storage::fake()`, `Queue::fake()` |
| Scale | A handful of rows a month; the queue paginates at 50 |

## Constitution Check

| Principle | How the plan meets it |
| --- | --- |
| I. Actions | Ten actions below. Web, API and MCP call them; view models only read |
| II. Simplicity | No flag, no service layer, no versions table (R3). One helper, one policy of two abilities (R7) |
| III. Tested | Every action, policy, view model, controller, notification, resource and tool has a test; see Tests |
| IV. Conventions | One route per line, inline validation, `up()` only, `foreignIdFor()->constrained()`, enums with the `Enum` suffix |
| V. Localized | All copy through `__()` and `trans_choice()`, translated with `monica:localize`; the testimonial's own words never translated; the withdraw, reject and confirm steps warn first |
| VI. Nothing changes under feet | The author's agreement is tied to a `version`; an edit voids approval and an administrator cannot edit words (R6) |
| VII. Stable core | A testimonial is about the product, not user defined data, and adds no second way to attach any |
| VIII. Nothing disappears silently | Deletion happens only on the author's explicit withdrawal or an administrator's confirmation, each behind a warning; the administrator's name is snapshotted on events (R12) |
| IX. Accessible | Statuses in words beside tone, a progress list with `aria-current`, labelled counters, focus returned after each action; reviewed by the `accessibility-reviewer` agent |
| X. API | The user and administrator capabilities in the API and MCP (contracts). The setting itself is not (R14), as no instance setting is |
| XI. Short record | All artifacts within their caps, no quickstart |
| Mono-user, same product | One user per account; hosted and self hosted run the same code, the setting only decides whether it is shown |

Gate: passes. Re-checked after Phase 1: unchanged.

## Actions

| Action | Does |
| --- | --- |
| `SubmitTestimonial` | Validates, stores the photo, creates the pending row, event and consent, emails administrators |
| `ReviseTestimonial` | The edit rules of the data model, including the published case; checks `update` |
| `WithdrawTestimonial` | Deletes an unpublished row; sends a published one to removal and emails administrators. `DestroyAccount` calls it for each published row |
| `ApproveTestimonial`, `RejectTestimonial` | Administrator only; take the `version`; email the author |
| `PublishTestimonial` | Administrator only; checks `publish` |
| `ConfirmTestimonialRemoval` | Administrator only; deletes the row, its events and its photo |
| `ListTestimonialQueue`, `GetTestimonialForReview`, `GetTestimonial` | The reads the API controllers and MCP tools share, with the per view counts |

## Source Code

```text
database/migrations/2026_12_14_00000{0,1}_create_testimonial{s,_events}_table.php
database/factories/Testimonial{,Event}Factory.php
app/Enums/                    TestimonialModerationStatusEnum, TestimonialPublicationStatusEnum, TestimonialEventKindEnum;
                              InstanceSettingEnum::TestimonialsEnabled, InstanceSettingGroupEnum::Testimonials;
                              cases in UserActionEnum, AdministratorActionEnum, EmailType
app/Helpers/TestimonialAvailability.php
app/Models/Testimonial.php, TestimonialEvent.php   relations on User
app/Policies/TestimonialPolicy.php
app/Actions/                  the ten above; DestroyAccount.php changed
app/Notifications/            TestimonialSubmitted, TestimonialRemovalRequested, TestimonialApproved, TestimonialRejected
app/ViewModels/Testimonials/  TestimonialViewModel (author side)
app/ViewModels/Admin/         TestimonialQueueViewModel, TestimonialReviewViewModel; AdminNavigationViewModel count;
                              ConfigurationViewModel counted warning on switch off
app/Http/Controllers/App/Testimonials/  TestimonialController, TestimonialPhotoController
app/Http/Controllers/App/Admin/         TestimonialController, TestimonialApprovalController, TestimonialRejectionController,
                                        TestimonialPublicationController, TestimonialPhotoController
app/Http/Controllers/Api/               TestimonialController, TestimonialRevisionController, TestimonialPhotoController
app/Http/Controllers/Api/Admin/         the same five as the web admin set
app/Http/Resources/           TestimonialResource, Admin/TestimonialResource
app/Mcp/Tools/                the ten tools of contracts/mcp.md
app/Providers/AppServiceProvider.php    RateLimiter `testimonials` (R11)
config/monica.php, .env.example         testimonials_enabled, TESTIMONIALS_ENABLED
resources/views/app/testimonials/       index (form, progress, actions), edit
resources/views/app/admin/testimonials/ index (five views), show (+ partials)
resources/views/components/testimonial/ card, status, progress (R15)
resources/views/components/settings/sidebar.blade.php, layouts/admin.blade.php   the two entries
resources/docs/api/, docs/portal/, changelog/   see Also in the change
```

## Tests

| Test | Proves |
| --- | --- |
| Action tests, one per action | Every refusal and transition of the data model, the `version` guard, the lock on a second live row, files deleted with rows, the journal entry, emails sent to administrators except the author |
| `DestroyAccountTest` extended | Unpublished rows and photos go, published ones stay with a null `user_id`, queued for removal and untouched photo |
| `TestimonialPolicyTest` | `update` and `publish`: permitted, refused with the reason, refused with nobody signed in |
| `TestimonialTest` (model) | `forTheWebsite()` holds exactly four keys whatever the author has (SC-003) |
| Notification tests | Subject, lines, `actionUrl`, rejection reason, `emailType()` |
| View model tests | The five views, order, counts, labels, "Account deleted"; the counted warning on the setting, and none when nothing exists |
| `InstanceSettingEnumTest` extended | `TESTIMONIALS_ENABLED`, boolean, off by default, group, description and warning translatable |
| Controller tests (web, API, admin each) | Validation, the response shape, off versus on, a non administrator answered not found; one refusal from an action per controller |
| `McpCatalogueTest` and the mirror walk | The ten tools name registered routes, and answer another user's record as not existing |

`RouteProtectionTest` needs no change: nothing binds a model.

## Also in the change

- `monica:localize` in every locale, the API reference, the MCP docs, the portal guide, a changelog entry and the `TESTIMONIALS_ENABLED=false` line in `.env.example`.
