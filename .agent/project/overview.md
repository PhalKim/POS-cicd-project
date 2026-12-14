# Project overview

**Status: Draft**

## Goal

Build a web-based point of sale (POS) system for small and medium retail shops and cafés in Cambodia, delivered through an automated CI/CD pipeline so every change is tested and deployable.

## Users

| User | Needs |
| --- | --- |
| Owner | See sales, profit, and stock across branches; manage staff |
| Manager | Run a branch: products, prices, stock, shifts, refunds |
| Cashier | Sell fast at the counter, take cash or QR payment, print receipts |
| Stock keeper | Receive goods, count stock, record adjustments |

## In scope (v1)

- Product catalog with categories, variants, barcodes, and prices in USD and KHR.
- Sales checkout: cart, discounts, tax, split payment (cash USD/KHR, KHQR/bank QR, card).
- Receipts: print (58/80 mm thermal) and digital.
- Inventory: stock per branch, purchase receiving, adjustments, low-stock alerts.
- Cashier shifts: opening float, closing count, variance.
- Reports: daily sales, best sellers, stock value, shift summary.
- Users, roles, and permissions.
- Khmer and English interface.
- CI/CD: automated tests, builds, and deployment to staging and production.

## Out of scope (v1)

- Offline-first mode with background sync (planned for a later phase).
- Customer loyalty and membership.
- Accounting integration and e-invoicing.
- Native mobile apps.
- Online store or delivery integration.

## Success criteria

- A cashier completes a typical 5-item sale in under 30 seconds.
- Stock levels match sales and receiving with no manual correction.
- Every merge to `main` passes CI and deploys to staging automatically.
