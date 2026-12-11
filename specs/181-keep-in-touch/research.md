# Research: Keep in touch
## R1. Name: a rhythm

The design says “Choose a rhythm” and “Rhythm: every month”, so the code says rhythm: model `ContactRhythm`,
table `contact_rhythms`. The brief’s “preferences” is already the account’s `NotificationPreference`,
and one word must keep one meaning. Rejected: `contact_keep_in_touch_preferences`.

## R2. One computation, in a helper

`App\Helpers\KeepInTouchSchedule` takes a rhythm, its contact and the user’s today, and answers the next
date, the effective date, the overdue days and the status (`KeepInTouchStatusEnum`). Months and years use
`addMonthsNoOverflow` and `addYearsNoOverflow`, as `ReminderSchedule` does. Last in touch is the date part
of `last_interaction_at`, which is written from a life event’s local day. Every surface asks this class
(FR-006). Rejected: a stored `next_on` column (the brief forbids it without measured need).

## R3. Lists are computed in PHP, then paged

The next date depends on calendar months, which no SQL portable across SQLite, MySQL and PostgreSQL can
add (constitution, database constraints). `App\Helpers\KeepInTouchList` loads the rhythms of a vault (or
an account) joined to eligible contacts in one query, computes, filters by view, sorts, and pages the
collection with a `LengthAwarePaginator`. 1,000 rhythms is one query and a sort of 1,000 rows (SC-006).
Rejected: per driver date SQL.

## R4. Eligibility is a policy ability

The screen decides whether to offer the button and the action refuses the save: the same rule twice,
so `ContactPolicy::keepInTouch()` (`.claude/rules/policies.md`). It denies the user’s own contact, an
archived, a partial and a trashed one, each with the wording the reader sees. `KeepInTouchList` filters the
same flags in its query, since a policy answers one record at a time. A trashed contact keeps its rhythm,
so a restore brings it back; `contact_id` cascades on delete, so `DestroyTrashItem`’s `forceDelete()` erases it.

## R5. Snooze is one date

`snoozed_until` (a date). A past date is ignored by the computation and never shown, so expiry needs no
job (FR-008). Snoozing and cancelling are their own actions because they log differently.

## R6. Digest: its own hourly job, computed when sent

The existing digest folds `notifications` rows written beforehand by reminders and only runs for accounts
in digest delivery mode; it cannot carry a list computed at send time. So:

- `notification_preferences` gains `keep_in_touch_digest` (`KeepInTouchDigestEnum`: off, daily, weekly).
- `SendKeepInTouchDigests` runs hourly, reuses the slot rule of `SendNotificationDigests` (the account’s
  `digest_time`, else `NotificationPreference::DEFAULT_DIGEST_TIME`, in its `timezone`), Monday only for
  weekly, and calls `SendKeepInTouchDigest` per account.
- The action builds the list through `KeepInTouchList`, sends nothing when it is empty, and sends
  `KeepInTouchDigest` to the user’s own email address with `notifyNow()`, since the setting is its own. The notification
  implements `HasEmailType` with `EmailType::KeepInTouchDigest`, so `RecordEmailSent` journals it.
- A second send in one period is prevented by a `KeepInTouchDigest` row in the email journal since the slot.
- The job is necessary: nothing else wakes at the user’s hour. It touches no Last in touch.

## R7. Contact page

The header button opens an `x-modal.form` (as `_promotion.blade.php`); the dialog is `Flow2`. The strip is
a partial with id `contact-keep-in-touch`, `x-merge="replace"`, added to `drawsTargetsAlone()`, placed
above `_timeline-section`. Collapsing is Alpine state saved in `localStorage` (no persist plugin is
installed, and adding one needs approval). The Snooze menu is `x-actions-menu` with form items (as
`_category-actions.blade.php`). The Undo of `Snooze3` is an `x-notice` with a form, as the timeline’s own
undo: the toaster has no action.

## R8. Keep in touch page and dashboard

Three routes, like `reminders.index|sent|history`, with `x-tabs.item` carrying the counters, rows in
`x-list-panel` with `PageSize`, avatars through `x-contact-avatar`. Turn off uses `x-modal.warning`.
The dashboard is a set of tabs, so the brief’s widget is a `keep-in-touch` tab, listed by `tabs()` only
when the vault holds a rhythm, drawn from `VaultDashboardKeepInTouch`. The sidebar entry sits under People,
with no badge: a badge would run the computation on every vault page.

## R9. API and MCP

Contact rhythm endpoints follow `ContactReminderController` (string lookups, inline validation, 201, 200,
204). The list takes `view` as a query parameter, like `per_page`. The digest choice joins the existing
`notification-preferences` endpoint and `UpdateNotificationPreference`. MCP has no tool for preferences
yet, so `get-notification-preferences` and `update-notification-preferences` are added with the seven
rhythm tools. Contracts: [contracts/api.md](contracts/api.md).

## R10. Wording

Relative times reuse the pattern of `ReminderRow::relativeDay()` through `trans_choice` with `:count`
(weeks under two months, months beyond). Overdue uses the warning tone of `x-badge`, never danger.
