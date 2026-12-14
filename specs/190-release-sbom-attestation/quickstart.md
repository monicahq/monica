# Quickstart: Release SBOM and attestation

## Before a release: the pull request run

Open the `package` job of the Static analysis run and download its artifact.

| Check | Expected |
| --- | --- |
| The artifact's files | Two archives, two checksums, `*.php.cdx.json`, `*.js.cdx.json` |
| `jq '.components \| length' *.php.cdx.json` | The number of `packages` in `composer.lock`, none from `packages-dev` |
| `jq -r '.components[].name' *.js.cdx.json` | The nine packages of R6 and what they depend on; no `vite`, no `concurrently` |
| `jq '[.components[] \| select(.licenses == null)] \| length' *.cdx.json` | 0 in both (FR-004) |
| The job's permissions in the log | `contents: read` only |
| `public/build` before and after the move of R6 | The same files |

## After the first release

```bash
gh release download vX --repo monicahq/monica --dir check
```

```bash
gh attestation verify check/monica-vX.tar.bz2 --repo monicahq/monica
```

```bash
gh attestation verify check/monica-assets-vX.tar.bz2 --repo monicahq/monica
```

```bash
gh attestation verify check/monica-vX.tar.bz2 --repo monicahq/monica --predicate-type https://cyclonedx.org/bom --format json --jq length
```

| Check | Expected |
| --- | --- |
| The first two commands | Pass, naming `monicahq/monica`, `release.yml` and the tagged commit (SC-001) |
| The third command | `2`, or more after a re-run of `attest` |
| One byte appended to a copy of an archive, then verified | Fails (SC-004) |
| The release page | Today's eight files and the two inventories, one of each (FR-007, FR-009) |
| The run's duration against the previous release | Two minutes more at most (SC-006) |
| The `attest` job's permissions | `id-token: write`, `attestations: write`, nothing on `contents` beyond read |
| A re-run of the `publish` job | Completes, and the release still holds one of each file |
| A re-run of the `attest` job, then of `publish` | Both complete (FR-009) |

## The documentation

Follow “Check a release archive” on the install page from a machine that has never verified a release:
one command per archive, under two minutes (SC-002).
