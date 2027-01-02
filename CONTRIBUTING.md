# Contributing to Monica

Thank you for helping. You don't need to write code: answering a question or improving the guide counts too. Everyone taking part follows the [code of conduct](CODE_OF_CONDUCT.md).

## Ask, report or suggest

| I want to… | Go here |
| --- | --- |
| Ask a question or get help with an installation | [Discussions](https://github.com/monicahq/monica/discussions) |
| Report a bug or suggest a feature | [New issue](https://github.com/monicahq/monica/issues/new/choose) |
| Report a security problem | [Security policy](SECURITY.md). Never open a public issue for it. |

## Before you build a feature

Read [what belongs in Monica](docs/STRATEGY.md#how-we-make-product-decisions) and [where we draw the line](docs/STRATEGY.md#where-we-draw-the-line). Then open an issue before you write the code. A useful idea can still fall outside what Monica is for, and it is better to learn that before spending a weekend on it.

You can send a bug fix directly.

## Make a change

1. [Set up Monica on your machine](docs/contributing/developer-setup.md).
2. Read the [project conventions](.claude/CLAUDE.md) and the [rules](.claude/rules/index.md) for the area you change. They apply to people as well as coding agents.
3. Make your change, with a test when it changes what Monica does.
4. Run `composer test`. It checks the code style, runs the static analysis and runs the tests. The setup guide explains how to [run one check at a time](docs/contributing/developer-setup.md#check-a-change-before-you-commit-it).

To improve the user guide, edit the [guide sources](docs/portal/) and follow the [writing conventions](.claude/skills/writer/SKILL.md).

## Open a pull request

- Keep each pull request to one subject.
- Write the title as `type(scope): sentence`, for example `fix(reminders): fix reminders appearing on the wrong day`. The [pull request guide](.claude/skills/pull-requests/SKILL.md) lists the scopes and explains how to write the description.
- Add a screenshot when your change affects a screen.
- Sign the contributor licence agreement when the bot asks you to on your pull request.

If you use a coding agent, point it to the [agent instructions](AGENTS.md). You remain responsible for what you send, so read and test it first.
