# Research: In-person interactions

## R1. Store the answer on the event, not per participant

Decision: one nullable boolean on `life_events`, copied from the type at creation. Rationale: `user_was_there` already works this way and the spec rules out per-person attendance. Rejected: a pivot column on participants.

## R2. No backfill of history

Decision: existing events stay null. The type table is applied to existing supplied **types** only, which is a default, not a fact about the past. Rationale: constitution VI and the spec's FR-012; an old Meal may have been a video call. Rejected: backfill "where reliable" (cannot be told apart from a video dinner).

Supplied types are identified by `key`, not by name, so a custom type called Visit is never touched.

## R3. Derived columns, to the day

Decision: store `last_seen_from`, `last_seen_to` and `last_seen_life_event_id` on the contact, written by `RecountsLifeEvents` like `last_interaction_at`. Two dates carry a range such as "April 2025" without inventing a day. Time of day and zone are ignored, as for Last in touch.

Rationale: Smart Lists can compare stored bounds, though they need range-aware operators rather than a single column mapping. Rejected: computing on every read and scheduling per-minute checks.

`last_seen_life_event_id` has no foreign key; a missing row reads as no link, as other derived pointers do.

## R4. How fresh

Decision: keep `RecordLastInTouchOfTheDay` at 02:15 and preserve its Last in touch selection. Union its participants with those of qualifying in-person events whose contribution changes between the last successful refresh day (exclusive) and today (inclusive), regardless of type.

Include exact starts, every ongoing trip day through its final day, trips ending during an outage and the first day after a month, year or decade closes. Use calendar boundaries, not placeholder days. Deduplicate contacts and process in batches of 200.

Keep the last fully processed application day in shared cache, advancing only after all batches succeed. On a missing marker, recompute all in-person participants, including contacts with a stored source that needs clearing. Repeating a day is safe; a failed run must not skip work.

Rationale: the same cadence as Last in touch, so the two criteria behave alike in Smart Lists. FR-011 is worded to match.

## R5. Comparing a range

Decision: before compares `last_seen_to`, after compares `last_seen_from`, and a bounded window must contain both. A range crossing a cutoff is known but matches neither side. With both bounds null the date is unknown, whether or not a source exists (FR-018).

## R6. Omitted, cleared and ineligible

Decision: follow the [write matrix](contracts/api.md). A nullable boolean alone loses the distinction between omission and an explicit clear; resolve presence of the key before converting its value.

## R7. Scope that moves elsewhere

- Smart Lists: not on `main`. The story 4 criterion is a follow-up on that branch, which today has no "Last seen" and defines its operators on `last_interaction_at`.
- CLI: `monicahq/cli` is another repository. This repository ships the contract and an API changelog entry; the release is coordinated, not tested here.
- Visibility: Monica is mono-user, so "accessible" means the contact's vault and account, and not deleted. Shares stay closed by default and gain nothing.

## R8. Cheaper options considered

Reusing `last_interaction_at` for in-person only was rejected: it would change Last in touch (spec: unchanged). A separate meeting entity was rejected by the product principles.
