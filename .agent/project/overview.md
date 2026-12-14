# Project overview

**Status: Draft**

## Goal

Build a web-based point of sale (POS) system for small and medium restaurants and cafés in Cambodia, delivered through an automated CI/CD pipeline so every change is tested and deployable. Counter sales of packaged goods use the same checkout.

## Users

| User | Needs |
| --- | --- |
| Owner | See sales, profit, and stock across branches; manage staff |
| Manager | Run a branch: products, prices, stock, shifts, refunds |
| Cashier | Print bills, take cash or QR payment, sell takeaway at the counter, print receipts |
| Waiter | Seat guests, take orders at the table, send them to the kitchen |
| Kitchen staff | See tickets for their station, mark dishes ready |
| Stock keeper | Receive goods, count stock of tracked items (drinks, packaged goods), record adjustments |

## In scope (v1)

- Menu catalog with categories, variants (sizes), modifiers ("no ice", "extra egg"), kitchen stations, and prices in USD and KHR.
- Floor plan: dining areas and tables with live status.
- Orders: dine-in and takeaway, sent to the kitchen in rounds, kitchen tickets printed or shown on a kitchen display.
- Bill and checkout: discounts, service charge, tax, split payment (cash USD/KHR, KHQR/bank QR, card).
- Receipts: print (58/80 mm thermal) and digital.
- Inventory for tracked items: stock per branch, purchase receiving, adjustments, low-stock alerts.
- Cashier shifts: opening float, closing count, variance.
- Reports: daily sales, best sellers, stock value, shift summary.
- Users, roles, and permissions.
- Khmer and English interface.
- CI/CD: automated tests, builds, and deployment to staging and production.

## Out of scope (v1)

- Offline-first mode with background sync (planned for a later phase).
- Customer loyalty and membership.
- Recipe and ingredient-level stock.
- Reservations and QR self-ordering by guests.
- Accounting integration and e-invoicing.
- Native mobile apps.
- Online store or delivery integration.

## Success criteria

- A waiter enters a typical 5-item table order and sends it to the kitchen in under 30 seconds.
- Every item sent to the kitchen appears on the bill or as an approved void.
- Stock levels match sales and receiving with no manual correction.
- Every merge to `main` passes CI and deploys to staging automatically.
