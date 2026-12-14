---
name: create-ui-screen
description: Build or change a Vue 3 page or major component with module structure, Pinia state, API client, and Khmer/English i18n. Use for any frontend screen work.
---

# Create UI screen

## Structure

```
resources/js/modules/<module>/
├── pages/<Name>Page.vue        # Route-level component: loads data, handles states
├── components/<Part>.vue       # Presentational pieces, props in, events out
├── stores/use<Name>Store.ts    # Pinia store for state shared across components
└── api.ts                      # Typed API calls for this module
```

Start from `create-feature/templates/Page.vue.stub`.

## Steps

1. **Check the flow.** Find the screen in `project/flow/user-flow.md` and the feature spec. Note the role, entry point, and next screen.
2. **API client.** Add typed functions to the module's `api.ts`. Types mirror the API resource; money fields are `number` in minor units.
3. **State.** Keep server data in the page or a store; keep components presentational. Use a store only when several components or pages share state (cart, current shift).
4. **States.** Every screen handles loading, empty, error, and success. Errors show the translated API `message`.
5. **i18n.** Add every string to both `resources/js/locales/en.json` and `km.json` under `<module>.<screen>.<key>`. Never hard-code text. Format money and dates with the shared formatters (USD `$12.50`, KHR `51,300៛`).
6. **Khmer text.** Use the Khmer font stack, allow longer labels (Khmer text often runs 20–40% wider), and avoid fixed-width buttons that truncate.
7. **POS usability.** Touch targets at least 44 px; the POS screen works with keyboard and barcode scanner (scanner acts as keyboard input ending with Enter); primary actions reachable without scrolling at 1024 × 768.
8. **Permissions.** Hide actions the user cannot perform, using permissions from `/api/v1/me`. The server still enforces them.
9. **Tests.** Vitest for store logic and components with conditional behavior; Playwright when the screen is part of a critical journey.
10. **Check it rendered.** View the screen in both languages, at 1024 px and 1440 px wide, in each state. Attach screenshots to the pull request.
