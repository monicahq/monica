# Feature Specification: Sentry metrics and profiling

**Feature Branch**: `2026-12-01-sentry-metrics-profiling` | **Created**: 2026-12-01 | **Status**: Draft

**Input**: "add sentry metrics and profile"

**Context**: an instance that sets a Sentry address already reports its errors and its scheduled jobs there. The settings for metrics and for profiling exist, but the application records no measurement of its own, the image the project ships cannot profile, and nothing documents either. The person served here is whoever operates an instance. Somebody using Monica sees no change.

## Clarifications

### Session 2026-12-01

- Q: How is an assistant tool call labelled, given 263 tools? → A: By tool name. The list is fixed by the code, so the limit is on values that grow with usage, not on a count.
- Q: Which imports and exports are counted? → A: Whole account imports and exports, and vCard exports. Template, section and type files are not, nor is a card written over CardDAV, the only vCard import there is.
- Q: Does an OAuth connection or an API key request count as a sign-in? → A: No. Only a person signing in counts, accepted or refused.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See what the instance is doing (Priority: P1)

The operator opens Sentry and reads how many times each measured thing happened over a period, without querying the database.

**Independent Test**: on an instance connected to Sentry, do each measured thing once and find one more unit on its measurement.

1. **Given** an instance connected to Sentry, **When** a measured thing happens, **Then** its measurement grows by one, carrying its attributes.
2. **Given** the same instance, **When** a measured thing is refused or fails, **Then** nothing is counted as done, and where the table in FR-001 names an outcome, the refusal is counted under it.
3. **Given** an instance with no Sentry address, **When** a measured thing happens, **Then** nothing is recorded and nothing is sent.
4. **Given** Sentry cannot be reached, **When** a measured thing happens, **Then** the person's request completes as it would have.

---

### User Story 2 - Find where a slow request spends its time (Priority: P2)

The operator chooses a share of requests and background jobs to profile, then opens a slow one in Sentry and reads which functions took the time.

**Independent Test**: set the share to all on an instance built from the project's image, load a page, and find its profile attached to that request in Sentry.

1. **Given** a share above zero for both tracing and profiling, **When** a sampled request or job ends, **Then** its profile is in Sentry, attached to it.
2. **Given** no share set, **When** any request runs, **Then** no profile is taken. This is how an instance starts.
3. **Given** a share set on a server that lacks the profiler, **When** a request runs, **Then** it completes normally and no profile is sent.
4. **Given** the image the project ships, **When** a share is set, **Then** profiling works with nothing else to install.

---

### User Story 3 - The documentation says how to turn both on (Priority: P3)

Somebody hosting Monica reads the monitoring page and learns what is measured, how to choose the two shares, what profiling needs on the server, and what leaves the instance.

1. **Given** the monitoring page, **When** read, **Then** it names every measurement of FR-001 and every setting this feature relies on.
2. **Given** the example environment file, **When** read, **Then** it lists those settings, each off or empty.

### Edge Cases

- A measured thing done inside a database transaction that is rolled back is not counted.
- A measured thing done from a queue, a command, the API or the MCP server is counted exactly as from the web.
- A bulk operation counts each thing it did, not one.
- A profiling share set without a tracing share takes no profile, and the documentation says so.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The application MUST record these measurements, and no other: product activity that tracing does not already give.

  | Measurement | Counted when | Attributes |
  | --- | --- | --- |
  | Accounts created | a registration completes | sign-up method |
  | Accounts deleted | a deletion completes | who asked: owner or administrator |
  | Sign-ins | a person's sign-in is accepted or refused, never an API key or an OAuth token | method, outcome |
  | Emails sent | an email leaves | email type |
  | Assistant tool calls | an MCP tool answers | tool, outcome |
  | Imports and exports | an account import, an account export or a vCard export finishes | kind (one of those three), outcome |

- **FR-002**: A measurement MUST be recorded where the thing is done, once, so every surface counts alike.
- **FR-003**: An attribute MUST take its value from a short fixed list. No measurement MAY carry an account, a user, a vault, a record, an address or any content somebody wrote.
- **FR-004**: The sending of personal data to Sentry MUST stay off by default, as it is today.
- **FR-005**: With no Sentry address, the application MUST record and send nothing, on hosted and self hosted alike.
- **FR-006**: Recording a measurement or taking a profile MUST NOT fail, delay past its own cost, or change the outcome of what it observes.
- **FR-007**: Profiling MUST be off until the operator sets a share, and MUST cover the requests and jobs that tracing samples.
- **FR-008**: The image the project ships MUST contain what profiling needs.
- **FR-009**: The health check MUST stay out of traces and profiles, as it is today.
- **FR-010**: The monitoring documentation and the example environment file MUST describe the measurements, the settings and what profiling needs.

## Success Criteria *(mandatory)*

- **SC-001**: For every measurement of FR-001, doing the thing N times in a test shows exactly N units, with the expected attributes.
- **SC-002**: An instance with no Sentry address sends zero measurements and zero profiles over the whole test suite.
- **SC-003**: The set of values every attribute can take is the same on an instance of one account and on one of a million: it is fixed by the code and never grows with usage.
- **SC-004**: On the shipped image, with both shares set to all, 100% of page loads have a profile in Sentry.
- **SC-005**: An operator following the documentation alone gets a first measurement and a first profile in under 15 minutes.

## Assumptions

- Sentry stays the one destination. No second monitoring service and no screen inside Monica shows these figures.
- No flag guards this: it is a property of the instance, set in its environment, not a capability of an account.
- Tracing durations of requests, queries and jobs already reach Sentry when a tracing share is set, so no measurement repeats them.
- No changelog entry: somebody using Monica notices nothing.
- Dashboards and alerts in Sentry are built there by the operator and are out of scope.
- Profiling in the browser is out of scope.
- Operational measurements (queue waits, delivery failures, durations) were considered and left out on 2026-12-01.
