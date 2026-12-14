# Business flow rules

**Status: Draft**

## Sale

1. A sale can only be created inside an open shift.
2. Prices are stored in USD. KHR amounts are calculated with the branch's exchange rate for that day and rounded to the nearest 100 riel.
3. Order of calculation: line subtotal → line discount → sale discount → tax → total.
4. A sale is completed only when paid amount ≥ total. The difference is change, given in the currency the cashier chooses.
5. Completing a sale writes the sale, its items, its payments, and the stock movements in one database transaction.
6. Each completed sale gets a sequential receipt number per branch: `{BRANCH_CODE}-{YYYYMMDD}-{SEQ}`.

## Payment

- Methods: `cash_usd`, `cash_khr`, `khqr`, `card`.
- One sale may combine methods (split payment).
- KHQR payments are confirmed by the payment provider callback or by the cashier checking the bank app; the confirmation source is recorded.

## Void and refund

- **Void**: cancel a whole sale in the same shift. Restores stock. Needs `sale.void`.
- **Refund**: return some or all items after the shift closed. Creates a refund record linked to the original sale; restores stock unless items are marked damaged. Needs `sale.refund`.
- Both require a reason and record the approving user.

## Shift

- A cashier has at most one open shift per branch.
- Closing a shift: expected cash = opening float + cash sales − cash refunds. Variance = counted − expected.
- Variance beyond the branch tolerance (default 1 USD) needs manager approval.

## Stock

- Stock never changes without a `stock_movement` row (type: `sale`, `void`, `refund`, `purchase`, `adjustment`, `transfer_in`, `transfer_out`).
- Negative stock is allowed only when the branch setting `allow_negative_stock` is on; otherwise checkout blocks the item.
- Low-stock alert when quantity ≤ variant's `reorder_level`.
