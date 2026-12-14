# Data flow

**Status: Draft**

## Modules

| Module | Owns | Reads from |
| --- | --- | --- |
| Auth | users, roles, permissions, branch membership | — |
| Catalog | categories, products, variants, prices, modifier groups, modifiers | — |
| Dining | dining areas, tables, kitchen stations, orders, order items, kitchen tickets | Catalog, Settings |
| Inventory | stock levels, stock movements, suppliers, purchase receipts | Catalog |
| Sales | shifts, sales, sale items, payments, refunds | Catalog, Dining, Inventory, Settings |
| Reporting | read-only queries and exports | Sales, Inventory, Catalog |
| Settings | branches, exchange rates, tax, receipt templates | — |

## Table order to kitchen

```
Vue order screen
  → POST /api/v1/orders/{id}/items   (variant, qty, modifiers, note)
  → POST /api/v1/orders/{id}/send    (Idempotency-Key)
  → SendOrderToKitchenAction (DB transaction)
       ├─ group pending items by kitchen station
       ├─ write kitchen_tickets, mark items sent
       └─ dispatch OrderSentToKitchen event
OrderSentToKitchen listeners (queued):
  → print ticket at the station printer
Kitchen display polls GET /api/v1/kitchen-tickets
```

Paying a bill (`POST /api/v1/orders/{id}/pay`) calls the Sales module's `CompleteSaleAction` with the order's items, then closes the order and frees the table in the same transaction.

## Checkout

```
Vue POS screen
  → POST /api/v1/sales  (cart items, discounts, payments)
  → SaleController → StoreSaleRequest (validation)
  → CompleteSaleAction (DB transaction)
       ├─ write sales, sale_items, payments
       ├─ Inventory: write stock_movements, update stock
       └─ dispatch SaleCompleted event
  → SaleResource (JSON) → POS shows receipt
SaleCompleted listeners (queued):
  → print / email receipt
  → check low stock → notify manager
```

## Rules

- Modules talk through actions, services, and events, not by writing each other's tables.
- Reporting never writes data.
- Money moves as integer minor units (USD cents, KHR riel) between layers.
