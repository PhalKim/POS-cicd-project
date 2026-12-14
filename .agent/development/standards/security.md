# Security

## Authentication

- Sanctum SPA cookie auth with CSRF protection; same-site cookies, `secure` in staging and production.
- Passwords: bcrypt via Laravel's `Hash`. Minimum 8 characters.
- Cashier PINs: 4 to 6 digits, hashed, allowed only from a registered terminal, locked for 5 minutes after 5 failed attempts.
- Sessions expire after 12 hours or at shift close for cashiers.
- Login and PIN endpoints are rate limited.

## Authorization

- Every endpoint checks permission on the server through a policy or Form Request `authorize()`.
- Every query is scoped to the user's branches. Accessing another branch's record returns 404.
- Manager approvals (discount, void, refund) verify the approver's PIN and permission on the server.

## Input validation

- Validate every request with a Form Request; never trust client totals. The server recalculates prices, discounts, tax, and totals.
- Use Eloquent or query bindings; never build SQL from input.
- Escape output; Vue escapes by default, so avoid `v-html` except for sanitized content.
- File uploads (product images): images only, max 2 MB, stored outside the web root, served through signed URLs.

## Secrets

- Secrets live in environment variables or GitHub Actions secrets, never in the repository.
- `.env` is git-ignored; `.env.example` lists keys with empty or dummy values.
- Payment provider keys differ per environment.
- Rotate secrets when a team member with access leaves.
- Never log secrets, passwords, PINs, full card numbers, or tokens.

## Data and audit

- Sales, payments, and stock movements are never hard-deleted.
- Audit log records who did what, when, and why for voids, refunds, discount approvals, price changes, stock adjustments, and role changes.
- Daily encrypted database backups, retained 30 days; restore tested monthly.

## Dependencies

- `composer audit` and `npm audit` run in CI; high or critical findings block merge.
- Dependabot opens weekly update pull requests.
