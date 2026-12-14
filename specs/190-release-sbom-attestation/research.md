# Research: Release SBOM and attestation

Read on 2026-12-14: this repository's workflows and `.releaserc`, and php/pie on `1.7.x`. Nothing was run in CI.

## R1. Three jobs, one right each

**Decision**: build in a reusable workflow `package.yml` (`contents: read`), attest in a job of
`release.yml` (`id-token: write`, `attestations: write`), publish in a third (`contents: write`).
**Why**: FR-008. Today one job builds and uploads with the default token.
**Rejected**: attesting in the build job, as php/pie does. Its pull request caller would have to be
granted the signing rights, and `static.yml` states that nothing there writes anything.

## R2. The build also runs for a pull request

**Decision**: `static.yml` calls `package.yml` without a version, so both inventory tools run before any
release. **Why**: principle III; a release cannot be rehearsed otherwise. It also gives the spec's pull
request edge case its meaning: the attest and publish jobs live in `release.yml`, which never runs for one.
**Rejected**: testing nothing until the next release.

## R3. Permissions stay per job

No top level `permissions` in `release.yml`: it would cut the token the `semantic` job releases with.

## R4. PHP inventory: the CycloneDX Composer plugin, installed for the run only

**Decision**: `composer global require cyclonedx/cyclonedx-php-composer:7.0.0` with its `allow-plugins`
entry, then `composer CycloneDX:make-sbom --output-format=JSON --omit=dev`. It needs PHP 8.3 or later.
**Why**: `composer.json` and `composer.lock` stay untouched. **Rejected**: `require-dev`, absent under
`--no-dev`; a plain `require`, which puts the plugin in the archive's `vendor`. **To check on the pull
request run**: a global plugin exposes the command. If not, require it after the archives are written.

## R5. JavaScript inventory: Trivy on `bun.lock` alone

**Decision**: `aquasecurity/setup-trivy` pinned by commit (v0.3.1, `81e5143`) with Trivy v0.77.0, then
`trivy fs --format cyclonedx bun.lock`. **Why**: the target is the file, because the folder also holds
`composer.lock` and `vendor`, which would put PHP packages in the JavaScript inventory. Trivy leaves
development packages out by default. **Rejected**: `bun pm sbom` (its pull request was closed unmerged),
Syft and cdxgen (a third vendor for no gain), `aquasecurity/trivy-action` (a wrapper around one command).
**To check on the pull request run**: licences are present (documented for npm, not for Bun) and the
`vite` alias to `npm:@voidzero-dev/vite-plus-core` parses. If either fails, cdxgen with `-t bun` replaces Trivy.

## R6. Nine packages become production dependencies

**Decision**: `alpinejs`, `@alpinejs/anchor`, `@alpinejs/focus`, `@alpinejs/morph`, `@hotwired/turbo`,
`@imacrayon/alpine-ajax`, `@laravel/passkeys`, `instant.page` and `tailwindcss` move to `dependencies`;
`bun.lock` is regenerated. **Why**: they are what `resources/js` and `resources/css` import. Every
install in the repository (`.github/actions/js`, the three Dockerfiles) runs `bun install
--frozen-lockfile` without a production flag, so nothing else changes.

## R7. Two inventories, one statement each, matched

**Decision**: one `actions/attest` step for the build origin of both archives (the commit already pinned
in `docker.yml`, v4.2.2), then one step per inventory with `sbom-path`, the application archive as
subject. The publish job verifies each archive, then asks for the CycloneDX statements of the
application archive as JSON and fails unless each inventory's `serialNumber` is in one of them.
**Why**: both statements carry the same predicate type, so a check by type passes when one exists, and a
count of two fails a re-run of `attest`, which adds statements (FR-009). **To check on the first release**:
the predicate carries the inventory. If not, the check is a count of at least two.

## R8. The statement names the tagged commit

`.releaserc` has no plugin that commits, so the tag sits on the commit the statement records (story 1).

## R9. Not public, not attested

The attest job and the verify step run only when `github.event.repository.visibility` is `public`, as in
php/pie and the spec's edge case. The files are still published.

## R10. GPG signing moves to the publish job

**Decision**: the key import and the signing run where the files are uploaded, on the downloaded
artifacts. **Why**: the build job runs for pull requests and must hold no secret. The inventories are
not GPG signed: FR-007 keeps today's files, and the statements already cover them.

## R11. Where the documentation goes

**Decision**: a short section “Check a release archive” at the end of
`docs/portal/en/14-run-your-own-instance/3-install.md`, with its `fr_FR` and `nl_NL` counterparts.
**Why**: FR-010. The page installs from Docker or `git clone` and never mentions the archives, so the
section has to say first that they exist. No changelog entry: the changelog skill excludes CI changes.
