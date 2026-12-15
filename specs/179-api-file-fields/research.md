# Research: File and image fields across the API

## R1. Validation: drop `FieldValueRules::withoutFiles`

- **Decision**: the three API controllers that call `withoutFiles` (`ContactSectionController`,
  `LifeEventController`, `GroupLifeEventController`) call `FieldValueRules::for`, as `EntityController`
  already does. `withoutFiles` then has no caller and is deleted.
- **Rationale**: `for` already carries the interface's checks (flag through `UploadsAreUnavailable`,
  `file`, `image`, `max`, `mimetypes`), so FR-006 and FR-007 come for free: a JSON value on a file field
  fails the `file` rule with a 422 on that field, which is also what an MCP tool relays (FR-010).
- **Alternatives**: keep `withoutFiles` for MCP only. Rejected: MCP answers through the controller and
  holds no rule of its own (`.claude/rules/mcp.md`).

## R2. An update carrying a file: `POST` with `_method=PUT`

- **Decision**: no new route. `Illuminate\Foundation\Http\Kernel` enables the method override on every
  request, and Symfony honours `_method` on a `POST` unless an allow list is set, which the application
  never sets. The `PUT` route answers. A test per update endpoint proves it.
- **Alternatives**: a separate `POST` route per update, as the avatar has. Rejected: two routes for one
  operation, and the reference would document each twice.

## R3. Left out, sent empty, sent a file

The interface never removes a section's file: an empty file input arrives as `null`, and
`SetFieldValues::saveTheFile` returns early on anything that is not an upload, so `null` means "keep".
The API needs `null` to mean "remove" (FR-005) and absence to mean "keep" (FR-004).

- **Decision**: `SetFieldValues` gains `removesAFileSentEmpty` (default `false`, the interface's
  behaviour). When `true`, a file field whose key is present with a blank value is cleared through
  `clear()`, which detaches the file through `DestroyFieldValue` (principle VIII, grace period kept); a
  key that is absent keeps the file. The same holds for a file child inside a repetition, where presence
  is read from that repetition's `values`.
- `UpdateLifeEvent` and `UpdateEntity` forward the flag; the API controllers pass `true`; every web
  caller keeps the default. `UpdateLifeEvent::$removedFieldIds` stays the interface's mechanism.
- **Alternatives**: the API computes `removedFieldIds` as the life event form does. Rejected: it cannot
  reach a file inside a repetition, and a second mechanism for sections and entities would follow.

## R4. A required file field on a life event update

The life event update replaces its values as a set, so a required file field left out reaches
`refuseAnEmptyRequiredField` as blank and throws, and the `required` rule refuses it first.

- **Decision**: on update, file fields take `sometimes` before their rules, as `ContactSectionController`
  and `EntityController` already do for every field. With `removesAFileSentEmpty`, a file field left out
  is skipped by `refuseAnEmptyRequiredField`; a required one sent empty is still refused.
- Life event and group life event creation keep `required`.

## R5. Reading `fields` from a multipart body

`LifeEventController::values()` and `GroupLifeEventController::create()` test `$request->input('fields')`,
which reads the body without the files, so a request whose only field is a file would skip every value.

- **Decision**: values are read when `input('fields')` or `file('fields')` is not null. `has('fields')` was
  rejected: it is true for an explicit `"fields": null`, which keeps every value today.

## R6. The read shape

`ContactPagesResource::file()` gives `{id, name, url, mime_type, size, content}` beside `value`, which
already holds the file's name (`FieldValueFormatter`).

- **Decision**: `LifeEventResource` and `EntityResource` add `file` to each entry of `fields`, `null` for
  a field that holds no file or is hidden. `value` is unchanged, so the change is additive.
- `content` points at the new download routes (R7).

## R7. Downloads

- **Decision**: two controllers mirroring `ContactFileContentController`: `LifeEventFileContentController`
  and `EntityFileContentController`, behind `flag:file-upload`. A group's life event is a life event of
  the vault, so the life event route serves it. Same refusals: a file the record does not hold, a
  detached value, a hidden sensitive field, missing bytes, another vault, all answer 404.
- The lookup and the stream are repeated in three files rather than extracted (principle II): about
  twenty lines each, with a different record to scope by.
- No MCP tool: no download has one, since MCP carries no bytes.

## R8. Checks confirmed in the code

- Quota: `CreateFile` throws `NotEnoughStorageLeft` inside the transaction of `SetFieldValues`, every
  controller already turns it into a 422 on `fields`, and no row is written.
- Avatar fields go through `saveTheFile` like any file (`holdsAFile()` covers them); only `Image`
  shrinks, as in the interface.
