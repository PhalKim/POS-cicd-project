# Database conventions

## Naming

- Tables: plural `snake_case` (`sale_items`). Pivot tables: singular names in alphabetical order (`branch_user`).
- Columns: `snake_case`. Foreign keys: `<singular_table>_id`. Booleans: `is_`, `has_`, or `allow_` prefix.
- Money: integer columns with a unit suffix: `_cents` for USD, `_khr` for riel. Never `float` or `double`.
- Rates and percentages: integer basis points with `_bp` suffix (10% = 1000).
- Enums: `string` columns backed by PHP enums, not MySQL `ENUM`.
- Timestamps: always UTC in the database; convert to `Asia/Phnom_Penh` for display.

## Migrations

- One migration per change. Name it with what it does: `create_sales_table`, `add_reorder_level_to_product_variants_table`.
- Every migration has a working `down()` method.
- Never edit a migration that has run on staging or production; add a new one.
- Add foreign keys with `constrained()` and choose `cascadeOnDelete()` or `restrictOnDelete()` on purpose. Sales, payments, and stock movements always restrict.
- Large table changes run in a maintenance window or use online-safe steps (add nullable column → backfill → enforce).

## Seeding

- `DatabaseSeeder` creates roles, permissions, one branch, and one user per role for local development.
- `DemoSeeder` adds a sample catalog (about 50 products with Khmer and English names) and a week of sales.
- Production runs only `RolesAndPermissionsSeeder`. Never seed demo data in production.
- Factories exist for every model and produce valid data by default.
