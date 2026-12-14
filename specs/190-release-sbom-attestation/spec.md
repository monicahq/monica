# Feature Specification: Release SBOM and attestation

**Created**: 2026-12-14 | **Status**: Draft

**Input**: “Add sbom and release attestion to the release Github action workflow”, then “Utilise le
repo php/pie comme exemple”, in particular its
[build-assets.yml](https://github.com/php/pie/blob/1.7.x/.github/workflows/build-assets.yml).

A release publishes two archives, the application and its built assets, each with a checksum and,
when the signing key is present, a GPG signature. Neither says what the archive contains nor proves
which build produced it. The Docker images already carry both.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Prove where a release archive came from (Priority: P1)

Dwight runs Monica on his own server and trusts nothing he downloads. He checks that the archive was
built by the project's release process from the tagged source, without asking anybody for a key.

**Why this priority**: it is the half of the request that protects against a replaced or forged
archive, which a checksum published beside the archive cannot do.

**Independent Test**: cut a release, download an archive, and verify it against the project's
repository with the public verification command alone.

1. **Given** a published release, **When** Dwight verifies either archive, **Then** the check passes
   and names the repository, the release workflow and the tagged commit that built it.
2. **Given** an archive altered by one byte, **When** verified, **Then** the check fails.
3. **Given** an archive built anywhere else, **When** verified, **Then** the check fails.
4. **Given** a published release, **Then** its page lists the same files as before, plus the new ones.

### User Story 2 - Know what is inside a release (Priority: P2)

Oscar audits what Dunder Mifflin installs. He downloads the inventories of a release and feeds them to his
scanner to learn whether a newly disclosed vulnerability reaches the version he runs.

**Why this priority**: an inventory is only worth trusting once the archive it describes is proven,
which is story 1.

**Independent Test**: cut a release, download its inventories, load them in a standard scanner, and
compare their packages with the lock files of the tagged commit.

1. **Given** a published release, **Then** a PHP inventory and a JavaScript inventory are among its files.
2. **Given** the two inventories, **Then** they list every PHP package shipped in the archive and every
   JavaScript package compiled into the built assets, each with its exact version and licence.
3. **Given** either inventory, **Then** it lists no package used for development or for building only.
4. **Given** an inventory and the archive, **When** Oscar verifies them together, **Then** the check
   confirms the inventory was produced by the same build for that exact archive.

### User Story 3 - A release never ships half proven (Priority: P3)

Jim cuts a release. Either every file of it is proven and inventoried, or the run fails where he sees it.

**Why this priority**: it guards the first two stories against silently lapsing.

**Independent Test**: read the workflow against the scenarios, then start a finished release run again.

1. **Given** the proof or an inventory cannot be produced, **Then** the run fails and says which step.
2. **Given** proofs produced, **When** the run checks them itself and one does not hold, **Then** it
   fails before any file reaches the release.
3. **Given** a run that finds no new version, **Then** nothing is built, proven or published, as today.
4. **Given** a failed run started again, **Then** it completes and leaves one of each file on the release.

### Edge Cases

- A run in a repository that is not public, or for a pull request, skips the proofs and their check, as
  the example does: a proof written from there would look genuine and prove nothing.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every release MUST carry a signed statement of build origin for each of its two archives,
  naming the repository, the workflow and the commit, verifiable by anybody without a shared secret.
- **FR-002**: The statement MUST be bound to the archive's content, so that it holds for the published
  bytes and for nothing else.
- **FR-003**: Every release MUST publish, among its files, two machine readable inventories of the
  application archive, one for PHP and one for JavaScript, in one format common scanners read.
- **FR-004**: The inventories MUST list the production PHP packages and the JavaScript packages compiled
  into the built assets, with exact versions and licences, and MUST leave out development only packages.
- **FR-005**: Each inventory MUST be bound to the application archive by a signed statement, as FR-001
  binds the build origin.
- **FR-006**: In a public repository, the proofs MUST be produced and checked by the run itself before the
  archives are published, and the run MUST fail when one of them cannot be produced or does not hold.
- **FR-007**: The archives, checksums and GPG signatures a release publishes today MUST stay, under the
  same names.
- **FR-008**: The release workflow MUST be granted only the extra rights the proofs need, and only in
  the job that produces them, which MUST NOT be the job holding the right to write to the release.
- **FR-009**: Running the release again for the same version MUST replace its files, not duplicate them.
- **FR-010**: The installation documentation MUST say how to verify an archive and where its inventories are.

### Key Entities

- **Release archive**: the application archive and the assets archive of one version.
- **Build origin statement**: says which repository, workflow and commit produced one archive.
- **Inventory**: the PHP or the JavaScript packages inside the application archive, with versions and licences.

## Success Criteria *(mandatory)*

- **SC-001**: Both archives of every release cut after this change verify against the repository.
- **SC-002**: Somebody who has never verified a release does it in under two minutes from the
  documentation, with one command per archive.
- **SC-003**: The inventories name every production PHP package and every JavaScript package compiled in.
- **SC-004**: An altered archive fails verification every time.
- **SC-005**: No release of the public repository is published with a proof or an inventory missing.
- **SC-006**: The release run takes at most two minutes longer than before.

## Assumptions

- “Release attestation” means a build origin statement over the release archives, as the Docker image
  build already produces for its images. Making GitHub releases immutable is a separate decision.
- Two inventory files in CycloneDX JSON, not merged: PHP by the CycloneDX Composer plugin, as the example
  does, and JavaScript by Trivy from `bun.lock`. The packages the browser receives (Alpine and its three
  plugins, Turbo, Alpine AJAX, Passkeys, instant.page, Tailwind CSS) move from development to production
  dependencies in `package.json`, so the JavaScript inventory lists them and leaves the build tools out.
- The Docker workflow and the `monicahq/docker` repository are out of scope.
- The statements are kept by the hosting platform's public attestation service.
- Unlike the example, the release itself is still created by the versioning step before the files are
  attached; creating it as a draft first belongs with immutable releases.
- A missing proof fails the run, unlike the GPG signature, which is skipped when its key is absent.
