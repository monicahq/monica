<!--
SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Move the web clipper to its own repository

The extension lives here until `monicahq/web-clipper` exists. Nothing in Monica depends on this folder.

## While it is here

- The CI is `.github/workflows/web-clipper.yml` at the root of Monica, because GitHub runs workflows from there only. It runs when this folder changes.
- The files in `web-clipper/.github` do nothing yet. They start to run in the new repository.
- Spec Kit is Monica's. Name the feature before a command: `export SPECIFY_FEATURE_DIRECTORY=web-clipper/specs/001-facebook-contact-capture`.

## Move it

You need `git`, `jq`, and a full clone of Monica on an up to date `main`.

1. [Create `monicahq/web-clipper`](https://github.com/new?owner=monicahq&name=web-clipper&visibility=public), public and empty: no README, no licence, no `.gitignore`.
2. From the root of Monica, build the repository beside it:

   ```sh
   web-clipper/scripts/extract-repository.sh ../web-clipper
   ```

   The script keeps the history of this folder, adds the licence and Spec Kit, turns the workflow into `.github/workflows/ci.yml`, and commits. It pushes nothing.
3. Read the result, then push it:

   ```sh
   cd ../web-clipper
   git remote add origin https://github.com/monicahq/web-clipper.git
   git push --set-upstream origin main
   ```
4. When the workflows are green, protect `main` in the repository settings. Require `Required checks`, `Licensing (REUSE)`, `Workflows`, `Validate PR title` and `Analyze (actions)`.
5. Run `/speckit-constitution` in the new repository. Monica's constitution is not copied.
6. Once the extension has dependencies, add the `bun` ecosystem to `.github/dependabot.yml`.

## Clean up Monica

In one pull request, once the new repository is pushed:

- delete `web-clipper/` and `.github/workflows/web-clipper.yml`;
- remove `/web-clipper` from `.gitattributes` and `.dockerignore`;
- remove the `web-clipper/` entry from `.specify/memory/constitution.md`.
