# Tasks: Release SBOM and attestation

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)
**Tests**: none to write, no PHPUnit applies (plan, Complexity Tracking). The proof is the pull request run of `package.yml` and [quickstart.md](quickstart.md).
**Conventions**: every `uses:` is pinned by commit with its version in a comment, as in `docker.yml`; every `run:` block starts with `set -eo pipefail`.

## Phase 1: Setup

- [X] T001 In `package.json` move `alpinejs`, `@alpinejs/anchor`, `@alpinejs/focus`, `@alpinejs/morph`, `@hotwired/turbo`, `@imacrayon/alpine-ajax`, `@laravel/passkeys`, `instant.page` and `tailwindcss` from `devDependencies` to `dependencies`, run `bun install` so `bun.lock` follows, and check that `bun run build` writes the same files to `public/build` as before (research R6)

## Phase 2: Foundational

- [X] T002 Create `.github/workflows/package.yml` on `workflow_call` with optional inputs `version` (default `0.0.0`) and `ref` (default the caller's), `permissions: contents: read`, and one job holding the two checkouts, the PHP and JS setup and the “Create package” and “Create assets” steps of the `package` job of `.github/workflows/release.yml`, unchanged in what they build (research R1)
- [X] T003 In `.github/workflows/package.yml` replace the `package` and `assets` artifacts with one artifact `release-files` holding both archives and both `.sha512` files, with `if-no-files-found: error`
- [X] T004 In `.github/workflows/release.yml` make `package` call `./.github/workflows/package.yml` with the new version and its tag, and add a `publish` job (`needs: [semantic, package]`, `permissions: contents: write`) that checks out the repository for `.github/actions/gpg`, downloads `release-files`, then runs today's “Import GPG key”, “Sign files” and “Publish package” steps on the downloaded files (research R1, R3, R10)
- [X] T005 In `.github/workflows/release.yml` make `docker-workflow` need `publish`
- [X] T006 [P] In `.github/workflows/static.yml` add a `package` job calling `./.github/workflows/package.yml` without inputs (research R2)

## Phase 3: User Story 1, prove where a release archive came from (P1) MVP

**Independent test**: quickstart, “After the first release”, the first two commands and the altered archive.

- [X] T007 [US1] In `.github/workflows/release.yml` add an `attest` job (`needs: [semantic, package]`, `if` the repository is public, `permissions: contents: read, id-token: write, attestations: write`) that downloads `release-files` and runs `actions/attest`, at the commit `docker.yml` pins, with both archives as `subject-path` (research R7, R9)
- [X] T008 [US1] In `.github/workflows/release.yml` make `publish` need `attest` and still run when `attest` was skipped but not when it failed, and add before the GPG step a step, public only, running `gh attestation verify` on each archive against `${{ github.repository }}` (research R7, R9)

## Phase 4: User Story 2, know what is inside a release (P2)

**Independent test**: quickstart, “Before a release: the pull request run”, then the third command after the first release.

- [X] T009 [US2] In `.github/workflows/package.yml` add after “Create package” a step that allows and installs `cyclonedx/cyclonedx-php-composer:7.0.0` with `composer global`, then writes `monica-v<version>.php.cdx.json` with `composer CycloneDX:make-sbom --output-format=JSON --omit=dev` (research R4)
- [X] T010 [US2] In `.github/workflows/package.yml` add `aquasecurity/setup-trivy` at `81e514348e19b6112ce2a7e3ecbafe19c1e1f567` (v0.3.1) with `version: v0.77.0`, then a step writing `monica-v<version>.js.cdx.json` with `trivy fs --format cyclonedx` on `bun.lock` alone (research R5)
- [X] T011 [US2] In `.github/workflows/package.yml` add the two inventories to the `release-files` artifact
- [ ] T012 [US2] Push the branch, open the pull request, download `release-files` from its `package` job and run the six checks of quickstart “Before a release”; settle the open checks of research R4 and R5, apply the named fallback where one fails, and replace each “To check” sentence of `specs/190-release-sbom-attestation/research.md` with its outcome
- [X] T013 [US2] In `.github/workflows/release.yml` add to `attest` one `actions/attest` step per inventory, with `sbom-path` the inventory and `subject-path` the application archive (research R7)
- [X] T014 [US2] In `.github/workflows/release.yml` add to the verify step of `publish` a check that `gh attestation verify` of the application archive with `--predicate-type https://cyclonedx.org/bom --format json` returns, for each inventory, a statement whose predicate carries that inventory's `serialNumber`, and upload the two inventories with the other files (research R7)

## Phase 5: User Story 3, a release never ships half proven (P3)

**Independent test**: read `.github/workflows/release.yml` against scenarios 1 to 4 of story 3; quickstart, the two re-run rows.

- [X] T015 [US3] In `.github/workflows/release.yml` and `.github/workflows/package.yml` check that no new step has `continue-on-error`, that every file loop fails on a missing file, that `package`, `attest` and `publish` keep the condition on `new_release_published`, and that every upload keeps `--clobber` (FR-006, FR-009)

## Phase 6: Polish

- [X] T016 [P] Add the section “Check a release archive” at the end of `docs/portal/en/14-run-your-own-instance/3-install.md` with the `writer` skill: that each release carries two archives and two inventories, one `gh attestation verify` command per archive, and where the inventories are (research R11, FR-010)
- [X] T017 Translate that section into `docs/portal/fr_FR/14-run-your-own-instance/3-install.md` and `docs/portal/nl_NL/14-run-your-own-instance/3-install.md`, following `.claude/rules/translations.md`
- [ ] T018 Run the `definition-of-done` skill, and state in the pull request description that the `attest` and `publish` jobs of `.github/workflows/release.yml` ship without a test, as accepted in plan.md (Constitution Check, III)
- [ ] T019 After the first release cut with this change, run quickstart “After the first release” and “The documentation”

## Dependencies

- T001 stands alone and comes first, since T010 reads the regenerated `bun.lock`.
- T002 → T003 → T004 → T005; T006 needs T003.
- US1 (T007, T008) needs Phase 2. US2 needs Phase 2; T013 and T014 also need T007 and T008.
- T012 needs T006, T009, T010 and T011, and a pushed branch.
- T015 needs US1 and US2. T017 needs T016. T019 happens after the merge.

## Implementation strategy

Phases 1 and 2 change nothing a release publishes. US1 alone is a complete increment: both archives
proven. US2 adds the inventories on top of it. T006 and T016 can run beside anything.
