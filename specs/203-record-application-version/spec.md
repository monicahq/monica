# Feature Specification: Record the application version and seed only when it changes

**Feature Branch**: `203-record-application-version`

**Created**: 2026-12-18

**Status**: Draft

**Input**: User description: "Record the version or commit of the application in the database, and use it to decide if the monica:setup command need to run the "seed" command"

## Context

Today the setup command prepares the checkout and brings the database up to date, but never fills the reference data (the marketplace categories, and the example account outside production). Whoever installs Monica runs the seed step by hand, and the container image runs it on every start, whether or not anything changed. Both seed steps already skip what is present, so repeating them is harmless but slow, noisy, and not needed when the same release starts again.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A first install fills its reference data without a second command (Priority: P1)

A person installing Monica runs the setup command on an empty database. After it finishes, the reference data is there and the database holds the version that was installed. They do not need to know that a separate seed step exists.

**Why this priority**: This is the case where missing reference data breaks screens (the marketplace has no categories). It is the core of the feature.

**Independent Test**: Run the setup command against an empty database, then check that the marketplace categories exist and that the recorded version equals the running version.

**Acceptance Scenarios**:

1. **Given** an empty database and no recorded version, **When** the setup command runs its database steps, **Then** the seed step runs after the migrations, and the running version is recorded.
2. **Given** an empty database in a non production environment, **When** the setup command runs, **Then** the example account exists afterwards, as it does today after a manual seed.

---

### User Story 2 - Restarting the same release does not seed again (Priority: P1)

An administrator restarts a container, or runs the setup command again after editing the environment file, without changing the code. The setup command sees that the recorded version equals the running version and skips the seed step, saying so in one line.

**Why this priority**: It removes the repeated seed from every container start, which is the reason the version is recorded.

**Independent Test**: Run the setup command twice with the same version; the second run reports that seeding was skipped and writes nothing to the reference tables.

**Acceptance Scenarios**:

1. **Given** a recorded version equal to the running version, **When** the setup command runs its database steps, **Then** the seed step does not run and the output says that the reference data is already up to date for this version.
2. **Given** a recorded version equal to the running version, **When** the setup command runs with only the build steps, **Then** neither the seed step nor the version record is touched.

---

### User Story 3 - An update fills the reference data that the new release brings (Priority: P2)

An administrator updates to a newer release and runs the setup command. The recorded version differs from the running one, so the seed step runs after the migrations (adding, for example, a marketplace category introduced by the release), and the new version replaces the old record.

**Why this priority**: Without it, reference data added by a release would never reach an existing instance once seeding is skipped.

**Independent Test**: Record an older version, run the setup command, and check that the seed step ran and the record now holds the running version.

**Acceptance Scenarios**:

1. **Given** a recorded version different from the running version, **When** the setup command runs its database steps, **Then** the seed step runs after the migrations and the running version is recorded.
2. **Given** a recorded version different from the running version, **When** the seed step fails, **Then** the command fails and the old version stays recorded, so the next run tries again.

---

### Edge Cases

- The running version cannot be determined (no version file, no repository, no environment value): the seed step runs on every setup and no version is recorded, because recording an unknown value would freeze seeding forever.
- The command runs with only the build steps: the database is not read or written for this feature, since those steps may run before the database exists.
- The database is reachable but the version record does not exist yet (an instance installed before this feature): treated as no recorded version, so the seed step runs once and the version is recorded.
- A person runs the seed step by hand: it still works as before and does not change the recorded version.
- Two setups run at the same time (two containers starting): both may seed, which is harmless since the seed step skips what is present; the recorded version ends the same either way.
- An instance switches from an identifier of one kind to the other (an image without the repository replaced by a checkout, or the reverse): the two differ, so the seed step runs once and the new identifier is recorded.
- A downgrade to an older release: the versions differ, so the seed step runs and the older version is recorded.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST keep, in the database, the identifier of the application version for which the reference data was last seeded, one value for the whole instance.
- **FR-002**: The setup command MUST, in its database steps and after the migrations, compare the running version identifier with the recorded one.
- **FR-003**: The setup command MUST run the seed step when no version is recorded, or when the recorded version differs from the running version.
- **FR-004**: The setup command MUST skip the seed step when the recorded version equals the running version, and say so in its output.
- **FR-005**: The setup command MUST record the running version only after the seed step has succeeded.
- **FR-006**: When the running version cannot be determined, the setup command MUST run the seed step and MUST NOT record a version.
- **FR-007**: The build-only mode of the setup command MUST NOT read or write the recorded version and MUST NOT seed.
- **FR-008**: The running version identifier MUST be the commit the application was built from when it is known, and otherwise the release (the number the status endpoint already reports). A build of the main branch between two releases therefore seeds whatever reference data its commit brings; an image built without the repository falls back to its release.
- **FR-009**: The container start script MUST stop running the seed step on its own, since the setup command now decides.
- **FR-010**: The installation and developer documentation MUST stop telling people to run the seed step by hand after setup, and say that setup fills the reference data when the version changes.
- **FR-011**: The recorded version MUST NOT be editable from the administrator screens; only the setup command writes it.

### Key Entities

- **Recorded application version**: a single value per instance, the identifier of the commit (or, when no commit is known, the release) for which the reference data was last seeded, with the moment it was recorded. Written only by the setup command.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A fresh install reaches a working marketplace (every category present) with the setup command alone, in 100% of runs.
- **SC-002**: A container restart on an unchanged release runs the seed step zero times.
- **SC-003**: After an update to a release that adds reference data, that data is present after one run of the setup command.
- **SC-004**: A failed seed never leaves the new version recorded: the next run always seeds again.

## Assumptions

- The seed step stays safe to repeat: every seeder skips or updates what is present. A seeder added later must keep that property.
- The recorded version is stored in the database alongside the other instance wide values; the planning phase decides whether it reuses the instance settings table or a table of its own (the instance settings are administrator choices shown on a screen, which this value is not).
- No new option on the setup command forces a seed: a person who wants one runs the seed step by hand, as today.
- The example account keeps being seeded only outside production, as the seed step already decides.
- In a checkout, every new commit (a pull, a branch switch) changes the identifier, so the next setup seeds. This is intended: seeding is safe to repeat and a developer gets the reference data of the code in front of them.
