---

description: "Task list for serving Monica from a long lived application server"
---

# Tasks: Serve Monica from a long lived application server

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by FR-012 and principle III. Each isolation test sends two requests in turn through
one application instance, and is written before the code it proves.

## Phase 1: Setup

- [X] T001 Add `laravel/octane` to `require` with `composer require laravel/octane` in composer.json and composer.lock (research R1)
- [X] T002 Publish config/octane.php with `php artisan vendor:publish --tag=octane-config` (the installer downloads a binary and ignores resources/docker/octane-frankenphp/), and add the generated binary and worker script to .gitignore

## Phase 2: Foundational

- [X] T003 Create the trait that boots one application through Octane's `FakeWorker` and `FakeClient` and returns the responses of several requests in order, in tests/Fixtures/Concerns/RunsRequestsOnOneWorker.php

## Phase 3: User Story 1, nobody sees what belongs to the previous request (P1) MVP

**Independent Test**: `php artisan test --compact tests/Feature/Octane` passes.

- [X] T004 [P] [US1] Test that Dwight's page is in English, with his own time zone and date and number formats, right after Jim's French one in tests/Feature/Octane/LocaleIsolationTest.php
- [X] T005 [P] [US1] Test that neither Jim's flashed "Contact saved" nor his validation errors reach Dwight's next request in tests/Feature/Octane/FlashIsolationTest.php
- [X] T006 [P] [US1] Test that a flag on for Jim's account and off for Dwight's answers each correctly in turn in tests/Feature/Octane/FlagIsolationTest.php
- [X] T007 [P] [US1] Test that a request with nobody signed in after Jim's is treated as a visitor in tests/Feature/Octane/AuthenticationIsolationTest.php
- [X] T008 [P] [US1] Test that an MCP request from Angela after Pam's API call reaches only Angela's records, is logged as from an assistant, and leaves the next request its own page number in tests/Feature/Octane/McpIsolationTest.php
- [X] T009 [P] [US1] Test that an instance setting changed between two requests, the remember duration included, is used by the second in tests/Feature/Octane/InstanceSettingsIsolationTest.php
- [X] T010 [P] [US1] Test that another account's readable address preference changed between two requests is read again in tests/Feature/Octane/ReadableAddressIsolationTest.php
- [X] T011 [P] [US1] Test that two CardDAV requests from Oscar then Kevin each receive only their own address book in tests/Feature/Octane/CardDavIsolationTest.php
- [X] T012 [P] [US1] Test that two knowledge notes of different accounts rendered in turn each match their rendering alone in tests/Feature/Octane/MarkdownIsolationTest.php
- [X] T013 [P] [US1] Test that a request following one that failed halfway starts clean, with no open transaction, in tests/Feature/Octane/FailedRequestIsolationTest.php
- [X] T014 [US1] Move the `auth.guards.web.remember` line from app/Providers/AppServiceProvider.php into `apply()` in app/Helpers/InstanceSettings.php, and cover it in tests/Unit/Helpers/InstanceSettingsTest.php
- [X] T015 [P] [US1] Create the listener calling `InstanceSettings::apply()`, excluded from discovery (research R1), in app/Listeners/ReapplyInstanceSettingsForRequest.php
- [X] T016 [P] [US1] Create the listener calling `Account::forgetAddressPreferences()`, excluded from discovery, in app/Listeners/ForgetAddressPreferences.php
- [X] T017 [US1] Append both listeners to `RequestReceived` in config/octane.php after Octane's own lists, confirm with `php artisan event:list` that each appears once, and that `FlushOnce` stays on `OperationTerminated`

## Phase 4: User Story 2, every surface works the same way (P2)

**Independent Test**: quickstart.md steps 2 to 4 against the built image.

- [X] T018 [P] [US2] Copy Octane's Caddyfile stub and add the trusted proxies and trailing slash rules of research R4 in resources/docker/octane-frankenphp/Caddyfile
- [X] T019 [P] [US2] Extend the preparation gate to commands containing `octane:frankenphp` in resources/docker/entrypoint.sh (research R3)
- [X] T020 [US2] Write the image of research R2 and R5 in resources/docker/octane-frankenphp/Dockerfile; if the PHP 8.5 tag or an extension does not build, stop and ask; record the worker count in research.md R5
- [X] T021 [US2] Add `octane-frankenphp` to the matrix, skip the scheduler check for it, and add a start and `/up` check in .github/workflows/docker.yml (research R8)
- [X] T022 [US2] Run quickstart.md steps 2 to 4 and the waiting request of step 5, correcting resources/docker/octane-frankenphp/Caddyfile as needed; if the waiting request is cut, stop and ask

## Phase 5: User Story 3, somebody running an instance can choose the long lived server (P3)

**Independent Test**: quickstart.md step 6, from the documentation alone.

- [X] T023 [US3] Write the section on the `octane-frankenphp` image, web only beside an apache or fpm `queue` and `cron`, with the writer skill in docs/portal/en/14-run-your-own-instance/3-install.md
- [X] T024 [US3] Translate that section into every portal locale with the writer skill in docs/portal/*/14-run-your-own-instance/3-install.md

## Phase 6: Polish

- [X] T025 Write the What's new entry with the changelog skill in changelog/
- [X] T026 Run quickstart.md steps 5 and 6 and record the SC-002, SC-003 and SC-004 results in specs/197-laravel-octane/quickstart.md
- [X] T027 Run the definition-of-done skill with the full suite unchanged (SC-001), and state in the pull request why specs/197-laravel-octane/spec.md exceeds its cap
- [X] T028 Record the feature in docs/FEATURES.md with the feature-documentator skill

## Dependencies

- T001 → T002 → T003. Phase 3 needs T003; Phase 4 needs T002.
- T004 to T013 are written first. Those of state Octane already resets may pass at once; T009 and T010 fail until T017.
- T014 → T015; T015 and T016 → T017.
- T018, T019 → T020 → T021, T022. Phase 5 needs T020: T023 → T024.
- Phase 6 follows all three stories. Phases 3 and 4 are independent of each other.
- Parallel: T004 to T013 together, then T015 and T016; T018 and T019 together.
- MVP: Phases 1 to 3, which make the application safe to serve this way before any image exists.
