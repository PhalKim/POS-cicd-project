# Feature: Table ordering and kitchen tickets

**Status:** Draft
**Owner:** TBD
**Phase:** 1. Core selling

## Goal

Let waiters take orders at the table, send them to the kitchen, and hand the bill to the cashier, so dishes reach the right table and nothing is missed on the bill.

## User stories

- As a waiter, I want to see which tables are free or occupied so that I can seat guests quickly.
- As a waiter, I want to add dishes with modifiers ("no ice", "less spicy") so that the kitchen cooks what the guest asked for.
- As a waiter, I want to send new items to the kitchen in rounds so that drinks arrive before main dishes.
- As kitchen staff, I want each station to get only its own tickets so that the bar does not see grill orders.
- As a cashier, I want to print the bill for a table and take payment so that the table is freed for the next guests.
- As a manager, I want removing an item that was already sent to the kitchen to need my approval so that food waste and theft stay visible.

## Business rules

1. An order is `dine_in` (needs a table) or `takeaway` (no table). A table has at most one open order.
2. Order number per branch per day: `{BRANCH_CODE}-{YYYYMMDD}-O{SEQ}`.
3. Items stay `pending` until the waiter sends them. Sending creates one kitchen ticket per kitchen station for the pending items and marks them `sent`.
4. A `pending` item can be changed or removed freely. A `sent` item can only be voided, with a reason and `order.void_item` approval (manager PIN).
5. Modifier prices add to the line price. Modifier groups enforce their minimum and maximum selections on the server.
6. Service charge (branch setting `service_charge_bp`, default 0) applies to dine-in orders after discounts and before tax.
7. Paying the bill creates a sale through `CompleteSaleAction` with the order's non-voided items, closes the order, and frees the table, all in one transaction.
8. An order can move to another free table (`order.transfer`); the move is audit logged.

## Screens and API

- Screens: Floor plan (tables by area, with status), Order screen (menu, modifiers, send to kitchen), Kitchen display, Bill and payment dialog. See `project/flow/user-flow.md`.
- Endpoints (planned): `GET /api/v1/dining-tables`, `POST /api/v1/orders`, `POST /api/v1/orders/{id}/items`, `POST /api/v1/orders/{id}/send`, `POST /api/v1/orders/{id}/items/{item}/void`, `POST /api/v1/orders/{id}/transfer`, `GET /api/v1/kitchen-tickets`, `PATCH /api/v1/kitchen-tickets/{id}`, `POST /api/v1/orders/{id}/pay`.
- Tables: `dining_areas`, `dining_tables`, `kitchen_stations`, `orders`, `order_items`, `order_item_modifiers`, `kitchen_tickets`, `modifier_groups`, `modifiers`; writes `sales` on payment.

## Permissions

`order.create`, `order.void_item`, `order.transfer`, `kitchen.view`, `kitchen.update`, `sale.create` (to pay), `table.manage` (to edit the floor plan).

## Acceptance criteria

- [ ] Given a free table, when a waiter opens an order for 4 guests, then the table shows as occupied with that order.
- [ ] Given a table with an open order, when another order is opened on it, then the API returns 409 `table_occupied`.
- [ ] Given pending items for the grill and the bar, when the waiter sends the order, then one ticket is created for each station and both items become `sent`.
- [ ] Given a coffee at 2.00 USD with modifier "extra shot" at 0.50 USD, qty 2, then the line total is 5.00 USD.
- [ ] Given a sent item, when a waiter without `order.void_item` voids it, then the API returns 403; with manager approval it is voided with the reason and approver recorded.
- [ ] Given a dine-in order with a subtotal of 20.00 USD, service charge 5% and VAT 10%, then the bill is 20.00 + 1.00 service + 2.10 VAT = 23.10 USD.
- [ ] Given a bill paid in full, then one sale links to the order, the order is `paid`, and the table is free.

## Edge cases

- Kitchen printer offline: the ticket stays on the kitchen display and the waiter sees a "not printed" warning.
- Two waiters add items to the same order at once: both items are saved; sending is idempotent per item.
- Guest leaves without paying: a manager cancels the order with a reason; sent items stay recorded as waste.
- Network failure on send: the request carries an idempotency key, so a retry never creates duplicate tickets.

## Out of scope

- Split bill by seat or equal parts (phase 2).
- Reservations, QR self-ordering, and delivery platforms.
- Recipe and ingredient stock.

## Open questions

- Does service charge apply to takeaway? (Draft: no.)
- Is VAT charged on the service charge? (Draft: yes.)
- Do kitchens use printers, screens, or both in the first shops?
