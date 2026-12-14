# Implementation Plan: Release SBOM and attestation

**Branch**: `190-release-sbom-attestation` | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

The `package` job of `release.yml` becomes a reusable workflow, `package.yml`, that builds the two
archives and writes two CycloneDX inventories of the application archive: PHP with the CycloneDX
Composer plugin, JavaScript with Trivy. `release.yml` then attests the build origin of both archives and
binds each inventory to the application archive in one job, and verifies, signs and uploads in another.
`static.yml` calls the same build for every pull request, so the inventory tools run before a release
does. Decisions in [research.md](research.md), checks in [quickstart.md](quickstart.md).

| | |
| --- | --- |
| Language | GitHub Actions YAML, Bash |
| Dependencies | `actions/attest` v4.2.2 (already pinned in `docker.yml`); `aquasecurity/setup-trivy` v0.3.1 with Trivy v0.77.0; `cyclonedx/cyclonedx-php-composer` 7.0.0, installed for the run only; `gh` on the runner |
| Storage | None. Statements in GitHub's attestation store, inventories on the release |
| Testing | No PHPUnit applies. The build runs on every pull request; the proofs are checked by the release run itself, then by hand ([quickstart.md](quickstart.md)) |
| Constraints | Every action pinned by commit, the two tools by exact version; SC-006, two minutes more at most |
| Scope | Three workflow files, `package.json`, `bun.lock`, one documentation page in three locales |

## Constitution Check

| Principle | Status |
| --- | --- |
| I Actions, IV Laravel, V Localized, VII Stable core, IX Accessible, X API | Not concerned: no application code, screen or endpoint changes |
| II Simplicity | Pass. Two tools the user chose, no merge step, no script file; the job split is what FR-008 asks (R1) |
| III Tested | Deviation accepted by the maintainer on 2026-12-14, to be stated in the pull request: the `attest` and `publish` jobs ship without a test. The build and both inventories run on every pull request (R2) |
| VI Nothing changes | Pass. Today's release files keep their names and content (FR-007) |
| VIII Nothing disappears | Pass. A missing proof fails the run (FR-006) |
| XI Short record | Pass. No `data-model.md` and no `contracts/`: no data, and the file names are below |

## Release files

| File | Status |
| --- | --- |
| `monica-vX.tar.bz2`, `monica-assets-vX.tar.bz2`, each with `.sha512`, `.asc`, `.sha512.asc` | Unchanged |
| `monica-vX.php.cdx.json` | New: production PHP packages |
| `monica-vX.js.cdx.json` | New: JavaScript packages compiled into the assets |

## Files

```text
.github/workflows/package.yml   new, workflow_call, inputs version and ref, contents: read
                                the build steps of today's package job, minus GPG and upload
                                + PHP inventory (R4), JavaScript inventory (R5)
                                + one artifact holding archives, checksums and inventories
.github/workflows/release.yml   package: calls package.yml with the new version and its tag
                                attest: new, public only, id-token and attestations write (R7, R9)
                                publish: new, contents: write; verify, count, GPG, upload --clobber (R7, R10)
                                docker-workflow: needs publish
.github/workflows/static.yml    package: calls package.yml with no version (R2)
package.json, bun.lock          nine packages to dependencies (R6)
docs/portal/{en,fr_FR,nl_NL}/14-run-your-own-instance/3-install.md   “Check a release archive” (R11)
```

## Order of work

1. Move the nine packages, run `bun install`, build, and compare `public/build` with the build before.
2. Extract `package.yml` from the `package` job, unchanged in what it builds; call it from `release.yml`.
3. Add the two inventory steps and the single artifact to `package.yml`.
4. Call `package.yml` from `static.yml`; read the two inventories its pull request run produces and
   settle the three open checks of R4 and R5.
5. Add the `attest` job, then the `publish` job with verification, the count of two, GPG and upload;
   make `docker-workflow` wait for it.
6. Write the documentation section in English, then French and Dutch.
7. Definition of done; `reuse lint` for the new workflow file.

## Complexity Tracking

| Item | Why |
| --- | --- |
| No automated test of the attest and publish jobs | They only run when a release is cut. The run verifies its own proofs before uploading (FR-006), and [quickstart.md](quickstart.md) is run on the first release |
| A reusable workflow where one job stood | The build has to run without signing rights for a pull request (R1, R2) |
| Open checks left to the pull request run and the first release | Neither tool is installed locally; each has a named fallback in research (R4, R5, R7) |
