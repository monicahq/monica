# Research: A support request as its author reads it, with its GitHub issues

## R1. The view model reads; nothing writes

**Decision**: `SupportRequestViewModel` gains the methods the screen needs and reads `activeIssueLinks`
and `issueLinks` from spec 173. No action, no migration.
**Rationale**: the change only shows what administrators already wrote.
**Rejected**: a policy for "may see links" (one rule in one place, `.claude/rules/policies.md`).

## R2. The badge and the progress line are derived, not stored

**Decision**: "tracked" means at least one active link. The four steps:

| Request | Steps | Current |
| --- | --- | --- |
| Not tracked, to handle | Received, With our team, Answered, Solved | With our team |
| Not tracked, waiting on user | same | Solved (Answered done) |
| Tracked, not solved | Received, Answered, In progress on GitHub, Shipped | In progress on GitHub |
| Either, solved | the layout's four | none, all done |

A tracked request not yet answered still shows Answered as done: an administrator links issues only
after reading the request, and the step names the team's attention, not a reply.
The badge reads "In progress" with the `activity` icon and `accent` tone (the artboard's solid pill) while tracked and not solved;
otherwise today's `userLabel()`, `userTone()` and `icon()`.
**Rejected**: a new status case (the request's status is the administrators' workflow, spec 173).

## R3. The progress line is a variant of `x-steps`

**Decision**: `x-steps` gains `variant="track"`, a `details` line per step and a `label`; `progress()`
returns `{steps, details, current}`, with `current` one past the last step when all are done.
**Rationale**: the list carries an accessibility contract (`aria-current`, the “(done)” marker), which
`.claude/rules/components.md` extracts at the second file.
**Rejected**: a partial of this screen (a second copy of the contract, found in review).

## R4. One thread line per sitting

**Decision**: the thread merges visible messages and active and inactive links by time. Links created
with no visible message between them collapse into one line, counted with
`trans_choice('Linked to :count GitHub issue|Linked to :count GitHub issues', $n)`, at the time of the
first. Unlinking writes nothing in the thread.
**Rationale**: "per sitting" needs a rule a test can state; the next message is the natural break.
**Rejected**: a time window (arbitrary), one line per link (noisy, unlike the artboard).

## R5. The message bubble

**Decision**: `_message.blade.php` follows the artboard: the author's messages on the right with "You",
the team's on the left with today's "Support team" badge, attachments unchanged.
**Rationale**: only this screen includes the partial.

## R6. Copy

| Place | Tracked | Not tracked |
| --- | --- | --- |
| Panel line | "Tracked on GitHub", "Waits on :count issue(s). Follow them there; we will also write here when everything has shipped." (counted) | "Someone from the team will read this and answer here", "We will also email you at :email, so you do not need to keep this page open." |
| Notice | success, "Nothing needed from you." | quiet, "Forgot something?" |

The artboard's "3 issues, 1 shipped." becomes a count only (spec, option C). The solved notice of
today replaces either notice on a solved request.
