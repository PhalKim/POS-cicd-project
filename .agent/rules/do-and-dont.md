# Do and don't

Hard rules for every agent and contributor. When a rule blocks the task, stop and ask; do not work around it.

## Always

- Read `rules/workflow.md`, the relevant feature spec, and the relevant `development/` docs before changing code.
- Run formatters, static analysis, and the tests for the code you touched before saying a task is done.
- Write a regression test for every bug fix.
- Keep money as integer minor units and use the `Money` helpers.
- Recalculate totals on the server; never trust client amounts.
- Check permissions and branch scope on every endpoint.
- Add every user-facing string in both `en` and `km`.
- Wrap multi-table writes in a database transaction.
- Update `.agent/` docs and `tasks/` files in the same change when behavior, data, or process changes.
- State assumptions in the pull request description.

## Never

- Commit secrets, `.env` files, keys, or real customer data.
- Edit a migration that has already run on staging or production.
- Hard-delete sales, payments, stock movements, refunds, or audit logs.
- Change stock without writing a `stock_movement`.
- Disable, skip, or weaken a failing test to make CI pass.
- Push directly to `main`, force-push shared branches, or merge your own pull request.
- Trigger a production deploy or run commands against production data.
- Add a framework or major dependency without an ADR.
- Change `rules/` files without the team's agreement.
- Edit files under `vendor/`, `node_modules/`, or generated build output.
