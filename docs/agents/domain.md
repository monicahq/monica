<!--
SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Domain Docs

This repository keeps its domain language and its decisions in places that already exist. There is no root `GLOSSARY.md` and no `docs/adr/`, and none should be created: a second home for a term or a decision is how the two drift apart.

- **The glossary**: the section "The glossary" in `.claude/rules/translations.md`. It names the product nouns (vault, contact, template, field, possession type, and so on) and how each is said in every locale.
- **The strategy**: [Monica's product strategy](../STRATEGY.md) decides which problems belong in Monica and [who we build for](../STRATEGY.md#who-we-build-for). It takes precedence over feature specifications and the constitution on product direction. Apply the [current access rules](../../.specify/memory/constitution.md#current-account-and-sharing-rules) when describing what people can share today.
- **The product**: the [product invariants](../../.specify/memory/constitution.md#product-invariants) hold the rules every feature obeys. The [feature specifications](../../specs/) define the expected behaviour of each feature, and the latest decision wins.
- **The engineering principles**: the [constitution](../../.specify/memory/constitution.md) sets constraints such as WCAG 2.2 AA and data portability.
- **The decisions**: `specs/NNN-<name>/`, one folder per feature, holding the spec, the plan and the research with its reasoning. Read the specs that touch the area you are about to work in (`ls specs`, then `grep -ril '<term>' specs`).
- **The rules**: `.claude/CLAUDE.md` and `.claude/rules/`, which win over any skill default.

## Consumer rules

When your output names a domain concept (an issue title, a refactor proposal, a hypothesis, a test name), use the term as the glossary spells it. Do not drift to a synonym. ASD-STE100 applies: one word for one meaning.

If the concept you need is not in the glossary, either you are inventing language the project does not use (reconsider), or there is a real gap. A gap in a product noun is closed by adding a row to the glossary in `.claude/rules/translations.md`, never by creating `GLOSSARY.md`.

If your output contradicts the strategy, a spec or the constitution, say so explicitly rather than silently overriding it:

> _Contradicts specs/068-laravel-pennant-feature-flags (flags never read the plan), but worth reopening because…_

Record a feature decision in its specification through the Spec Kit workflow. A change in product direction follows [strategy governance](../STRATEGY.md#governance).
