---
name: models
description: Create or change an Eloquent model with its migration and factory. Use when adding a model or changing one's fields, casts or relationships.
---

# Models

## Migration

Read the existing migration, if any. A missing field is a new migration per the [migrations skill](../migrations/SKILL.md).

## Model

- In `app/Models/`, extending `Model`. No `protected $table`.
- Class docblock with every column as `@property`, `id` and timestamps included.
- `HasFactory` with `/** @use HasFactory<XFactory> */`.
- Constants right after the traits, before the casts.
- Casts in `protected function casts(): array`: sensitive strings `encrypted`, then `boolean`, `integer`, `datetime`.
- `account()` on every tenant model, `vault()` too when it lives in a vault.
- Relationships grouped first, typed, with a short docblock and the generic (`@return BelongsTo<Vault, $this>`). Every accessor and method gets a short docblock too.
- Computed values through `Attribute::make()`, documented `@return Attribute<string, never>`.
- A translatable default value is stored as `<field>` and `<field>_translation_key`, falling back to `__()` on the key when the value is null.
- No business logic: that is an Action.
- Reached through a URL: `#[RouteKey('uuid')]` and `ResolvesModelInAccount` or `ResolvesModelInVault`, so another account's record is not found rather than forbidden.

## Factory

In `database/factories/`, `@extends Factory<Model>`, `protected $model`, fake data in `definition(): array`, related models through their factories (`Vault::factory()`).

## Querying and writing

Always `Model::query()->...`, never a static call such as `Model::firstWhere()`.

Fillable fields go through `create([...])` or `fill([...])`, never `forceFill()`. `forceFill()` only for a field that must stay unfillable (an imported timestamp, a package's column), named explicitly, never with request data:

```php
$note->forceFill(['created_at' => $createdAt])->saveQuietly();
```
