# Test cases

**Status: Draft.** Key cases per feature. Add rows when a feature spec gains acceptance criteria. IDs are stable; never reuse one.

## Sales checkout

| ID | Level | Case | Expected |
| --- | --- | --- | --- |
| SALE-001 | Feature | Cashier with open shift posts a valid sale | 201; sale, items, payments, stock movements saved; stock decreased |
| SALE-002 | Feature | Cashier without open shift posts a sale | 422 `no_open_shift` |
| SALE-003 | Feature | Client sends wrong total | Server ignores client total and saves recalculated total |
| SALE-004 | Unit | 12.50 USD at 4,100 KHR/USD | 51,300 KHR (rounded from 51,250); covered in `tests/Unit/Support/Money/MoneyTest.php` |
| SALE-005 | Unit | Pay 20,000 KHR + 8.00 USD for 12.50 USD at 4,100 | Change 0.38 USD or 1,500 KHR; covered in `tests/Unit/Support/Money/MoneyTest.php` |
| SALE-006 | Feature | Paid amount below total | 422 `insufficient_payment`; nothing saved |
| SALE-012 | Unit | Pay exactly 0.50 USD for 0.50 USD at 4,100 (KHR total rounds up to 2,100) | Paid; change 0 USD and 0 KHR |
| SALE-013 | Unit | Pay the shown 49,200 KHR for 12.01 USD at 4,100 (exact 49,241) | Paid; change 0 USD and 0 KHR |
| SALE-007 | Feature | Same `Idempotency-Key` sent twice with same body | One sale; second call returns the first sale |
| SALE-008 | Feature | Discount above cashier limit without manager approval | 422 `discount_requires_approval` |
| SALE-009 | Feature | Out-of-stock item, negative stock off | 422 `insufficient_stock`; nothing saved |
| SALE-010 | Feature | Cashier from branch A posts sale with branch B variant stock | 404 |
| SALE-011 | E2E | Scan 3 items, pay cash KHR, print receipt | Receipt shows items, totals in USD and KHR, change |

## Table ordering

| ID | Level | Case | Expected |
| --- | --- | --- | --- |
| ORDER-001 | Feature | Open an order on a table that already has an open order | 409 `table_occupied` |
| ORDER-002 | Feature | Send pending items for two stations | One kitchen ticket per station; items `sent` |
| ORDER-003 | Unit | Coffee 2.00 + extra shot 0.50, qty 2 | Line total 5.00 USD |
| ORDER-004 | Feature | Waiter voids a sent item without approval | 403 |
| ORDER-005 | Unit | Dine-in subtotal 20.00, service 5%, VAT 10% | 1.00 service, 2.10 VAT, total 23.10 USD |
| ORDER-006 | Feature | Pay a bill in full | Sale linked to order; order `paid`; table free |

## System

| ID | Level | Case | Expected |
| --- | --- | --- | --- |
| HEALTH-001 | Feature | Database and cache reachable | 200 `{"status":"ok"}` with release and checks |
| HEALTH-002 | Feature | Database unreachable | 503, `checks.database` = `fail` |
| I18N-001 | Unit (Vitest) | Switch language to English | Locale, saved choice, and `<html lang>` change |

## Shifts

| ID | Level | Case | Expected |
| --- | --- | --- | --- |
| SHIFT-001 | Feature | Open shift when one is already open | 409 `shift_already_open` |
| SHIFT-002 | Unit | Float 20.00, cash sales 100.00, cash refunds 5.00, counted 114.00 | Expected 115.00, variance −1.00 |
| SHIFT-003 | Feature | Variance beyond tolerance closed by cashier | Shift closed with status `pending_approval` |

## Void and refund

| ID | Level | Case | Expected |
| --- | --- | --- | --- |
| VOID-001 | Feature | Manager voids sale in open shift | Status `voided`; stock restored; audit log row |
| VOID-002 | Feature | Cashier tries to void | 403 |
| REFUND-001 | Feature | Refund 1 of 3 items with restock | Refund saved; stock +1; sale stays `completed` |
