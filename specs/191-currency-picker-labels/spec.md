# Feature Specification: Clear labels in the currency picker

**Feature Branch**: `2026-12-14-currency-picker-labels`

**Created**: 2026-12-14

**Status**: Draft

**Input**: [Issue #8223](https://github.com/monicahq/monica/issues/8223). Remove flags from the Possessions currency picker and show codes alongside localized currency names.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Recognize a currency by name (Priority: P1)

Dwight is recording a purchase in Indonesian rupiah. He opens the currency picker and recognizes the name even though he does not know the code `IDR`. After choosing it, he sees `IDR` beside the amount.

**Why this priority**: The picker must be equally useful for every currency the account offers.

**Independent Test**: Offer CAD, IDR, and XOF on one account, then open the currency picker on a possession form and choose IDR with the keyboard.

**Acceptance Scenarios**:

1. **Given** the account offers CAD, IDR, and XOF, **when** Dwight opens the picker, **then** all three rows show the same neutral code badge and the currency name in his interface language, without flags or empty flag spaces.
2. **Given** CAD is selected, **when** Dwight opens the picker, **then** CAD has a checkmark and a screen reader can announce the selected option and identify the other options by code and name.
3. **Given** the list is open, **when** Dwight selects IDR with the keyboard, **then** the picker closes and shows only `IDR` next to the amount.

### Edge Cases

- A shared currency such as XOF follows the same presentation as CAD or IDR, with no country assigned to it.
- If a localized name is unavailable, the row remains selectable and shows the code once.
- If a saved currency is no longer offered, it remains visible and selectable for that record on edit; an unset currency retains its existing prompt and behavior.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The open picker MUST show each currency's uppercase ISO 4217 code in a neutral badge of consistent width, followed by its localized name when available, without repeating the code in the name.
- **FR-002**: The closed picker MUST show only the selected currency code beside the amount.
- **FR-003**: The picker MUST omit flags and their placeholders in both states and MUST NOT introduce a new dependency or image assets.
- **FR-004**: Users MUST retain the existing keyboard controls and visible focus, and screen readers MUST announce each option's code, name when available, and selection state.
- **FR-005**: The change MUST apply to every Possessions form using this picker without changing which currencies are offered, their order, or the currency saved to a record.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all six Possessions forms (declared value, transactions, valuations, insurance, maintenance, and loans), opening a list containing CAD, IDR, and XOF shows three labeled rows in the same format and zero flags or blank flag placeholders.
- **SC-002**: In a left to right and a right to left interface, a user can open the picker, identify and select an option with the keyboard and a screen reader, and see the selected code beside the amount after the picker closes.
- **SC-003**: At 200% zoom, the code, name, and selection mark remain readable and the picker remains operable.

## Assumptions

- This updates the Possessions picker only. The [account's currency list](../189-currency-codes/spec.md) continues to determine the options, and API responses and stored values stay unchanged.
