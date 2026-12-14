# Data flow

**Status: Draft**

## Modules

| Module | Owns | Reads from |
| --- | --- | --- |
| Auth | users, roles, permissions, branch membership | — |
| Catalog | categories, products, variants, prices | — |
| Inventory | stock levels, stock movements, suppliers, purchase receipts | Catalog |
| Sales | shifts, sales, sale items, payments, refunds | Catalog, Inventory, Settings |
| Reporting | read-only queries and exports | Sales, Inventory, Catalog |
| Settings | branches, exchange rates, tax, receipt templates | — |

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
