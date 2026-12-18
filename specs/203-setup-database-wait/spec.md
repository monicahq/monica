# Feature Specification: The setup command waits for the database

**Created**: 2026-12-18

**Status**: Draft

**Input**: User description: "Add a "wait for db" loop / test in the monica:setup command"

## User Scenarios & Testing *(mandatory)*

Today the wait lives only in the images' `resources/docker/entrypoint.sh`: it asks the database up to 30 times, 2 seconds apart, then runs `monica:setup --force`. Anybody running the command elsewhere (an image of their own, a Kubernetes job, a systemd unit started with the database) gets no wait, and the command fails at the first query. This feature moves the wait into the command, so every way of starting Monica gets it, and the entrypoint drops its own loop.

### User Story 1 - The command starts before its database is ready (Priority: P1)

Somebody hosting Monica starts the application and its database together. `monica:setup` runs while the database is still starting. The command waits for the database to answer, then brings it up to date.

**Why this priority**: it is the whole request.

**Independent Test**: run the command with the database stopped, start the database a few seconds later, and see the command finish successfully.

**Acceptance Scenarios**:

1. **Given** a database that starts answering after 10 seconds, **When** `monica:setup --force` or `monica:setup --deploy --force` runs, **Then** it says it is waiting, retries, and runs every step once the database answers.
2. **Given** a database that already answers, **When** the command runs, **Then** it does not wait and prints nothing more than today.
3. **Given** a database that never answers, **When** 60 seconds have passed, **Then** the command says the database did not answer in time, prints the last error, and ends with a failure status without running any step.
4. **Given** the images' entrypoint, **When** a container starts, **Then** it relies on the command's wait and holds no loop of its own.

---

### Edge Cases

- `--build` alone runs where no database may exist, such as while an image is built: it never waits.
- A plain run (no phase option) waits before its first step, since the build phase already asks the database for the cache table when the cache is kept there.
- The database answers but refuses the credentials: the command keeps retrying until the time runs out, then prints that error, as the entrypoint does today. Telling a configuration error from a database still starting is not attempted.
- The command runs interactively without `--force` in production: the confirmation comes first, the wait after.
- SQLite with no database file yet: the command creates the empty file and goes on, as 5.x did, instead of waiting for a file nobody will create.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: When the deploy phase will run, the command MUST check that the database answers before its first step, and retry until it does or 60 seconds have passed.
- **FR-002**: The command MUST print one line when it starts waiting, and nothing extra when the database answers at the first attempt.
- **FR-003**: When the time runs out, the command MUST print the last error and exit with a failure status without running any step.
- **FR-004**: `--build` alone MUST never wait for the database.
- **FR-005**: When the connection is SQLite and its file is missing, the command MUST create the empty file and say where, so it can be kept in a persistent volume.
- **FR-006**: `resources/docker/entrypoint.sh` MUST drop its own wait loop and its SQLite file creation, and rely on the command's.
- **FR-007**: The self-hosting install page MUST say that the command waits up to 60 seconds for the database.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: An application and a database started together reach a working instance on the first start, with or without the images.
- **SC-002**: With the database already answering, the command takes no longer than today (within one second).
- **SC-003**: With a database that never answers, the command ends within five seconds after the 60 seconds.
- **SC-004**: A failure message carries the database's own error, so the reader can fix it without reading logs elsewhere.

## Assumptions

- The model is the 5.x `waitfordb` command ([source](https://github.com/monicahq/monica/blob/5.x/app/Console/Commands/WaitForDb.php)), folded into `monica:setup` instead of standing as a command of its own.
- 60 seconds matches the entrypoint's current 30 attempts 2 seconds apart; the time and the interval are not configurable.
- Only the default database connection is checked; the search engine keeps its current behaviour (an engine that does not answer never stops a deploy).
- Compose setups that wait on a database healthcheck keep doing so; the command's wait then costs nothing.
