# Feature Specification: Self Hosting Documentation

**Feature Branch**: `2026-12-04-self-hosting-docs`

**Created**: 2026-12-04

**Status**: Draft

**Input**: User description: "write documentation for self-hosting: installation, administration, use docker image, environment variables, ..."

## Context

Monica can be run by anybody on their own server, and nothing tells them how. The documentation portal covers what a person does inside the product and stops there. Its roadmap (`docs/portal/ROADMAP.md`, section 14) lists the pages an operator needs, and none is written. This feature writes that section and corrects the roadmap where the product has moved. Two readers are served, often the same person: the **operator**, who installs, configures, backs up and upgrades the instance, and the **administrator**, who uses the admin space of a running instance.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Run an instance from the published image (Priority: P1)

Somebody reads one page, starts the published container image with a database, the queue worker and the scheduler, creates their account and makes themselves the administrator.
**Independent Test**: on a clean machine that has only a container runtime, a first time reader ends with an instance that answers, runs its queued and scheduled work, and shows the admin space to its first administrator.

1. **Given** a clean machine, **When** the reader follows the page, **Then** the instance answers in a browser and reports itself healthy.
2. **Given** the instance runs, **When** the reader creates an account and follows the administrator step, **Then** the admin space opens for them and for nobody else, and their account carries no limit and no billing screen.
3. **Given** the reader removes the containers and starts them again, **Then** data, uploaded files and sign in still work, and queued and scheduled work still runs.

### User Story 2 - Look up a setting (Priority: P1)

An operator finds, on one reference page, the environment variable that changes a behaviour, its default, its effect on people using the instance, and whether the admin space can change it too.
**Independent Test**: given ten things an operator commonly changes, a reader finds the setting for each without opening the source code.

1. **Given** the reference, **When** the reader looks for a setting by what it does, **Then** they find its name, default, accepted values and effect, with the required settings listed first.
2. **Given** a setting the admin space can also change, **Then** its entry says the stored value wins and how to return to the environment value, and **given** a secret or the encryption key, **Then** the entry says how to generate it, prints no real value, and warns what losing the key costs.

### User Story 3 - Administer a running instance (Priority: P2)

The administrator learns what the admin space is for, what it can never do, and how to carry out each of its tasks.
**Independent Test**: an administrator who never opened the admin space closes registration, opens it again, deactivates a user and reactivates them, using only the documentation.

1. **Given** the overview page, **Then** the reader knows what an administrator can do and that they never read somebody else's vaults, and **given** a task of the admin space, **Then** a page gives its steps, its effect on the people concerned, the command line way when one exists, and a warning before any step that cannot be undone.

### User Story 4 - Install on a server without containers (Priority: P2)

An operator who runs their own web server and database installs Monica from the source, with the queue worker and the scheduler set up as services.
**Independent Test**: a reader follows the requirements and installation pages on a clean server and ends with the same instance as in story 1.

1. **Given** the requirements page, **Then** the reader can tell before installing whether their server can run Monica, and **given** the installation and background work pages, **Then** the instance answers over HTTPS and the worker and the scheduler survive a restart.

### User Story 5 - Back up and restore (Priority: P2)

An operator learns exactly what has to be saved and restores it on a fresh instance.
**Independent Test**: an instance holding a contact, an uploaded file and a stored instance setting is backed up and restored on a disposable instance, and all three are found.

1. **Given** the backup page, **Then** the reader has saved the database, the uploaded files, the keys the instance generated and the encryption key, and **when** they restore it, **Then** people sign in, files open, connected applications work and stored settings are readable.

### User Story 6 - Upgrade, watch and extend an instance (Priority: P3)

An operator moves to a newer version, sets up health checks and error reporting, and switches on the optional capabilities that need an outside service.
**Independent Test**: each page is followed once on a running instance and ends with the capability working, or the newer version running.

1. **Given** a newer published version, **When** the reader follows the upgrade page, **Then** it runs with the same data, and the page had them back up first, and **given** an optional capability, **Then** its page ends with it working, says what it costs or requires outside Monica, and says at its top when the published image cannot offer it as it is.

### Edge Cases

- The instance is not declared self hosted, so accounts get the free offer limits and a billing screen.
- Only the web container is started, so queued work runs inline and scheduled work never runs.
- The operator takes the repository's compose file, which describes the development environment, or an image or version label of an earlier product.
- The encryption key is lost, changed, or differs between the web, worker and scheduler processes.
- The current product has one published version, a preview, so no upgrade between two releases exists yet.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The portal MUST gain a section for people who run their own instance, reachable from its navigation and its search like every other section.
- **FR-002**: The section MUST open with an introduction naming the parts of an instance, stating that a self hosted instance is the same product with no limit, naming the licence, and giving the reading order.
- **FR-003**: Every page MUST say at its top whether it addresses the operator or the administrator, in one wording for each that this feature settles and writes in the body of the page.
- **FR-004**: Pages MUST follow the page types the portal already uses, and one page MUST serve one need.
- **FR-005**: The section MUST document installation from the published image as the recommended path: registry, name, variants, version labels, a complete example with database, worker and scheduler, what to keep between restarts, and a health check.
- **FR-006**: The section MUST state the requirements of an instance: runtime and extensions, supported databases, what building the interface needs, and what needs HTTPS or a public address.
- **FR-007**: The section MUST document installation on a server without containers, up to an instance answering over HTTPS behind a reverse proxy.
- **FR-008**: The section MUST document the queue worker and the scheduler: what each does, what depends on it, how to keep it running, and the symptoms when it is missing.
- **FR-009**: Both installation paths MUST include declaring the instance self hosted, setting the encryption key, creating the first account and making its owner administrator.
- **FR-010**: Every command and example MUST have been run as written against the version it documents, and be copyable without editing anything but values marked as the reader's own.
- **FR-011**: The section MUST provide one reference of the settings an operator sets through the environment, each with its name, effect, default, accepted values and whether the admin space overrides it.
- **FR-012**: The reference MUST cover every setting an operator is meant to set, grouped by purpose, and list no setting the product does not read.
- **FR-013**: The reference MUST list first, and mark as required, the settings an instance needs to start and be reached.
- **FR-014**: The reference MUST explain precedence between the environment and a value stored from the admin space, and how to return to the environment value.
- **FR-015**: The section MUST never print a real secret, and MUST say how each secret is generated or obtained.
- **FR-016**: Wherever the encryption key is set or changed, the page MUST warn that losing or changing it makes stored secrets and stored instance settings unreadable.
- **FR-017**: The section MUST explain what the admin space is for, that an administrator never reads somebody else's vaults nor acts as them, and that the space does not exist for anybody else.
- **FR-018**: The section MUST document every task the admin space offers at writing time, and MAY give one sentence to a task that only makes sense on the hosted service, named as such.
- **FR-019**: Where a command line equivalent of an admin task exists, its page MUST give it.
- **FR-020**: A page MUST warn before any step that is irreversible or locks people out, and say what the step changes for the people affected.
- **FR-021**: The section MUST document backup and restore: everything to save, and the restore steps in order.
- **FR-022**: The section MUST document upgrading both kinds of installation, with a backup first and a check of the result.
- **FR-023**: The section MUST document monitoring: asking the instance whether it is healthy, where logs go, and how to be told about errors.
- **FR-024**: The section MUST document each optional capability needing an outside service or extra setup (email, file storage, sign in through a provider, passkeys, sign in links, the human check, closing registration, a search engine, Telegram, text messages), each ending with a check.
- **FR-025**: A page about a capability the published image cannot offer as it is MUST say so at its top, and what the operator can do about it.
- **FR-026**: The troubleshooting section MUST link to this section wherever the cause can be the instance and not the person.
- **FR-027**: Pages MUST link to the existing pages for what a person does inside the product and MUST NOT repeat them.
- **FR-028**: The roadmap MUST be brought in step: pages delivered, statements proven stale, and any defect found while verifying a page.
- **FR-029**: The section MUST be in English, in the voice of the existing pages, and state numbers an instance can change as defaults.
- **FR-030**: The readme MUST point at the section and MUST NOT present another product's image as this one, and the developer setup guide MUST say in one sentence that it is not the production path.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A first time reader gets from a clean machine to a working instance with an administrator in under 30 minutes, using only the documentation.
- **SC-002**: A comparison of the reference with the settings the product reads finds no difference in either direction at writing time.
- **SC-003**: A reviewer repeating any command or example of the section gets the result the page announces.
- **SC-004**: Given ten common operator questions, a reader finds each answer in at most two pages from the introduction.
- **SC-005**: A backup made by following the documentation restores with accounts, files, connected applications and stored settings working.
- **SC-006**: Every task of the admin space is covered by a page, no page prints a real secret, and none sends a reader to the development setup or to another product's image.

## Assumptions

- The work is documentation and changes no behaviour. A defect found while verifying a page is recorded in the roadmap and fixed, if at all, in a change of its own.
- The page inventory is section 14 of the roadmap. Pages may be merged or split provided every requirement is still met.
- The hosted service's own operations and a guide for contributors are out of scope. `docs/DEVELOPER_SETUP.md` keeps that role.
