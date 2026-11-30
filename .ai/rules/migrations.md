---
paths:
    - 'database/migrations/**'
---

# Migrations

## No database default values in migrations

Never use `->default(...)` on a column. Set the value explicitly in application code wherever the record is created (actions, factories, seeders). Do not replace the database default with a model `$attributes` default either.

## Add columns to the table's existing migration, not a new file

When a table needs a new column, edit the migration that creates that table instead of adding an `add_x_to_y_table` migration, so the migrations folder stays small, and run `migrate:fresh --seed`. This holds while the app has no deployed database; once one exists, ask before editing an already-run migration.

## One migration file per table, holding the whole table

Each migration file creates exactly one table and contains everything about it (all columns, indexes, foreign keys), named `create_<table>_table`. Never put several `Schema::create` calls in one file, and never split a table across files. This also applies to framework and package tables (cache, jobs, failed jobs): fold what installers publish into this layout.

## Framework-owned tables keep the defaults Laravel ships

The "no database default values" rule applies to the application's own columns. Tables written by Laravel itself keep what the framework ships, e.g. `failed_jobs.failed_at` keeps `->useCurrent()`.

## Migrations are forward-only: no down() method

Migrations only define `up()`. Never write a `down()` method, and delete the one that `make:migration` or a package installer generates.

## Foreign keys only constrain; never cascade or set behaviour in a migration

Declare a foreign key as `$table->foreignIdFor(Property::class)->constrained();` (add `->unique()` or `->nullable()` before `constrained()` when needed), never `foreignId('property_id')`.
Never use `cascadeOnDelete()`, `cascadeOnUpdate()`, `nullOnDelete()`, `restrictOnDelete()`, `onDelete(...)` or `onUpdate(...)`. A migration describes structure; it never decides behaviour.
What happens to related records when a parent is deleted is written in application code, explicitly and in a transaction (see `App\Actions\DestroyProperty`), so the database refuses a delete that forgot them.
