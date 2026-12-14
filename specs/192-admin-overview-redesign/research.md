# Research: Admin overview redesign

## Where the data comes from

**Decision**: every figure comes from tables the instance already holds. No migration.

**Rationale**: accounts are erased for good when deleted, so a deletion count has no source. The
spec drops **Accounts deleted** and **Net growth** rather than add a record. **New accounts** counts
the accounts that still exist, by `created_at`.

**Alternatives**: a deletion table, rejected by the person asking. A Sentry query, rejected because
the screen must work without Sentry.

## Counting by day without driver specific SQL

**Decision**: read `created_at` of the accounts in the window, convert to the administrator's time
zone and group in PHP.

**Rationale**: the suite runs on SQLite, MySQL and PostgreSQL, and truncating a date to a day or a
month in a given time zone is written differently on each. The window holds at most 12 months of
accounts, and one datetime column per row is cheap for the 100,000 accounts of SC-003.

**Alternatives**: `GROUP BY` with a guarded expression per driver, rejected as three branches to
maintain. One count query per bucket, rejected as up to 90 queries.

## Choosing a period

**Decision**: a `period` query value of `7`, `30`, `90` or `12m`, read with `$request->string()`
and refused to `30`, the way `ChangelogCommentController` does with its own `period`.

**Rationale**: the project already keeps such a choice in the address so a reload, **Count again**
and a shared link keep it. Chips as links with `data-turbo="true"` match **Count again**, and the
whole screen is counted at one moment, which **Counted at** states.

**Alternatives**: an Alpine Ajax swap of the panel alone, rejected because the panel would then be
counted at a different moment from the rest.

## The chart

**Decision**: server rendered HTML bars in a partial, one button per bar, plus a small Alpine
component for the readout and the arrow keys.

**Rationale**: the data is already on the page, so no library and no third party. A button per bar
makes every bar reachable by keyboard, touch and screen reader. A single tab stop with arrow keys
keeps 90 bars from being 90 tab stops. The meaning is carried by the label of each bar, never by
colour, and the best bar is black beside a readout that names it.

**Alternatives**: an SVG chart, rejected because Tailwind percentages on buttons give the same
picture with simpler focus handling. A hidden table for screen readers, rejected as a second copy
of the data next to labelled buttons.

## Rounding the shares

**Decision**: activity share rounds to the nearest whole percent and never reads 0 above zero people.
Delivered share keeps one decimal and rounds down below 100, so 99.96 reads 99.9.

**Rationale**: a rounded 100% would hide a bounce, which is the one thing this panel exists to show.

## Reuse

`x-panel`, `x-page-header`, `x-chip`, `x-meter`, `x-caption`, `x-button.secondary`, `x-link`,
`x-timestamp` and `x-notice` already cover the markup. No component is added, since the chart
stands in one file and the three file bar of `.claude/rules/components.md` is not met.
