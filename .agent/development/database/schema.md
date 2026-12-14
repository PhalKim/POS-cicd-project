# Database schema

**Status: Draft.** Every table also has `id` (bigint), `created_at`, and `updated_at` unless noted. Money columns are integers in minor units.

## ERD

```
branches 1─* branch_user *─1 users *─* roles *─* permissions
branches 1─* exchange_rates
categories 1─* products 1─* product_variants
branches 1─* stocks *─1 product_variants
branches 1─* stock_movements *─1 product_variants
suppliers 1─* purchase_receipts 1─* purchase_receipt_items *─1 product_variants
branches 1─* shifts *─1 users
shifts 1─* sales 1─* sale_items *─1 product_variants
sales 1─* payments
sales 1─* refunds 1─* refund_items *─1 sale_items
users 1─* audit_logs
```

## Tables

### Settings and auth

| Table | Key columns |
| --- | --- |
| `branches` | `code` (unique), `name`, `address`, `tax_rate_bp` (basis points), `cashier_discount_limit_bp`, `shift_variance_tolerance_cents`, `allow_negative_stock`, `receipt_header`, `receipt_footer` |
| `exchange_rates` | `branch_id`, `effective_date`, `khr_per_usd` · unique (`branch_id`, `effective_date`) |
| `users` | `name`, `email` (unique, nullable), `password`, `pin_hash` (nullable), `locale` (`en`/`km`), `is_active` |
| `branch_user` | `branch_id`, `user_id` · no timestamps |
| `roles`, `permissions`, pivots | Managed by `spatie/laravel-permission` |
| `audit_logs` | `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values` (json), `new_values` (json), `reason` |

### Catalog

| Table | Key columns |
| --- | --- |
| `categories` | `name_en`, `name_km`, `parent_id` (nullable), `sort_order` |
| `products` | `category_id`, `name_en`, `name_km`, `is_active`, `deleted_at` |
| `product_variants` | `product_id`, `sku` (unique), `barcode` (unique, nullable), `name_en`, `name_km`, `price_cents`, `cost_cents`, `reorder_level`, `is_active`, `deleted_at` |

### Inventory

| Table | Key columns |
| --- | --- |
| `stocks` | `branch_id`, `product_variant_id`, `quantity` · unique (`branch_id`, `product_variant_id`) |
| `stock_movements` | `branch_id`, `product_variant_id`, `type` (enum), `quantity` (signed), `reference_type`, `reference_id`, `user_id`, `note` |
| `suppliers` | `name`, `phone`, `address` |
| `purchase_receipts` | `branch_id`, `supplier_id`, `number`, `received_at`, `user_id`, `total_cost_cents` |
| `purchase_receipt_items` | `purchase_receipt_id`, `product_variant_id`, `quantity`, `unit_cost_cents` |

### Sales

| Table | Key columns |
| --- | --- |
| `shifts` | `branch_id`, `user_id`, `status` (`open`/`pending_approval`/`closed`), `opened_at`, `closed_at`, `opening_float_cents`, `opening_float_khr`, `counted_cents`, `counted_khr`, `variance_cents`, `approved_by` |
| `sales` | `branch_id`, `shift_id`, `user_id`, `receipt_number` (unique), `idempotency_key` (unique), `status` (`completed`/`voided`), `subtotal_cents`, `discount_cents`, `tax_cents`, `total_cents`, `khr_per_usd`, `total_khr`, `voided_by`, `void_reason` |
| `sale_items` | `sale_id`, `product_variant_id`, `name_snapshot`, `quantity`, `unit_price_cents`, `discount_cents`, `line_total_cents` |
| `payments` | `sale_id`, `method` (enum), `amount_cents`, `amount_khr`, `reference`, `confirmed_via` |
| `refunds` | `sale_id`, `user_id`, `approved_by`, `reason`, `total_cents` |
| `refund_items` | `refund_id`, `sale_item_id`, `quantity`, `restock` (bool) |

## Indexes to keep

- `sales (branch_id, created_at)` for daily reports.
- `stock_movements (branch_id, product_variant_id, created_at)` for movement history.
- `product_variants (barcode)` for scanning.
