# Research: Getting started checklist

## R1. Where a step is recorded

- **Decision**: each action calls `CompleteGettingStartedStep` beside its `log()`, inside `DB::afterCommit()`.
- **Rationale**: every surface already goes through these actions. The call runs at once without a transaction, waits for the outer one otherwise, and is done before the redirect, so the next screen shows it.
- **Rejected**: listening to `LogUserAction` (queued on `low`, and it cannot tell Me, a partial contact or an empty note); model observers (they fire for seeded data).

## R2. Recording once

- **Decision**: one row per person and step with a unique index, written with `insertOrIgnore`. The action first reads the `gettingStartedCompletions` relation loaded on the user.
- **Rationale**: two requests at once cannot both record it, and an import of thousands of contacts reads the relation once per job.
- **Rejected**: a JSON column on `users`, where two concurrent writes lose one.

## R3. What counts, action by action

| Step | Recorded by | Left out |
| --- | --- | --- |
| `first_contact` | `CreateContact`, `PromotePartialContact` | `isMe`, `isPartial` |
| `first_relationship` | `CreateRelationship` | |
| `first_life_event` | `CreateLifeEvent` | |
| `first_keep_in_touch` | `CreateContactRhythm`, which the board calls too | |
| `first_manual_reminder` | `CreateManualReminder` | `CreateReminder`, computed from a date |
| `first_knowledge_note` | `CreateKnowledgeNote`, `UpdateKnowledgeNote` | A note whose body is empty after the change |
| `custom_life_event_type` | `CreateLifeEventType`, `ImportLifeEventType` | Seeding, which uses neither |
| `custom_contact_template` | `PublishStructureVersion`, for a template applying to contacts | An unchanged version of a supplied template |

- **Template change**: a template with `is_system` false always counts. Otherwise the pages (label, position) and placements (page, position, section version, title, display options) are compared with the previous version. Editing a field gives its section a new version, so it shows in that comparison. Supplied templates are published by their own jobs, which never call this action.

## R4. Steps done before the guide was turned on

- **Decision**: showing the guide looks for proof of each open step, with one `exists` query per step on the account's records, by the rules of R3. For relationships, life events, Keep in touch and life event types, an entry of the person in the account log proves it too.
- **Rationale**: it runs only on that switch, and repeating it is harmless.
- **Limit**: the log does not tell a partial contact from a full one, a computed reminder from a manual one, or an empty note from a written one. Those three steps, and the template, need a record that still exists.

## R5. Where a step leads

- **Decision**: the panel links to `getting-started/{step}/{vault?}`. The controller resolves the vault (the given one, else the default, else the list of vaults) and redirects.
- **Steps 2 and 5**: it shows a searchable list of links to the contacts that are not archived, Me included. A link opens the form at once, where `x-record-picker` would need a second click to submit the choice.
- **Step 4**: with no contact that Keep in touch accepts, it leads to the new contact form (R6).
- **Steps 2, 3 and 7**: while the account has no relationship type, life event type or category, it shows a short screen saying they are being prepared, with a link to try again.
- **Rejected**: computing eight destinations on every screen.

## R6. Coming back to the step

- **Decision**: the contact form opened from a step carries a hidden `getting_started_step`, validated against the enum, and `ContactController::create` redirects to that step. Same idea as `return_to` in `ContactReminderController`.
- **Rejected**: a session value, which would redirect somebody days after they gave up.

## R7. Keeping the panel current

- **Decision**: an `x-sync` container with a stable id in `layouts/shell` and `layouts/account`, as the toaster does. It stays in the page, empty, when the guide is hidden.
- **Rationale**: these actions answer with a redirect to a full screen, so Alpine Ajax finds the new panel in it. Without the empty container, closing the panel would leave its target missing.
- **Limit**: a response that is only a fragment leaves the panel as it was until the next screen.

## R8. Position and accessibility

- **Decision**: a non-modal `section` named by its title, at `bottom` and `end`, above sticky footers (`z-5`) and below the toaster (`z-50`) and dialogs (`z-70`). It sits higher when the screen has a footer, and the page gains room at its end so its last control can scroll clear.
- **First display**: until a choice exists, both forms are rendered and a breakpoint shows one, so nothing flashes.
- **Focus**: minimizing moves it to Expand, expanding to Minimize, closing to `#main-content`. A polite live region announces the count.

## R9. API and MCP

- **Decision**: `GET me` carries the state and `PUT me/getting-started` changes it. No new MCP tool.
- **Rationale**: the `GetMe` tool already relays `GET me`, and the other `me` display settings (`vault-list`, `welcome`) have no tool either (132, R6). To be stated in the pull request.
