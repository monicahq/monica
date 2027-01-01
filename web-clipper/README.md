<!--
SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Monica Web Clipper

> Temporary: this folder will become the repository `monicahq/web-clipper`. See [EXTRACTION.md](EXTRACTION.md).

A browser extension for Chrome and Firefox that saves what you select on a social profile to a contact in [Monica](https://github.com/monicahq/monica), on the hosted version or on your own instance. Facebook comes first.

**There is nothing to install yet.** The first version has its [specification](specs/001-facebook-contact-capture/spec.md), which also lists the changes wanted in Monica, its [plan](specs/001-facebook-contact-capture/plan.md) and its [tasks](specs/001-facebook-contact-capture/tasks.md). No code is written.

## What it will never do

It reads only the text you select or type, when you ask. It does not scrape profiles, run in the background, send telemetry or use a server of its own: your data goes from your browser to your Monica.

## Continuous integration

The jobs for the extension start with the first `package.json`, which must declare `packageManager` (Bun) and these scripts:

| Script | Does |
| --- | --- |
| `format:check`, `lint`, `typecheck` | Static checks |
| `test:coverage` | The test suite |
| `build:chrome`, `build:firefox` | Writes the unpacked extension to `dist/chrome` or `dist/firefox` |
| `lint:firefox` | Mozilla's `web-ext lint` on `dist/firefox` |

Each built manifest then goes through [scripts/check-manifest.sh](scripts/check-manifest.sh), which fails on any permission the specification does not allow.

## Contributing

Pull request titles read `type(scope): sentence`. The scopes are `core`, `api`, `adapters`, `i18n`, `docs`, `tests`, `deps`, `build` and `ci`. A capability missing from Monica's API is added to Monica first, never worked around here.

Report a vulnerability to security@monicahq.com, not in an issue.

## Licence

Copyright © 2016-2027 Monica Team and contributors. [AGPL-3.0-or-later](https://www.gnu.org/licenses/agpl-3.0.html), like Monica. Spec Kit files are MIT.
