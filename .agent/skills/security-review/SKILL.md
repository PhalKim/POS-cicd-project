---
name: security-review
description: Review a change for security problems in authentication, authorization, payments, input handling, secrets, and data exposure. Use when a change touches any of those areas.
---

# Security review

Compare the change against `development/standards/security.md`.

## Steps

1. **Map the attack surface.** List new or changed endpoints, inputs (body, query, headers, files), and the data each returns.
2. **Authentication.** Every non-public endpoint uses `auth:sanctum`. Login and PIN endpoints are rate limited. Sessions and tokens expire as specified.
3. **Authorization.** For each endpoint, try as: a user without the permission (expect 403), a user from another branch (expect 404), a cashier on manager-only actions. Confirm feature tests cover these.
4. **Input.** Every field validated; IDs checked for existence within the branch; no mass assignment of protected fields (`branch_id`, `user_id`, `status`, totals).
5. **Money and payments.** Totals recalculated on the server; payment confirmations verified from the provider (signature or API check), not trusted from the client; idempotency enforced on `POST /sales`.
6. **Injection and output.** No raw SQL with input; no `v-html` with unsanitized data; no user input in shell commands or file paths.
7. **Secrets and logs.** No secrets in code, config defaults, test fixtures, or logs. New secrets added to `.env.example` (empty) and to GitHub environment secrets.
8. **Data exposure.** Resources return only needed fields; no password, PIN hash, or token fields; errors do not leak stack traces.
9. **Audit.** Sensitive actions (void, refund, discount approval, price change, stock adjustment, role change) write an audit log row with the approver.
10. **Dependencies.** New packages are maintained and pass `composer audit` / `npm audit`.

## Report

List each finding with severity (critical, high, medium, low), location, how to exploit it, and the fix. Critical and high findings block merge.
