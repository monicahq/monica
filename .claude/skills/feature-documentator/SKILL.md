---
name: feature-documentator
description: Create and maintain a single Markdown file that contains a chronological list of every feature and improvement implemented during development. Use after every feature.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Skill: Feature Bullet List

Maintain `docs/FEATURES.md`, the chronological list of every feature and improvement implemented during development.

Rules:

* Add one bullet point for every meaningful change.
* Keep each bullet point to a single concise sentence.
* Do not group multiple changes into one bullet.
* Do not explain implementation details.
* Do not write paragraphs or sub-bullets.
* Use clear, user-facing descriptions whenever possible.
* Append new entries to the end of the list in chronological order.
* Indicate the location of the feature in the app before the description, if applicable (e.g., "Dashboard: Added user authentication").

Example:

* Auth: Added user authentication.
* Auth: Added password reset.
* Settings/account/logs: Added ability to view user logs.
