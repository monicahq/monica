# Feature Specification: A tool list small enough for the Claude directory

**Created**: 2026-12-17 · **Status**: Draft

**Input**: User description: "The Monica plugin submission to the Claude directory was sent back automatically: the
listing is too large to check. Its text and the server's tool list can take 250 KB together, the description, the form
and each tool 100 KB each, and tool schemas can't nest very deep. Shorten the tool descriptions and schemas, add a test
that fails when the list grows past the budget, then resubmit."

## Context

Measured on `main` on 2026-12-17, as the JSON a client receives when it lists the tools:

| Audience | Tools | Size |
| --- | --- | --- |
| An ordinary account (no feature flag, not an administrator) | 261 | 250 KB |
| Every tool, every flag on, an administrator | 312 | 292 KB |

The ordinary list alone already exceeds the 250 KB allowed for list and listing together. Tool descriptions take about
63 KB, parameter descriptions about 82 KB, and the rest is structure (keys, types, annotations, a title written twice).
One sentence recurs: the vault id is described the same way about 170 times. The deepest schema,
`set-contact-categories`, nests 3 schema levels (an array of objects holding an array); no tool exceeds 3.3 KB.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - The plugin passes the automated size check (Priority: P1)

The Monica team resubmits the plugin. The reviewer reads the server's tool list and the listing text, finds them within
its limits, and goes on to review what the tools do instead of refusing the listing unread.

**Why this priority**: it is the whole reason for the change; without it the plugin cannot be listed.

**Independent Test**: list the tools as an ordinary account and as an administrator with every flag on, and compare
the sizes with the budget in FR-001 and FR-002.

**Acceptance Scenarios**:

1. **Given** an ordinary account, or an administrator with every flag on, **When** a client lists the tools, **Then**
   the answer is within the budget.
2. **Given** the shortened list, **When** the plugin is resubmitted, **Then** the size note does not come back.

### User Story 2 - An assistant still uses the tools correctly (Priority: P1)

Pam asks Claude to add her brother's new phone number and set a reminder for his birthday. With the shorter
descriptions Claude still finds the vault and contact ids, writes the repeating phone field in the right shape, and
sets the reminder, as it did before.

**Why this priority**: a list that fits but misleads the assistant fails the reviewer's other test, that the plugin
works and is useful.

**Independent Test**: run the plugin's review cases (`docs/review-cases.json` in the plugin repository) against the
shortened server and compare outcomes with the current server.

**Acceptance Scenarios**:

1. **Given** a tool whose description named a rule (what it deletes, what it sends, what is refused), **When** it is
   shortened, **Then** the rule is still stated.
2. **Given** a parameter whose shape is not obvious from its type (an address, a repeating field, a reminder),
   **When** it is shortened, **Then** its shape and one example are still given.

### User Story 3 - The list cannot silently grow back (Priority: P2)

A developer adds a new tool with a long description. The suite fails and names the budget, the measured size and
the largest tools, so the overrun is fixed before it reaches a resubmission.

**Why this priority**: without a guard the next few tools push the list over again, and the only signal is another
refusal days later.

**Acceptance Scenarios**:

1. **Given** the list, one tool or one schema past its cap, **When** the suite runs, **Then** a test fails naming the
   measured value, the cap and the largest offenders.

### Edge Cases

- A tool registered only behind a feature flag or for administrators still counts toward the budget, since some
  account may see it.
- A tool whose schema is built from account data (field ids, value lists) is measured with the largest fixture the
  test can build, not an empty account.
- Shortening a parameter description MUST NOT change its name, type, requirement or accepted values: clients
  already calling the tools keep working.
- Wording is English only; translating tool text is out of scope, so no locale file changes.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The full tool list (every tool, every feature flag on, as an administrator) MUST be at most 200 KB.
- **FR-002**: The tool list an ordinary account sees MUST be at most 170 KB, leaving at least 80 KB for the listing text.
- **FR-003**: A single tool definition MUST NOT exceed 4 KB.
- **FR-004**: An input schema MUST NOT nest more than 5 schema levels, the root object counting as one.
- **FR-005**: Every tool MUST keep its name, its parameters, their types, which are required, and their accepted values.
- **FR-006**: Every tool description MUST still say what the tool does and, when it does so, that it deletes, publishes
  or sends something outside Monica. That changes are written to the account log is said once, in the server instructions.
- **FR-007**: A parameter naming another record's id MUST still say which tool gives that id, in the shortest form used
  consistently across all tools.
- **FR-008**: A parameter whose shape is not given by its type MUST keep a description of that shape.
- **FR-009**: A tool's title MUST appear once in its definition, not twice.
- **FR-010**: The suite MUST include a test that enforces FR-001 to FR-004 and names what failed.
- **FR-011**: Tool behaviour MUST NOT change: same validation, same answers, same errors.

## Success Criteria *(mandatory)*

- **SC-001**: The full tool list measures at most 200 KB and the ordinary account list at most 170 KB.
- **SC-002**: The resubmitted plugin is not refused for size.
- **SC-003**: Every plugin review case that passes against today's server still passes against the shortened one.
- **SC-004**: Growing the list past any cap makes the suite fail in CI before merge.

## Assumptions

- The reviewer counts the tool list as the serialized JSON a client receives; KB means 1,000 bytes, so the caps
  carry a margin either way.
- The depth limit is not published; 5 levels is chosen to stay well under any plausible limit. If a deeper schema is
  essential, it is flattened rather than kept.
- The listing text (plugin description and form) is about 87 KB at most today, counting every skill file; shrinking
  it is done in the plugin repository, not here.
- The deployed server matches `main` once this ships; the reviewer reads the hosted server, so a deploy comes before
  the resubmission.
- No tool is removed or hidden to meet the budget; if shortening alone cannot meet it, that is a new decision.
