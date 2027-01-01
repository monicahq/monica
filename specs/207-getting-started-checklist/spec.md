# Feature Specification: Getting started checklist

**Feature Branch**: `2027-01-01-getting-started-checklist` | **Created**: 2027-01-01 | **Status**: Draft

**Input**: User description: "Getting started checklist. Help new users discover Monica through meaningful actions rather than a guided tour of the interface", a note covering the first sign-in, eight steps in two sections, the panel and its states, the preference, and how progress is kept.

Changes [132-skip-vault-list](../132-skip-vault-list/spec.md) FR-001: the list of vaults is off for a new account. Keeps [048-welcome-screen](../048-welcome-screen/spec.md) as it is.

## Strategic alignment
- **Problem**: A new account opens on an almost empty vault, and nothing says what Monica can hold or that it can be adapted.
- **Primary audience**: [Individuals](../../docs/STRATEGY.md#individuals) starting their first vault.
- **Strategic pillar**: [Personal relationship management](../../docs/STRATEGY.md#1-personal-relationship-management) for steps 1 to 5, [Life documentation](../../docs/STRATEGY.md#2-life-documentation) for steps 6 to 8.
- **User benefit**: Each step leaves a real record behind, never a demonstration.
- **Privacy and ownership**: Progress belongs to the person, is read by them alone, and is never used to measure or compare people.
- **Boundaries**: No streak, reward, score, email or notification. The guide never comes back once closed, because Monica does not seek engagement.

## The eight steps

| # | Section | Step | Opens | Completed when the person |
| --- | --- | --- | --- | --- |
| 1 | Discover Monica | Add your first contact | The new contact form | Has a contact other than Me that is not partial |
| 2 | Discover Monica | Add a relationship | The relationship form of a chosen contact, Me included | Records a relationship |
| 3 | Discover Monica | Record a life event | The new life event form | Records a life event |
| 4 | Discover Monica | Set up Keep in touch | The Keep in touch board | Gives a contact a frequency |
| 5 | Discover Monica | Create a reminder | The reminder form of a chosen contact, Me included | Creates a reminder with its own date, for a contact or a group |
| 6 | Discover Monica | Write your first note | Knowledge | Saves a note whose text is not empty |
| 7 | Make Monica yours | Create your own life event type | The new life event type form | Creates a life event type |
| 8 | Make Monica yours | Customise a contact template | The builder of the vault's default contact template, or the list of templates without one | Publishes a contact template they created, or a version in which they added, edited, moved or removed a field, section or page |

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Learn Monica by using it (Priority: P1)
Pam has just read the welcome letter. She lands in her vault with a small Getting started panel in the corner. She picks Add your first contact, adds Jim, and sees the step ticked.
**Why this priority**: It is the feature. The other stories adjust it. **Independent Test**: Create an account, press Let me in, complete the eight steps from the panel and watch the count go from 0 to 8.

**Acceptance Scenarios**:
1. **Given** a new account, **When** Pam presses Let me in, **Then** she lands on the dashboard of her default vault, and the panel shows "0 of 8 completed" and the eight steps in their two sections.
2. **Given** an open step, **When** she picks it, **Then** the screen of the table opens for the vault she is in, or for her default vault when she is in none.
3. **Given** a step that needs a contact, **When** she picks it, **Then** she chooses among the contacts that step accepts, and none is chosen for her.
4. **Given** the action of a step succeeds, **When** the screen answers, **Then** the step is ticked and the count follows, without reloading the page.
5. **Given** the relationship form, **When** she adds Jim as a new full contact from it, **Then** steps 1 and 2 are both completed.
6. **Given** all eight steps are completed, **Then** the panel says "You're all set!" and offers to close it.

### User Story 2 - Put the guide out of the way (Priority: P1)
Dwight wants to explore alone. He minimizes the panel, then closes it for good.
**Why this priority**: A panel on every screen that cannot be put away is an obstacle. **Independent Test**: Minimize, change screen and device, then close and do the same. Turn the guide back on in Preferences.

**Acceptance Scenarios**:
1. **Given** the panel, **When** he minimizes it, **Then** only its title, its count and a button to expand it remain, on every screen and at his next sign-in.
2. **Given** the panel, **When** he closes it, **Then** it disappears on every screen and device, and a message says it can be shown again from Preferences.
3. **Given** a closed guide, **When** he adds a contact and later shows the guide again, **Then** step 1 is completed and nothing was reset.

### User Story 3 - Ask for the guide on an existing account (Priority: P2)
Michael has used Monica for two years. Nothing changes for him until he turns the guide on in Preferences, and what he has already done is ticked.
**Why this priority**: It reuses the first story for people who can already find their way. **Independent Test**: On an account older than the feature holding contacts and a relationship, turn the guide on and read the steps.

**Acceptance Scenarios**:
1. **Given** an account older than the feature, **When** it is next opened, **Then** no panel appears and the list of vaults behaves as before.
2. **Given** that account, **When** he turns the guide on, **Then** each step his current records or his account log prove is completed, and the others are open.

### User Story 4 - Follow the guide from another application (Priority: P3)
Angela's own application reads her progress with a token and hides the guide for her.
**Why this priority**: Everything on screen has its counterpart in the API. The guide is useful without it. **Independent Test**: Read the guide through the API, hide it, and check that the panel is gone from the screens.

**Acceptance Scenarios**:
1. **Given** a token, **When** the guide is read, **Then** the answer says whether it is shown, whether it is minimized, and when each step was completed.
2. **Given** a contact created through the API or an assistant, **When** Angela next opens a screen, **Then** step 1 is completed.

### Edge Cases
- **No contact the step accepts**: the person is offered to create one, then returns to the step they picked.
- **Life event or relationship types still being prepared** just after registration: the screen says so and how to continue, rather than showing an empty list.
- **Plan limit reached**: the form explains it as it does today, and the step stays open.
- **Knowledge or People hidden in the vault** ([151](../151-vault-section-visibility/spec.md)): the step still opens its screen and does not show the section again.
- **No vault left**: the list of vaults opens with its empty state, and steps needing a vault lead there.
- **An import completing several steps at once**: all are ticked together, without one message per step.
- **Recording a death**: the life event, type and reminder the person asked for count like any other, with no message about the guide.

## Requirements *(mandatory)*

### Functional Requirements
- **FR-001**: Show the list of vaults MUST be off for every account created after this feature, whichever way it is created, and MUST NOT change for existing accounts.
- **FR-002**: The default vault of these accounts MUST be protected from deletion as 132 FR-005 says, until the list is turned on.
- **FR-003**: A step MUST be completed by the result described in the table, whether it comes from a screen, the API, an assistant, a synchronized address book or an import, and never by a click or a visit.
- **FR-004**: What Monica creates by itself (Me contacts, supplied types and templates, reminders computed from a date, empty notes, drafts) MUST NOT complete a step.
- **FR-005**: Completion MUST be recorded once, only after the action is saved, for the person who acted, and MUST survive the deletion of the record.
- **FR-006**: Progress MUST be the same in every vault, and MUST be recorded while the guide is hidden, for existing accounts too.
- **FR-007**: Turning the guide on for an account older than the feature MUST complete the steps its current records or account log prove, and MUST leave open those it cannot prove.
- **FR-008**: The panel MUST appear on every signed-in screen of the application, settings included, and not on the welcome screen, the admin space, the marketplace, the documentation or a printed page.
- **FR-009**: It MUST show its title, a count, a progress bar, both sections and the eight steps, with buttons to minimize and to close.
- **FR-010**: Open steps MUST be links that can be followed in any order, and completed steps MUST stay visible, told apart by more than colour.
- **FR-011**: It MUST NOT block the page, and MUST stay below dialogs and messages and leave every control of the page reachable, including save bars at the bottom.
- **FR-012**: Expanded or minimized MUST be remembered across screens, sessions and devices. Until the person chooses, it is expanded on a desktop and minimized on a phone.
- **FR-013**: It MUST meet WCAG 2.2 AA: keyboard operation, named buttons, announced progress, focus kept in a sensible place after minimizing or closing, 200 per cent zoom, reduced motion and right to left languages.
- **FR-014**: The guide MUST be shown by default for a new account and hidden for an existing one, and MUST NOT reappear unless the person asks for it.
- **FR-015**: Preferences MUST offer a switch, Show the getting started guide, saved at once like its neighbours. Showing or hiding the guide MUST be written in the account log.
- **FR-016**: The API MUST expose the guide as in User Story 4 and let the person show, hide, minimize and expand it, but not complete or reset a step.
- **FR-017**: The user guide MUST describe the checklist and the new default for the list of vaults, the API reference MUST cover FR-016, and every phrase MUST be translated in every shipped language.

### Key Entities
- **Guide**: one per person. Whether it is shown, and whether it is minimized.
- **Step**: one of the eight, fixed by the product, with an identity that does not depend on its label or position.
- **Completion**: the moment one person completed one step. At most one per person and step.

## Success Criteria *(mandatory)*

### Measurable Outcomes
- **SC-001**: After Let me in, a new person reaches the new contact form in one click.
- **SC-002**: Each step is completed by its action from every surface that offers the action, and by nothing else.
- **SC-003**: No existing account sees the panel or a changed preference without asking.
- **SC-004**: Once closed, the panel appears on no screen, device or later session until it is turned back on.
- **SC-005**: The panel can be read, followed, minimized and closed with the keyboard alone and with a screen reader, at the width of a phone.
- **SC-006**: Screens open as fast with the panel as without it, including on an account holding thousands of contacts.

## Assumptions
- **The look is provisional.** A compact panel in the bottom right corner (bottom left in a right to left language), built from the existing components. The requester's design, expected on 2027-01-02, replaces the look and the wording of the steps. The behaviour above stays unless the design contradicts it.
- "New" and "existing" are decided by when the account was created, not by whether the welcome letter was read.
- An imported type or template counts for steps 7 and 8 like one made by hand, as an imported contact does for step 1.
- The guide is a preference, not personal content, so the account export leaves it out. Importing into a new account completes the steps its records prove.
- The guide ships to everybody at once, without a flag.
- Out of scope: tours pointing at buttons, demonstration data, other steps (smart lists, possessions, groups, assistants), a guide per vault, and resetting progress.
