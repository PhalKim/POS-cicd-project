# User flows

**Status: Draft**

## Cashier

```
Login (PIN or password)
  → Select branch (if more than one)
  → Open shift (enter opening float in USD and KHR)
  → POS screen
      → Scan / search product → add to cart → adjust qty or discount
      → Pay → choose method(s) → enter amount → confirm
      → Receipt (print / show QR / skip)
      → back to POS screen
  → Close shift (count cash) → shift summary → logout
```

## Manager

```
Login → Dashboard (today's sales, low stock, open shifts)
  → Products: list → create / edit → variants and prices
  → Stock: receive goods / adjust / view movements
  → Sales: list → sale detail → refund or void (enter reason)
  → Shifts: list → shift detail → approve variance
  → Users: list → invite / edit role / deactivate
  → Reports: choose report → filter by date and branch → export CSV
```

## Owner

Same as manager across all branches, plus:

```
  → Branches: create / edit (address, tax settings, exchange rate, receipt header)
  → Settings: company profile, currencies, payment methods
```

## Stock keeper

```
Login → Stock
  → Receive goods: choose supplier → scan items → enter qty and cost → confirm
  → Stock count: choose category → enter counted qty → submit adjustment
```
