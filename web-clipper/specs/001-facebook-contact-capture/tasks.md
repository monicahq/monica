---
description: "Implementation tasks for Monica Web Clipper V1"
---

# Tasks: Monica Web Clipper V1, Facebook Contact Capture

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/) and [quickstart.md](quickstart.md).

**Tests**: FR-018 and FR-020 ask for them. Write the tests of a story before its code. Every path is relative to the folder of the extension. `[P]` marks a task that touches no file of another open task.

## Phase 1: Setup

- [ ] T001 Create `package.json` with `packageManager` and the scripts named in `README.md`, `bun.lock`, and a strict `tsconfig.json`, with the development dependencies of plan.md and no runtime dependency
- [ ] T002 [P] Configure Biome in `biome.json`, leaving out `dist/` and `specs/`
- [ ] T003 Write `src/manifest.ts` (Chrome service worker, Firefox background script, permissions of FR-016, minimum versions of R1, Firefox identifier and data disclosure) and `scripts/build.ts`, which writes `dist/chrome` and `dist/firefox`
- [ ] T004 [P] Write `tests/fake-browser.ts`, an in-memory `browser` (storage, permissions, identity, windows, context menus), and `tests/fake-monica.ts`, which answers from `tests/fixtures/monica/` and records every request
- [ ] T005 [P] Copy real answers of Monica's feature tests into `tests/fixtures/monica/`: status, authorization server, vaults, templates, version, contact, pages of a contact holding several emails, a label, a reminder and a sensitive field
- [ ] T006 Push a pull request and check that every job of the CI runs and passes for both browsers

## Phase 2: Foundational

**These block every story.**

- [ ] T007 Create the Chrome Web Store item without publishing it, add its public key to the development manifest in `src/manifest.ts`, and find out whether the store package must omit it (R11)
- [ ] T008 Read `identity.getRedirectURL()` in both browsers and write the two return addresses in `contracts/monica-api.md` (R12)
- [ ] T009 Specify and ship M-1 in `monicahq/monica`, with the addresses of T008. Update `contracts/monica-api.md` with the status member it chose. Only the real sign-in waits for it: the other tasks use `tests/fake-monica.ts`
- [ ] T010 [P] Define `Adapter` in `src/adapters/adapter.ts` and the lookup by address in `src/adapters/registry.ts`, per `contracts/adapter.md`
- [ ] T011 [P] Write `src/_locales/en/messages.json` and a test in `tests/messages.test.ts` that fails on a key missing from the catalogue, an unused key, or text written directly in a page
- [ ] T012 [P] Write `tests/architecture.test.ts`, which fails on an import or a call that the table of plan.md forbids
- [ ] T013 Write the request function of `src/api/client.ts`: token header, no redirect followed, timeout, and the typed errors of `contracts/monica-api.md`, with `tests/api/client.test.ts`

**Checkpoint**: both packages build, load and do nothing.

## Phase 3: User Story 1, Connect to an instance (P1)

**Goal**: connect, choose a vault, change either, disconnect. **Independent test**: quickstart checks 1, 8 and 9.

- [ ] T014 [P] [US1] Test the sign-in in `tests/api/oauth.test.ts`: PKCE, a wrong `state`, an address on another origin, consent refused, an instance without M-1, two renewals at once, renewal refused, revocation without network
- [ ] T015 [P] [US1] Test the connection in `tests/core/connection.test.ts`: every rule of data-model.md `Connection.instance`, permission refused, change of instance, and a canary token absent from every message and log
- [ ] T016 [US1] Implement discovery, sign-in, renewal under a lock and revocation in `src/api/oauth.ts` (R8 to R10)
- [ ] T017 [US1] Implement the connection and its states in `src/core/connection.ts`, per data-model.md `Connection.instance`, `Connection.accessToken`, `Connection.accessTokenExpiresAt`, `Connection.refreshToken` and `Connection.vaultId`
- [ ] T018 [US1] Add the vault list to `src/api/client.ts`
- [ ] T019 [US1] Build `src/pages/settings.html`, `settings.ts` and `settings.css`: address, connect, vault, disconnect, and one message for each failure of US1 scenario 2

**Checkpoint**: the extension connects to a fake Monica, and to a real one once T009 is done.

## Phase 4: User Story 2, Save a selection as a new contact (P1), MVP

**Goal**: from a selection to a contact. **Independent test**: quickstart checks 2, 3, 7 and 11.

- [ ] T020 [P] [US2] Test every row of `contracts/adapter.md`, and hosts that only look like Facebook, in `tests/adapters/facebook.test.ts`
- [ ] T021 [P] [US2] Test the patterns of R13 in `tests/adapters/patterns.test.ts`, each with and without line breaks: several emails, a national phone number, 04/05, 29 February, a date without a label
- [ ] T022 [P] [US2] Test the mapping in `tests/core/field-mapping.test.ts`: supplied templates, a renamed field, two fields of the same type, a sensitive field, a required field left empty, no online profiles
- [ ] T023 [P] [US2] Implement `src/adapters/patterns.ts` and `src/adapters/facebook.ts`, and register the adapter
- [ ] T024 [US2] Implement the draft in `src/core/draft.ts`, per data-model.md `Draft.profileUrl`, `Draft.originalText`, `Draft.fields[].origin` and `Draft.birthday`
- [ ] T025 [US2] Implement `src/core/field-mapping.ts` (R14), giving for each draft field its place in the template or the note, with the reason
- [ ] T026 [US2] Add templates, version, contact creation, pages and section update to `src/api/client.ts`
- [ ] T027 [US2] Implement the steps of a save for a new contact in `src/core/save.ts`, per data-model.md `Save`
- [ ] T028 [US2] Implement the context menu and the window in `src/background.ts`: refuse a form field, an unsupported site and a page that is not HTTP or HTTPS
- [ ] T029 [US2] Build `src/pages/review.html`, `review.ts` and `review.css`: original text, editable proposals, confirmation of the link, vault, template (remembered per data-model.md `Connection.templateIds`), what goes to the note, success and its link

**Checkpoint**: first version worth showing.

## Phase 5: User Story 3, Enrich an existing contact (P1)

**Goal**: compare, choose, add without loss. **Independent test**: quickstart checks 4 and 5.

- [ ] T030 [P] [US3] Test each row of data-model.md `Comparison` in `tests/core/comparison.test.ts`
- [ ] T031 [P] [US3] Test the writes in `tests/core/save-existing.test.ts`: every row sent back with its identifier, labels, unknown year and calendar, a repeated field holding a sensitive or file field never written, the reminder kept, a value changed since it was shown
- [ ] T032 [US3] Add the contact search, the contact and the name update to `src/api/client.ts`
- [ ] T033 [US3] Implement `src/core/comparison.ts`
- [ ] T034 [US3] Extend `src/core/save.ts` to existing contacts: read again, compare, then send the accepted fields only (R15, R16)
- [ ] T035 [US3] Add the search and the comparison to `src/pages/review.ts`, with the current value kept by default

**Checkpoint**: the three P1 stories work on their own.

## Phase 6: User Story 4, Type or paste without a selection (P2)

**Goal**: start from the toolbar, add to a draft. **Independent test**: paste two passages, save one contact.

- [ ] T036 [P] [US4] Test in `tests/core/draft-additions.test.ts` that a second passage keeps `edited` and `removed` fields, and that another profile asks before replacing the draft
- [ ] T037 [US4] Implement additions in `src/core/draft.ts`, per data-model.md `Draft.fields[].origin` and `Draft.originalText`
- [ ] T038 [US4] Handle the toolbar click in `src/background.ts`, reading the address through `activeTab`
- [ ] T039 [US4] Add the text area, "Add to draft", and the choice between two drafts to `src/pages/review.ts`

## Phase 7: User Story 5, Recover from a failed save (P2)

**Goal**: retry without a duplicate. **Independent test**: quickstart check 6, at every step.

- [ ] T040 [P] [US5] Test in `tests/core/save-recovery.test.ts` a cut before and after the answer of each request, a closed window, 401, 422 and 429, counting one contact and one note each time (SC-002)
- [ ] T041 [US5] Implement the recovery of data-model.md `Draft.progress` and `Save` in `src/core/save.ts`, without any automatic second write
- [ ] T042 [US5] Show in `src/pages/review.ts` what was saved, what was not, and the contacts found when the creation is `unknown`

## Phase 8: Polish and release

- [ ] T043 [P] Prove SC-004 in `tests/destinations.test.ts`: a whole capture records requests to the instance only
- [ ] T044 [P] Prove SC-005 in `tests/adapters/second-adapter.test.ts` with a trial adapter that lives in the tests only
- [ ] T045 Run every check of `quickstart.md` in both browsers, keyboard, screen reader and zoom included, and fix what fails
- [ ] T046 [P] Write `PRIVACY.md` and the store disclosures in `docs/store-listing.md`, matching the built manifests
- [ ] T047 [P] Add the installation, connection and disconnection to `README.md`, and ask for M-5 in `monicahq/monica`
- [ ] T048 Write `.github/workflows/release.yml`, after the move to the own repository: on a tag, build both packages with checksums and submit them for signature, with an approval by a maintainer before publication (FR-021)
- [ ] T049 Obtain the legal review of FR-021 before the first public release

## Dependencies

- Setup, then Foundational. T008 follows T007, and T009 follows T008. T009 blocks the release and the real checks, not the development.
- US1 comes first. US2 needs the connection. US3 needs the window and the save of US2. US4 needs the draft of US2. US5 needs US2, and covers US3 when it is there.
- T045 needs every story and T009. T048 needs the move of `EXTRACTION.md`. T049 blocks publication only.

## Parallel examples

- Setup: T002, T004 and T005 after T001.
- US1: T014 and T015. US2: T020, T021 and T022, then T023 beside T024. US3: T030 and T031.
- After US2, one person can take US3 and another US4. Both edit `src/pages/review.ts`, so merge T035 before T039.

## Implementation strategy

1. **MVP**: Setup, Foundational, US1 and US2. It creates contacts and can be tried with a real Monica as soon as M-1 exists.
2. **Publishable**: add US3 and US5. Without them, a person already in Monica is duplicated and a failure is hard to repair.
3. **Complete**: add US4, then phase 8.
