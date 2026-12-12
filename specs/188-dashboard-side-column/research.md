# Research: Dashboard with a side column

## R1. Where the expanded sections are stored

- **Decision**: a nullable JSON column `dashboard_expanded_sections` on `users`, cast to a list of `DashboardSectionEnum` values; null and `[]` both mean all collapsed.
- **Rationale**: the request asks for `users`; one value per user covers every vault; the column reads with the user already loaded, no query.
- **Rejected**: four boolean columns (a fifth section means a migration); the browser's `localStorage`, as the Keep in touch strip does (lost on another device, which the spec forbids).

## R2. How a toggle is saved

- **Decision**: each heading is a submit button in a `PUT` form targeting its own section with Alpine AJAX; the server saves and redirects back.
- **Rationale**: the project's existing idiom; works without JavaScript; the expanded state shown is always the saved one, so a failed save cannot drift from what the next visit shows.
- **Rejected**: an Alpine toggle plus `fetch` (a second copy of the state in JavaScript and no fallback).

## R3. API shape

- **Decision**: `PUT /api/v1/me/dashboard-sections` taking the whole list, and the field on `UserResource`.
- **Rationale**: mirrors `/me/contact-list-view`, a per user view preference with an endpoint of its own; the whole list is idempotent.
- **Rejected**: adding the field to `/me/preferences`, whose fields are locale and formats.

## R4. The plan card reaching the sidebar

- **Decision**: `FullAccessOfferViewModel::forScreen(?User)` holds the rule now in `Shell` (offered, not on billing screens); the sidebar container asks it.
- **Rationale**: the sidebar is slot content each screen renders, so the shell cannot hand it a value (`components.md`: a component cannot hand a slot to its parent).
- **Rejected**: drawing the card in the shell outside the drawer (it would not follow the drawer on a narrow screen).

## R5. The vault switcher

- **Decision**: move the switcher markup from `breadcrumb.vault` to the top of `vault.sidebar`; the breadcrumb starts with the vault name as a link.
- **Rationale**: the design places it there; one switcher, not two. Settings and support keep the product link, having no vault.

## R6. Keep in touch after the dashboard page goes

- **Decision**: keep `KeepInTouchViewEnum` for the API and MCP `view` filter; drop `routeName()`, link the API resource and the weekly digest to the board, and drop the `return` branch nobody sends any more.
- **Rationale**: the board is the full screen the spec names; a dead redirect target is the defect to avoid.

## R7. Design tokens

- **Decision**: no new token. Every variable the design uses (`--warning-tint`, `--warning-edge`, `--shadow-nav-active`, `--hairline-soft`, …) already exists in `resources/css/app.css`.
