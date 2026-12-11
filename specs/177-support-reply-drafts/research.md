# Research: Draft replies to support requests

## R1. A table of its own, not a fourth message kind

**Decision**: `support_reply_drafts`, one row per request at most, unique on `support_request_id`.

**Rationale**: every user surface (screen, API, MCP, email, counts, the queue's last message line) reads
`support_messages`. A `Draft` kind there would have to be excluded in each of those queries, and the one
forgotten is the leak FR-005 forbids. A separate table leaves them all untouched.

**Rejected**: `SupportMessageKindEnum::Draft`; a `sent_at` column on `support_messages`. Both put the draft
where every reader already looks.

## R2. Saving replaces, one action

**Decision**: `SaveSupportReplyDraft` creates the row or replaces its body, `author_user_id`,
`author_name` and `updated_at`. `updated_at` is the "saved at" the screen shows.

**Rejected**: an append only history of draft versions. Nobody asked for it, and last save wins (spec).

## R3. Sending clears the draft it sends, and only that one

**Decision**: `SendSupportReply` gains `?SupportReplyDraft $draft = null` and deletes it inside its
existing transaction. `SendSupportReplyDraft` loads the request's draft (not found when there is none)
and calls `SendSupportReply` with its body and that draft. The web reply controller passes the
request's draft when one exists, because the composer is the draft.

**Rationale**: the notification is queued with `after_commit` off, so `SendSupportReply` must stay the
outermost transaction; wrapping it again could email a reply that is then rolled back. The API's direct
reply passes no draft, so a reply sent by one administrator never silently erases a draft another
administrator is writing (principle VIII).

**Accepted risk**: two send calls arriving in the same instant could both read the draft. The second
sequential call is refused as not found, which is the case the spec names.

**Rejected**: deleting every draft whenever any reply is sent.

## R4. One form, two submit buttons

**Decision**: the reply form keeps `POST admin.support.replies.create` for **Send reply**. **Save draft**
is a second submit button with `formaction` set to the draft route and `name="_method" value="PUT"`;
the submitter's pair is sent with the form, so the same textarea feeds both.

**Discard** sits outside the reply form (forms cannot nest) as `x-delete-action`, which carries the
confirmation and the warning that the text is lost.

**Rejected**: a separate draft textarea; Alpine copying text between two forms.

## R5. No policy

The rule is "an administrator may", written once in each action as `AddSupportNote` does, and the
screen exists only behind the `administrator` middleware. Nothing is stated twice
(`.claude/rules/policies.md`).

## R6. What is logged

`AdministratorActionEnum` gains `SupportReplyDraftSaved` and `SupportReplyDraftDiscarded`. Sending logs
`SupportReplySent` as today, through `SendSupportReply`.

## R7. The queue marks a draft

`SupportQueue::query()` adds `withExists('replyDraft')`; the row shows an `x-badge` reading "Draft";
`SupportRequestResource` gains `has_draft` so `list-support-queue` says the same.
