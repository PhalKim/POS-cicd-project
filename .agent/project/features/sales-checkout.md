# Feature: Sales checkout

**Status:** Draft
**Owner:** TBD
**Phase:** 1. Core selling (cash), 2. Payments and stock (QR, card, split)

## Goal

Let a cashier sell items quickly and accurately, take payment in USD, KHR, or QR, and give the customer a receipt.

## User stories

- As a cashier, I want to scan a barcode to add an item so that I don't type product names.
- As a cashier, I want the total shown in both USD and KHR so that customers can pay in either.
- As a cashier, I want to split payment across methods so that a customer can pay part cash, part QR.
- As a manager, I want discounts above the cashier limit to need my PIN so that discounts stay controlled.

## Business rules

1. Requires an open shift for the cashier at the current branch.
2. Calculation order and rounding follow `project/flow/business-flow.md`.
3. Discounts above the branch cashier limit need manager PIN approval.
4. Sale, items, payments, and stock movements are saved in one transaction.
5. Receipt number format: `{BRANCH_CODE}-{YYYYMMDD}-{SEQ}`.

## Screens and API

- Screens: POS screen, payment dialog, receipt preview.
- Endpoints: `GET /api/v1/products/lookup`, `POST /api/v1/sales`, `GET /api/v1/sales/{id}/receipt`.
- Tables: `sales`, `sale_items`, `payments`, `stock_movements`, `stocks`.

## Permissions

`sale.create`; `sale.discount` for approvals above the limit.

## Acceptance criteria

- [ ] Given an open shift, when the cashier scans a known barcode, then the variant is added with qty 1, or its qty increases by 1 if already in the cart.
- [ ] Given a 12.50 USD total and an exchange rate of 4,100, then the KHR total shows 51,300 riel (51,250 rounded to the nearest 100).
- [ ] Given payment of 20,000 KHR and 8.00 USD for a 12.50 USD total at 4,100, when confirmed, then the sale completes and change is 0.38 USD or 1,500 KHR.
- [ ] Given paid amount below total, then the Confirm button is disabled.
- [ ] Given a completed sale, then stock for each variant decreases by the sold quantity and a `sale` stock movement exists for each line.
- [ ] Given no open shift, when the cashier opens the POS screen, then they are sent to Open shift.

## Edge cases

- Unknown barcode: show "Product not found" and keep focus on the scan field.
- Out of stock with `allow_negative_stock` off: block the line with a clear message.
- Network failure during submit: the request carries an idempotency key, so retrying never creates a duplicate sale.
- Exchange rate not set today: use the last rate and warn the cashier.

## Out of scope

- Offline selling (phase 5).
- Customer accounts and loyalty points.
