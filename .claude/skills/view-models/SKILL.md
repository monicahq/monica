---
name: view-models
description: Conventions for view models. Use when creating or modifying a class in app/ViewModels.
---

# View models

`CLAUDE.md` already says where they live and what they may hold. In addition:

- Named after the screen with the `ViewModel` suffix: the contacts of a vault are `Vaults/ContactsViewModel`. Skip it only when the screen shows almost nothing.
- Model on `Vaults/ContactsViewModel`: promoted `private readonly` constructor properties, each public method returning one thing the view prints.
- The controller builds it and passes it as `viewModel` (`App\Vaults\ContactController`).
- A rich page delegates its blocks to small objects next to it (`MarketplaceViewModel::statistics()` returns `MarketplaceStatistics`); the controller only knows the main view model.
- Dates follow "Dates and time zones" in `.claude/rules/code-style.md`. A block that needs today receives it from the view model (`today: CarbonImmutable::now($this->user->timezone)->startOfDay()`), it never asks the clock itself (`RelationshipsBlock`).
- Queries follow `.claude/rules/queries.md`.
