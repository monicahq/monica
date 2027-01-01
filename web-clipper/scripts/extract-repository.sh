#!/usr/bin/env bash
# SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
# SPDX-License-Identifier: AGPL-3.0-or-later

# Builds the future monicahq/web-clipper repository in a new directory, with the history of this
# folder. It changes nothing in Monica and pushes nothing.

set -euo pipefail

target="${1:?Usage: web-clipper/scripts/extract-repository.sh <new directory>}"
monica=$(git -C "$(dirname "$0")" rev-parse --show-toplevel)

if [ -e "$target" ]; then
  echo "$target already exists." >&2
  exit 1
fi

if [ "$(git -C "$monica" rev-parse --is-shallow-repository)" = true ]; then
  echo "This clone is shallow. Run git fetch --unshallow first." >&2
  exit 1
fi

if [ -n "$(git -C "$monica" status --porcelain -- web-clipper .github/workflows/web-clipper.yml)" ]; then
  echo "Commit the changes of the web clipper first." >&2
  exit 1
fi

# The history is rewritten in a temporary clone, so Monica's own is never touched.
temporary=$(mktemp -d)
trap 'rm -rf "$temporary"' EXIT
git clone --quiet --single-branch --no-tags "$monica" "$temporary/monica"
FILTER_BRANCH_SQUELCH_WARNING=1 git -C "$temporary/monica" filter-branch --subdirectory-filter web-clipper -- HEAD > /dev/null

git init --quiet --initial-branch=main "$target"
git -C "$target" pull --quiet "$temporary/monica" HEAD

# git archive would leave these folders out: .gitattributes excludes them from Monica's archives.
(
  cd "$monica"
  git ls-files -z -- \
    LICENSE.md LICENSES/AGPL-3.0-or-later.txt LICENSES/MIT.txt \
    .specify ':!.specify/memory' '.claude/skills/speckit-*' | xargs -0 tar -c
) | tar -x -C "$target"
jq 'del(.enabledPlugins)' "$monica/.claude/settings.json" > "$target/.claude/settings.json"

strategy=https://github.com/monicahq/monica/blob/main/docs/STRATEGY.md
sed -i.bak \
  -e "s#Read docs/STRATEGY.md first#Read $strategy first#" \
  -e "s#\.\./\.\./docs/STRATEGY\.md#$strategy#g" \
  "$target/.specify/templates/spec-template.md"

# The workflow loses what ties it to a folder of Monica.
sed \
  -e 's/^name: Web clipper$/name: CI/' \
  -e '/^    paths: \[web-clipper/d' \
  -e '/^defaults:$/,/^$/d' \
  -e '/^        working-directory: \.$/d' \
  -e 's#web-clipper/##g' \
  "$monica/.github/workflows/web-clipper.yml" > "$target/.github/workflows/ci.yml"

sed -i.bak -e '/^> Temporary:/,/^$/d' "$target/README.md"
find "$target" -name '*.bak' -delete
rm "$target/EXTRACTION.md" "$target/scripts/extract-repository.sh"

git -C "$target" add --all
git -C "$target" commit --quiet --message "chore(build): set up the repository"

echo "The repository is ready in $target. Continue with step 3 of web-clipper/EXTRACTION.md."
