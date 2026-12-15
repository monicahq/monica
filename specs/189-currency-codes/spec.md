# Feature Specification: The account's currencies

**Feature Branch**: `feat/currency-codes` | **Created**: 2026-12-14 | **Status**: Draft

**Input**: “Écris la spec avec une colonne currency_code comme country_code”, after issue #8209:
Possessions accept only ten currencies, and the Currencies value list (“What an amount you note down is
counted in”) is read by nothing.

**Context**: every account holds a Currencies system list seeded with the ten currencies Possessions
offer; its pickers (declared value, transactions, valuations, insurance, maintenance, loans) ignore it.
Countries is the precedent: a value stands for a country picked from the full list.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Add a currency to the account (Priority: P1)

Dwight lives in Jakarta. In the Currencies list he chooses **Add a value**, picks Indonesian rupiah
from every currency, and it joins the list.

**Why this priority**: without it nobody reaches a currency outside the ten. **Independent test**: add
Indonesian rupiah and find it on the list, named in the reader's language.

1. **Given** the Currencies list, **When** Dwight adds a value, **Then** he picks it among every current
   currency of the standard, searchable by name and by code, instead of typing a name.
2. **Given** Indonesian rupiah picked, **Then** it reads “Indonesian rupiah (IDR)” in English, and in
   the reader's language in every other locale.
3. **Given** US dollar on the list, **When** picked again, **Then** “This currency is already on the list.”
4. **Given** a typed name and no currency, **Then** it is refused, and the help says why.
5. **Given** a value, **When** reordered, renamed or disabled, **Then** it behaves as any other value.

### User Story 2 - Record an amount in any of the account's currencies (Priority: P1)

Dwight values his motorbike at Rp 45,000,000 and the picker offers Indonesian rupiah.

**Why this priority**: it is what #8209 asks. **Independent test**: add Indonesian rupiah, record a
valuation in it, and find it on the possession, its timeline and its valuations.

1. **Given** any currency picker of Possessions, **Then** it lists the account's active currencies in
   list order, each by flag and code, its full name announced.
2. **Given** a currency without a drawn flag, **Then** its code stands where the flag would.
3. **Given** an amount in rupiah, **Then** every Possessions screen writes it in rupiah with the reader's
   number format, never converted.
4. **Given** a currency not on the list or disabled, **When** sent, **Then** it is refused on the
   currency.

### User Story 3 - Withdraw a currency without losing anything (Priority: P2)

Dwight disables Swiss franc. The pickers stop offering it; his insurance in francs still reads in francs.

**Why this priority**: the list now has effects. **Independent test**: record an amount, disable its
currency, and find the amount unchanged and still editable.

1. **Given** a disabled currency, **Then** no picker offers it for a new amount.
2. **Given** a record already in it, **Then** its amount reads as before, and editing it still offers and
   selects that currency.
3. **Given** no active currency, **Then** the picker says so and leads to the Currencies list.

### User Story 4 - Apps and assistants use the same currencies (Priority: P2)

An app or an assistant lists Dwight's currencies and records amounts in them, refused as on the web.

**Why this priority**: principle X. **Independent test**: list currencies through the API, then create a
valuation in rupiah through the API and through MCP.

1. **Given** the API, **Then** it lists the account's currencies with code, name and position.
2. **Given** a Currencies value through the value list endpoints, **Then** it carries its currency code,
   and adding one takes a code.
3. **Given** an amount in a currency the account does not offer, **Then** the API and MCP refuse it.
4. **Given** an MCP tool taking a currency, **Then** it says to choose among the account's currencies.

### Edge Cases

- A value typed before the change stays on the list and keeps working for fields, is never offered by
  Possessions, and gains a currency by being edited.
- A currency disabled before the change, when disabling did nothing, leaves the pickers once this ships.
- Today's ceiling of 9,999,999,999.99 applies in every currency.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: A Currencies value MUST be able to stand for one ISO 4217 currency, as a Countries value
  stands for a country; a supplied value stands for its own.
- **FR-002**: Adding a Currencies value MUST take a currency picked among the current ones of the
  standard and MUST refuse a value without one.
- **FR-003**: A currency MUST appear at most once among an account's active values.
- **FR-004**: A value standing for a currency without a label of its own MUST read as that currency's
  name and code in the reader's language.
- **FR-005**: Every currency picker of Possessions MUST offer the account's active currencies in list
  order, plus the currency the record being edited already holds.
- **FR-006**: Possessions MUST accept an amount only in a currency FR-005 offers, on the web, the API and
  MCP alike.
- **FR-007**: An amount already recorded MUST keep its currency and read the same after the change and
  after its currency is disabled.
- **FR-008**: A currency without a drawn flag MUST be shown by its code.
- **FR-009**: The API MUST list the account's currencies and expose each Currencies value's currency;
  MCP MUST offer the same and describe currencies as the account's.
- **FR-010**: A picker facing an account without an active currency MUST say so and lead to the list.
- **FR-011**: Adding, changing and disabling a currency MUST be journaled as any value list change is.

### Key Entities

- **Currencies value**: gains a three letter ISO 4217 code beside the country code, on that list only;
  a supplied value stands for the currency its key names. **Possession amount**: unchanged.

## Success Criteria *(mandatory)*

- **SC-001**: Every current ISO 4217 currency can be added and used for a possession amount.
- **SC-002**: Adding a currency and recording a first amount in it takes under one minute.
- **SC-003**: Every amount recorded before the change reads identically after it.
- **SC-004**: The web, the API and MCP accept and refuse the same currencies for the same account.
- **SC-005**: A keyboard or screen reader user can add a currency and pick it in a possession form.

## Assumptions

- The ten supplied currencies stay the starting list; no conversion, as today; only Possessions read it.
- Two decimals and today's ceiling in every currency; minor units and very large amounts are a separate
  change; historical currencies are not offered.
- The source of currencies, the Alpine image and existing data are settled in
  [research.md](research.md) (R1, R2, R3): one schema change, no data rewritten.
