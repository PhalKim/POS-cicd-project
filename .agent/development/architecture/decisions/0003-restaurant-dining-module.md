# 0003. Restaurant ordering in a Dining module

**Status:** Proposed
**Date:** 2026-12-14

## Context

The product now targets restaurants first. A restaurant sale does not start at the counter: a waiter opens an order on a table, adds dishes over the meal, sends them to the kitchen in rounds, and the guest pays at the end. The retail design (cart → sale in one request) has no place for an order that stays open for an hour, kitchen tickets, tables, or modifiers such as "no ice" or "extra egg".

## Decision

- Add a **Dining** module that owns dining areas, tables, kitchen stations, orders, order items, and kitchen tickets.
- **Catalog** gains modifier groups and modifiers, and each product gets a kitchen station.
- An order is the restaurant's long-lived "cart". Paying the bill runs `CompleteSaleAction` in **Sales** with the order's items, so receipts, payments, shifts, stock, and reports keep one code path for dine-in, takeaway, and counter sales.
- `sales.order_id` (nullable, unique) links a sale to the order it settled.
- The kitchen gets tickets through a print job or a kitchen display screen; both read the same `kitchen_tickets` rows. The first version polls the API; push updates (WebSockets) need a later ADR.
- Stock is tracked per variant only for items flagged `track_stock` (bottled drinks, packaged goods). Recipe and ingredient stock stays out of scope for v1.

## Alternatives considered

- **Model an open order as an unpaid sale**: mixes mutable order data with immutable financial records and breaks "sales are never edited".
- **A separate kitchen service**: too much operational cost for v1; the kitchen screen is another view on the same database.

## Consequences

- Business flow gains a service charge step (draft order: line subtotal → line discount → sale discount → service charge → tax → total); the team must confirm it.
- New roles: waiter and kitchen staff.
- The Sales module reads Dining orders through an action, so the module boundary rules in `project/flow/data-flow.md` still hold.
