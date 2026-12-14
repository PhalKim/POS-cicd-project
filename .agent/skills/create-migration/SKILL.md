---
name: create-migration
description: Create a database migration, model changes, factory, and seed data following project naming, rollback, and seeding rules. Use for any schema or seed change.
---

# Create migration

Follow `development/database/conventions.md`.

## Steps

1. **Check the schema doc.** Find the table in `development/database/schema.md`. Agree on new columns there first if the change is not in a spec.
2. **Generate.** `php artisan make:migration <create_x_table | add_y_to_x_table>`. One logical change per migration.
3. **Write `up()`.**
   - Money: `unsignedBigInteger('<name>_cents')` or `_khr`; signed only when negative values are valid (variance, stock movement quantity).
   - Foreign keys: `foreignId('x_id')->constrained()->restrictOnDelete()` unless cascading is clearly safe.
   - Add the indexes queries need (see "Indexes to keep" in the schema doc).
   - Enum-like values: `string` column plus a PHP enum cast.
4. **Write `down()`.** It must fully reverse `up()`. Test it: `php artisan migrate:rollback --step=1 && php artisan migrate`.
5. **Safe for live data.** If the table has production data:
   - Add columns as nullable or with a default.
   - Backfill in a separate migration or a queued job.
   - Make it non-nullable or drop old columns in a later release (expand → contract).
   - Never rename or drop a column the previous release still reads.
6. **Model and factory.** Update `$fillable` or `$guarded`, `casts()`, relations, and the factory so it produces valid rows.
7. **Seeding.** Roles and permissions go in `RolesAndPermissionsSeeder` (runs in production). Demo data goes in `DemoSeeder` only.
8. **Docs.** Update `database/schema.md` (table and ERD).

## Never

- Edit a migration that already ran on staging or production.
- Use `float`/`double` for money or `ENUM` column types.
- Seed demo data in production.
