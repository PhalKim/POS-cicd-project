# API conventions

## Routes

- Prefix: `/api/v1`. A breaking change creates `/api/v2`; `v1` stays until clients migrate.
- Resources are plural nouns in `kebab-case`: `/product-variants`, `/purchase-receipts`.
- Use standard verbs: `GET` list/show, `POST` create, `PATCH` update, `DELETE` delete. Actions that are not CRUD use a sub-path verb: `POST /sales/{id}/void`.
- Every route has a name: `api.v1.sales.store`.

## Requests

- JSON bodies, `snake_case` keys.
- Validate with a Form Request class per endpoint. Authorization goes in the request's `authorize()` or a policy.
- Money in requests and responses is integer minor units with a currency field when ambiguous.
- `POST /sales` requires an `Idempotency-Key` header (UUID).

## Responses

Success uses API Resources:

```json
{
  "data": { "id": 123, "receipt_number": "PP01-20261214-0042", "total_cents": 1250 },
  "meta": {}
}
```

Lists are paginated:

```json
{
  "data": [],
  "links": { "next": "..." },
  "meta": { "current_page": 1, "per_page": 25, "total": 120 }
}
```

## Errors

```json
{
  "message": "The given data was invalid.",
  "code": "validation_failed",
  "errors": { "items.0.quantity": ["The quantity must be at least 1."] }
}
```

| Status | `code` | When |
| --- | --- | --- |
| 400 | `bad_request` | Malformed request |
| 401 | `unauthenticated` | Not logged in |
| 403 | `forbidden` | Missing permission |
| 404 | `not_found` | Resource missing or in another branch |
| 409 | `conflict` | Duplicate idempotency key with a different body, or state conflict such as shift already closed |
| 422 | `validation_failed` / domain code like `insufficient_stock` | Invalid input or business rule broken |
| 429 | `too_many_requests` | Rate limit |
| 500 | `server_error` | Unexpected; never leaks stack traces outside local |

Messages are translated using the user's `locale` or the `Accept-Language` header.
