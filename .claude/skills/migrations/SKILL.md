---
name: migrations
description: Use when changing the database schema, which always means writing a new migration, never editing one already in `main`.
---

# Migrations

## Rules

- Generate with `php artisan make:migration <name> --no-interaction`, then rename the file to the next free sequential prefix (suffix counting up from `000000`), since the repository sequences by hand.
- One table per migration. Two new tables in one change where one references the other: name the files so the referenced one runs first. Otherwise add the column later with `Schema::table()` and `->after('...')`, as `create_section_versions_table` adds `published_version_id` to `sections`.
- Every field gets `->comment('...')` saying what it is for.
- Timestamps in every table unless stated otherwise.
- Never edit or rename a migration already in `main`, not even a comment (the licence notice is the one exception). Every schema change is a new migration; nobody runs `migrate:fresh`.
- New column: `add_<column>_to_<table>_table` with `Schema::table()`, followed by a `backfill_<what>` migration when existing rows need a value. Replacing a column takes three migrations: add it nullable, backfill, then make it required and drop the old one.
- A backfill uses `DB::table()`, never a model (models change, the migration must not), unless re-saving the model is the point (`backfill_contact_match_keys`).
- A job queued from a migration is delayed and safe to run twice: `SupplyAnimalTemplate::dispatch(user: $user)->onQueue('low')->delay(now()->addMinutes(5))`. Without the delay, workers still on the previous code fail on the new job class for good (`backfill_supplied_animal_template`, 2026-11-20). The queue refuses delays over fifteen minutes.

## Indexes

A foreign key is not an index: MySQL adds one with `constrained()`, SQLite and PostgreSQL do not. Nothing is indexed unless the migration says so.

- A column a query filters, joins or deletes on gets `->index()`, with or without a foreign key: `contact_a_id`, a `related_*_id`, a morph pair. A cascading delete reads every column pointing at the deleted row, so deleting a contact was slow until each of them had one (`add_indexes_read_when_a_contact_is_deleted`).
- A composite index serves a column only when that column comes first in it. `['vault_id', 'contact_a_id', ...]` does nothing for a query on `contact_a_id` alone.
- A query filtering on one column and ordering or ranging on another gets one composite index, the equality column first: `$table->index(['notifications_created_at', 'scheduled_for'], 'reminder_occurrences_delivery_index')`.
- An index added to an existing table is its own migration, `add_<what>_index_to_<table>_table`, with `Schema::table()`.
- When writing a new query on a large table (`field_values`, `contacts`, `reminder_occurrences`, `relationships`), check the `where` columns against the table's indexes before finishing.

## Foreign keys

- `$table->foreignIdFor(Model::class)` then `->constrained()`, on one line. Never `foreign()`, `foreignId()`, `foreignUuid()`, or a separately constrained `unsignedBigInteger()`.
- Pass the column name only when it differs from the default: `foreignIdFor(User::class, 'created_by_user_id')`. A uuid key model gives a uuid column on its own (`Laravel\Passport\Client`).
- Column modifiers (`nullable()`, `unique()`, `index()`, `after()`, `comment()`) before `constrained()`, the delete action after: after `constrained()` a modifier no longer reaches the column.
- `constrained()` takes no table or column. `indexName:` only when the generated name reaches 64 characters (`marketplace_installations`).
- A column with deliberately no foreign key stays `unsignedBigInteger()` and its comment says why: a morph, or a record the row must outlive (`kept_contact_id` on `contact_merges`).

```php
$table->foreignIdFor(User::class)->nullable()->comment('user who performed the action')->constrained()->nullOnDelete();
$table->foreignIdFor(User::class, 'created_by_user_id')->comment('user who wrote it')->constrained()->cascadeOnDelete();
```
