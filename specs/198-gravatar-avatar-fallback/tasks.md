---

description: "Task list for showing a contact's Gravatar when they have no photo"
---

# Tasks: Show a contact's Gravatar when they have no photo

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by principle III; the layers are listed in plan.md Tests. Each test is written before the code it proves.

## Phase 1: Setup

- [X] T001 Add the `uses_gravatar` boolean, default false, after `shows_vault_list`, with a column comment, with the migrations skill in database/migrations/2026_12_17_000000_add_uses_gravatar_to_users_table.php
- [X] T002 Add `uses_gravatar` to the `@property` block, fillable, the `false` default and the boolean cast in app/Models/User.php

## Phase 2: Foundational

- [X] T003 Test that `usesGravatar` is saved, journalled with the other preferences, and false when left out in tests/Unit/Actions/UpdatePreferencesTest.php
- [X] T004 Add `bool $usesGravatar = false` and save it in `update()` in app/Actions/UpdatePreferences.php

## Phase 3: User Story 1, faces instead of initials (P1) MVP

**Independent Test**: `php artisan test --filter='Gravatar|ContactAvatar|PreferenceController'` passes, and quickstart.md steps 2 to 6 hold.

- [X] T005 [P] [US1] Test the hash, the 7 day and 1 day cache rules, the one-minute pause after connection failures and five-minute retry delay for invalid responses, and `d=404` with `Http::fake()` (research R1, R3) in tests/Unit/Helpers/GravatarTest.php
- [X] T006 [P] [US1] Test that `webUrl()` gives the photo route first, the Gravatar route only when the account's user has the setting on, and null otherwise (research R4) in tests/Unit/Helpers/ContactAvatarTest.php
- [X] T007 [P] [US1] Test the route of plan.md Tests (404 when off, with a photo, with no address, on a Gravatar 404; second address used; sensitive address never hashed; cache sends no request; wrong vault not found) in tests/Feature/Controllers/App/Vaults/ContactGravatarControllerTest.php
- [X] T008 [US1] Create the hash, cache lookup and fetch of research R1 and R3 in app/Helpers/Gravatar.php
- [X] T009 [US1] Create `ContactAvatar` with `webUrl(Contact, Vault, ?int $size)` (research R4) in app/Helpers/ContactAvatar.php
- [X] T010 [US1] Create `show`, reading the addresses of research R5 and answering with `Cache-Control: private, max-age=86400`, in app/Http/Controllers/App/Vaults/ContactGravatarController.php
- [X] T011 [US1] Register `contacts.gravatar.show` beside `contacts.avatar.update` in routes/web.php
- [X] T012 [US1] Draw the initials under the image and remove the image on `error` with Alpine (research R2) in resources/views/components/contact-avatar.blade.php
- [X] T013 [US1] Replace the hand-built avatar URL with `ContactAvatar::webUrl()` in the 24 view models listed by `rg "'avatarUrl' =>|function avatarUrl" app/ViewModels`, keeping each one's size
- [X] T014 [US1] Test that the screen saves `uses_gravatar` and the row renders with its switch in tests/Feature/Controllers/App/Settings/Account/Preferences/PreferenceControllerTest.php
- [X] T015 [US1] Validate `uses_gravatar` as a required boolean and pass it to the action in app/Http/Controllers/App/Settings/Account/Preferences/PreferenceController.php
- [X] T016 [US1] Expose `usesGravatar()` in app/ViewModels/Settings/Account/Preferences/PreferencesViewModel.php and carry it in resources/views/app/settings/account/preferences/_carried-values.blade.php
- [X] T017 [US1] Create the switch row, modelled on `_vault-list`, in resources/views/app/settings/account/preferences/_gravatar.blade.php and include it below `_readable-addresses` in resources/views/app/settings/account/preferences/index.blade.php

## Phase 4: User Story 2, understanding before choosing (P2)

**Independent Test**: quickstart.md step 1, from the help bubble alone.

- [X] T018 [US2] Add the `x-help` linking `account.preferences#gravatar` to the row, with the help-bubbles skill, in resources/views/app/settings/account/preferences/_gravatar.blade.php
- [X] T019 [US2] Write the `## Gravatar` section (what Gravatar is, the setting, the default, what Gravatar receives, the photo wins), update the screenshot label and `last_updated`, with the writer skill in docs/portal/en/10-your-account-and-security/15-preferences.md
- [X] T020 [US2] Translate that section into every portal locale with the writer skill in docs/portal/*/10-your-account-and-security/15-preferences.md

## Phase 5: User Story 3, changing it from the API or an assistant (P3)

**Independent Test**: quickstart.md steps 7, 8 and 10.

- [X] T021 [P] [US3] Test that `uses_gravatar` is changed alone, kept when left out, refused when not a boolean, and returned by `GET me` in tests/Feature/Controllers/Api/MePreferencesControllerTest.php
- [X] T022 [US3] Accept `uses_gravatar` as `sometimes` boolean, kept when left out, in app/Http/Controllers/Api/MePreferencesController.php
- [X] T023 [US3] Add `uses_gravatar` beside `uses_readable_addresses` in app/Http/Resources/UserResource.php
- [X] T024 [P] [US3] Create `GetMe` mirroring `api.v1.me` in app/Mcp/Tools/GetMe.php
- [X] T025 [P] [US3] Create `UpdateMyPreferences` mirroring `api.v1.me.preferences.update`, with every field of the endpoint in its schema, in app/Mcp/Tools/UpdateMyPreferences.php
- [X] T026 [US3] Register both tools beside `GetMeContact` in app/Mcp/Servers/MonicaServer.php, and annotate them per docs/MCP_ANNOTATIONS.md
- [X] T027 [P] [US3] Test the API avatar falling back to the initials when Gravatar cannot be reached or the photo is missing from the disk in tests/Feature/Controllers/Api/ContactAvatarControllerTest.php
- [X] T028 [P] [US3] Test the avatar answers of plan.md Tests, the SVG for every case without a picture and the escaped initials, in tests/Feature/Controllers/Api/ContactAvatarControllerTest.php
- [X] T029 [P] [US3] Test `avatar_url` on show and index, `avatar` unchanged, and no request to Gravatar when listing with the setting on (research R8), in tests/Feature/Controllers/Api/ContactControllerTest.php
- [X] T030 [US3] Reuse `ContactAvatar::gravatar()` for the API avatar in app/Helpers/ContactAvatar.php
- [X] T031 [US3] Name the three sources sent in `X-Avatar-Source` with `AvatarSourceEnum` in app/Enums/AvatarSourceEnum.php
- [X] T032 [US3] Create the SVG of research R7 in resources/views/avatars/initials.blade.php
- [X] T033 [US3] Answer the photo, else the Gravatar, else the SVG, with `X-Avatar-Source` and the headers of research R7, in `show` of app/Http/Controllers/Api/ContactAvatarController.php
- [X] T034 [US3] Add `avatar_url` in app/Http/Resources/ContactResource.php (research R6, R8)
- [X] T035 [US3] Document the user field with the api-docs-writer skill in resources/docs/api/03-profile.php, the contact fields and the avatar's answers on the contacts pages of resources/docs/api, and add an entry in resources/docs/api-changelog/2026-12-17.php

## Phase 6: Polish

- [X] T036 Run `php artisan monica:localize` and translate every new string with the translations skill in lang/*.json
- [X] T037 Write the What's new entry with the changelog skill in changelog/
- [X] T038 Record the feature in docs/FEATURES.md with the feature-documentator skill
- [X] T039 Run quickstart.md by hand, screenshot the Preferences row on and off with the take-screenshot skill, and run the definition-of-done skill with the full suite

## Dependencies

- T001 → T002 → T003 → T004. Every story needs Phase 2.
- Phase 3: T005, T006, T007 first; T008 → T009 → T010 → T011; T012 and T013 after T009; T014 → T015 → T016 → T017.
- Phase 4 needs T017. T019 → T020.
- Phase 5 needs Phase 2: T021 → T022 → T023; T024 and T025 after T023 → T026. T027 to T034 need T008 and T009: T027, T028, T029 first; T030 → T031 → T032 → T033 → T034. T035 last.
- Phase 6 follows all three stories.
- Parallel: T005 to T007 together; T021 to T026 alongside Phase 3; T024 and T025 together; T027 to T029 together.
- MVP: Phases 1 to 3, the switch and the pictures; the help, docs and API follow before merge.
