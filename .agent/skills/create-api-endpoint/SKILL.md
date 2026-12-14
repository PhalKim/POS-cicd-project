---
name: create-api-endpoint
description: Add or change an /api/v1 endpoint with route, controller, form request, policy, API resource, and feature tests. Use for any backend HTTP change.
---

# Create API endpoint

Follow `development/api/conventions.md` for paths, response shape, and error codes.

## Steps

1. **Check the contract.** Find or add the row in `development/api/endpoints.md`: method, path, permission, purpose. Confirm the request and response fields against the feature spec.
2. **Route.** Add it to `app/Modules/<Module>/routes.php` under the `api/v1` prefix and `auth:sanctum` middleware, with a name `api.v1.<resource>.<action>`.
3. **Form request.** Create `Http/Requests/<Verb><Resource>Request.php`. Put permission checks in `authorize()` (or a policy) and every input rule in `rules()`. Validate IDs exist *within the user's branch*.
4. **Policy.** For record-level access (own sale, own branch), add or extend the module policy.
5. **Controller.** Thin: take the request, call one action, return a resource. No queries beyond route model binding.
6. **Action.** Business logic and database writes live here (see `create-feature/templates/Action.php.stub`).
7. **Resource.** Shape output; eager load relations in the controller or action, use `whenLoaded()` in the resource.
8. **Errors.** Throw domain exceptions mapped to the error codes in `api/conventions.md` (for example `insufficient_stock` → 422).
9. **Tests.** Feature tests for: success, validation failure, missing permission (403), other-branch record (404), and each business rule the endpoint enforces.
10. **Docs.** Update `api/endpoints.md` and `testing/test-cases.md`.

## Done when

- `php artisan route:list --path=api/v1` shows the route with the expected name and middleware.
- Feature tests pass and cover the cases in step 9.
