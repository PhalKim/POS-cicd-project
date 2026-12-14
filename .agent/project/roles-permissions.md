# Roles and permissions

**Status: Draft**

Permissions are named `resource.action` and checked on the server through Laravel policies. The UI hides what a role cannot do, but the server is the authority.

| Permission | Owner | Manager | Cashier | Stock keeper |
| --- | :-: | :-: | :-: | :-: |
| `sale.create` | ✓ | ✓ | ✓ | |
| `sale.discount` (above cashier limit) | ✓ | ✓ | | |
| `sale.void` | ✓ | ✓ | | |
| `sale.refund` | ✓ | ✓ | | |
| `shift.open` / `shift.close` | ✓ | ✓ | ✓ | |
| `shift.view_all` | ✓ | ✓ | | |
| `product.view` | ✓ | ✓ | ✓ | ✓ |
| `product.manage` | ✓ | ✓ | | |
| `price.manage` | ✓ | ✓ | | |
| `stock.receive` | ✓ | ✓ | | ✓ |
| `stock.adjust` | ✓ | ✓ | | ✓ |
| `report.view` | ✓ | ✓ (own branch) | | |
| `user.manage` | ✓ | ✓ (own branch, no owners) | | |
| `branch.manage` | ✓ | | | |
| `settings.manage` | ✓ | | | |

## Rules

- A user belongs to one or more branches and only sees data for those branches.
- A cashier may give a discount up to the branch's cashier limit (default 10%); above that, a manager approves with their PIN.
- Voids and refunds always record who approved them.
- Only an owner can create another owner.
