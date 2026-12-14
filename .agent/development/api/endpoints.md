# API endpoints

**Status: Draft.** Planned endpoints for phases 1 and 2. Update this file in the same pull request that adds or changes an endpoint.

| Method | Path | Permission | Purpose |
| --- | --- | --- | --- |
| POST | `/api/v1/auth/login` | public | Login with email and password |
| POST | `/api/v1/auth/pin-login` | public (registered terminal) | Cashier PIN login |
| POST | `/api/v1/auth/logout` | authenticated | Logout |
| GET | `/api/v1/me` | authenticated | Current user, branches, permissions |
| GET | `/api/v1/categories` | `product.view` | List categories |
| GET | `/api/v1/products` | `product.view` | List products with variants, filter, search |
| POST | `/api/v1/products` | `product.manage` | Create product with variants |
| PATCH | `/api/v1/products/{id}` | `product.manage` | Update product |
| DELETE | `/api/v1/products/{id}` | `product.manage` | Soft delete product |
| GET | `/api/v1/products/lookup?barcode=` | `product.view` | Find variant by barcode or SKU |
| GET | `/api/v1/modifier-groups` | `product.view` | List modifier groups with modifiers |
| GET | `/api/v1/dining-tables` | `table.view` | Floor plan: tables by area with open order summary |
| POST | `/api/v1/orders` | `order.create` | Open a dine-in or takeaway order |
| GET | `/api/v1/orders/{id}` | `order.create` | Order with items and modifiers |
| POST | `/api/v1/orders/{id}/items` | `order.create` | Add items with modifiers |
| POST | `/api/v1/orders/{id}/send` | `order.create` | Send pending items to the kitchen |
| POST | `/api/v1/orders/{id}/items/{item}/void` | `order.void_item` | Void a sent item with reason |
| POST | `/api/v1/orders/{id}/transfer` | `order.transfer` | Move the order to another table |
| POST | `/api/v1/orders/{id}/pay` | `sale.create` | Pay the bill; completes a sale |
| GET | `/api/v1/kitchen-tickets` | `kitchen.view` | Open tickets for a station |
| PATCH | `/api/v1/kitchen-tickets/{id}` | `kitchen.update` | Mark preparing or ready |
| GET | `/api/v1/shifts/current` | `shift.open` | Current user's open shift |
| POST | `/api/v1/shifts` | `shift.open` | Open shift |
| POST | `/api/v1/shifts/{id}/close` | `shift.close` | Close shift with counted cash |
| POST | `/api/v1/sales` | `sale.create` | Complete a sale |
| GET | `/api/v1/sales` | `report.view` | List sales |
| GET | `/api/v1/sales/{id}` | `sale.create` (own) / `report.view` | Sale detail |
| GET | `/api/v1/sales/{id}/receipt` | `sale.create` | Receipt data for printing |
| POST | `/api/v1/sales/{id}/void` | `sale.void` | Void a sale |
| POST | `/api/v1/sales/{id}/refunds` | `sale.refund` | Refund items |
| GET | `/api/v1/stocks` | `product.view` | Stock levels per branch |
| GET | `/api/v1/stock-movements` | `stock.adjust` | Movement history |
| POST | `/api/v1/purchase-receipts` | `stock.receive` | Receive goods |
| POST | `/api/v1/stock-adjustments` | `stock.adjust` | Adjust stock |
| GET | `/api/v1/reports/daily-sales` | `report.view` | Daily sales summary |
| GET | `/api/v1/health` | public | Health check for monitoring and deploys (implemented) |
