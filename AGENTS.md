# Working on Monica

- Before proposing or specifying a feature, or writing marketing copy or documentation, read the [product strategy](docs/STRATEGY.md). If a request conflicts with it, cite the boundary, recommend declining the proposal as written and pause for a maintainer's decision. Never change the strategy to make a feature fit.
- For product proposals, identify the [primary audience](docs/STRATEGY.md#primary-audiences) and check [which needs fall outside Monica](docs/STRATEGY.md#who-we-do-not-primarily-build-for). Treat shared editing as a goal, not an existing permission.
- Check expected behaviour in the [product invariants](.specify/memory/constitution.md#product-invariants) and the [feature specifications](specs/) of the area, where the latest decision wins. Verify current behaviour before describing it in the [user guide](docs/portal/).
- Follow the [constitution](.specify/memory/constitution.md) for engineering constraints and the [project instructions](.claude/CLAUDE.md) for development conventions. Use the [rules index](.claude/rules/index.md) and the [skills](.claude/skills/) for the area you change.
- Before a commit or pull request, run the [definition of done](.claude/skills/definition-of-done/SKILL.md).
