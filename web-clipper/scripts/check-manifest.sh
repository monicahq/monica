#!/usr/bin/env bash
# SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
# SPDX-License-Identifier: AGPL-3.0-or-later

# Fails when a built manifest asks for more than FR-016 of specs/001-facebook-contact-capture allows.
# The optional patterns are wide because the browser needs them declared before the extension can ask
# for the one address the person configured.

set -euo pipefail

manifest="${1:?Usage: check-manifest.sh <path to manifest.json>}"

violations=$(jq -r '
  def beyond($allowed): (. // []) - $allowed | .[];

  (select(.manifest_version != 3) | "manifest_version must be 3"),
  (.permissions | beyond(["activeTab", "contextMenus", "identity", "storage"]) | "permission not allowed: \(.)"),
  (.optional_permissions | beyond([]) | "optional permission not allowed: \(.)"),
  (.host_permissions | beyond([]) | "site access at installation not allowed: \(.)"),
  (.optional_host_permissions | beyond(["https://*/*", "http://localhost/*", "http://127.0.0.1/*"]) | "optional site access not allowed: \(.)"),
  (select((.content_scripts // []) != []) | "content scripts are not allowed"),
  (select((.web_accessible_resources // []) != []) | "web accessible resources are not allowed")
' "$manifest")

if [ -n "$violations" ]; then
  printf '%s\n' "$violations" >&2
  exit 1
fi

echo "$manifest asks for nothing beyond the specification."
