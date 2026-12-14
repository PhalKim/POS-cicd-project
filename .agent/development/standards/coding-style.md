# Coding style

Formatters decide layout: run `./vendor/bin/pint` and `npm run format`. This file covers what formatters cannot.

## Naming

| Thing | Style | Example |
| --- | --- | --- |
| PHP class | PascalCase, noun | `SaleItem`, `StoreSaleRequest` |
| Action class | Verb + noun + `Action` | `CompleteSaleAction` |
| Controller | Singular resource + `Controller` | `SaleController` |
| Event | Past tense | `SaleCompleted` |
| PHP method / variable | camelCase | `calculateTotal()`, `$totalCents` |
| PHP enum | PascalCase, cases PascalCase | `PaymentMethod::CashUsd` |
| Vue component | PascalCase, two or more words | `CartLineItem.vue` |
| Pinia store | `use<Name>Store` | `useCartStore` |
| TS variable / function | camelCase | `totalCents` |
| Translation key | dot path by module | `pos.payment.confirm` |

Name money variables with their unit: `$priceCents`, `totalKhr`.

## Patterns to follow

- Controllers stay thin: validate with a Form Request, call one action, return a Resource.
- One action per business operation, with a single public `execute()` or `__invoke()` method.
- Wrap multi-table writes in `DB::transaction()` inside the action.
- Use PHP enums for statuses and types.
- Eager load relations before returning Resources (`->load()` / `with()`).
- Type everything: PHP parameter and return types, TypeScript strict mode.
- All user-facing text goes through translations (`__()` in PHP, `t()` in Vue).
- Use `Money` helpers in `app/Support/Money` for currency math and rounding.

## Patterns to avoid

- Business logic in controllers, models, Blade, or Vue components.
- Floats for money.
- Raw SQL with string concatenation; use the query builder or bindings.
- `env()` outside config files.
- N+1 queries; Laravel's `preventLazyLoading()` is on outside production.
- Catching exceptions only to hide them.
- Hard-coded Khmer or English strings in code.
- New dependencies without a reason in the pull request description.
