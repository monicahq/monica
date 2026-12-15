# Contract: API and MCP

All under `api/v1` with the existing middleware, vault and contact looked up as
`ContactFavouriteController` does (404 otherwise). Each write answers 200 with the `contact` resource.

## Endpoints

| Method | Path | Name (`api.v1.`) | Action |
| --- | --- | --- | --- |
| POST | `vaults/{vault}/contacts/{contact}/deceased` | `contacts.deceased.create` | `MarkContactAsDeceased`; 422 when already deceased |
| PUT | `vaults/{vault}/contacts/{contact}/deceased` | `contacts.deceased.update` | `UpdateContactDeath`; 422 when living |
| DELETE | `vaults/{vault}/contacts/{contact}/deceased` | `contacts.deceased.destroy` | `RemoveContactDeceasedStatus`; 422 when living |
| PUT | `vaults/{vault}/contacts/{contact}/reminders/{reminder}/activation` | `contacts.reminders.activation.update` | `ReactivateReminders` for one reminder stopped by the death; 422 for another reason |

## Bodies

**Date**, create and update: `day` 1 to 31, `month` 1 to 12, `year` four digits, each nullable; refusals
of spec story 1 and R1, under the key `date`.

On update, a part omitted keeps its value. Explicit null clears it.

**Create** adds:

| Field | Type | Default |
| --- | --- | --- |
| `reminders` | object, reminder uuid to `keep` or `suspend` | the dialog’s defaults (spec story 1, scenario 1) |
| `life_event` | null, `{type: uuid}`, `{type_name: string}` or `{existing: uuid}` for a life event involving the contact | null |
| `remembrance` | boolean | false; 422 without day and month |

**Destroy** takes `restore` (list of reminder uuids, default every reminder stopped by the death) and
`suspend_remembrance` (boolean, default true).

## Resource `contact`, new attributes

```json
"is_deceased": true,
"deceased_on": { "day": 4, "month": 3, "year": 2024 },
"age": 65
```

`deceased_on` is null when unknown or living; each part is null when unknown. `age` becomes the age at
death, null when it cannot be computed, and `next_birthday_on` is null for a deceased contact. The
`reminder` resource already exposes `inactive_reason`; it gains `contact_deceased`.
`GET vaults/{vault}/contacts` and `contacts/summaries` accept `deceased=living|deceased`.

## MCP tools

| Tool | Mirrors |
| --- | --- |
| `mark-contact-as-deceased` | `api.v1.contacts.deceased.create` |
| `update-contact-death` | `api.v1.contacts.deceased.update` |
| `remove-contact-deceased-status` | `api.v1.contacts.deceased.destroy` (destructive) |
| `reactivate-contact-reminder` | `api.v1.contacts.reminders.activation.update` |

Each validates only its addressed records and answers through the API (`.claude/rules/mcp.md`).
`get-contact` and `list-contacts` carry the new attributes without change.

## Docs

`resources/docs/api/06-contacts.php` (attributes, four sections), the reminders file (`contact_deceased`),
and an entry in `resources/docs/api-changelog/2026-12-11.php`.
