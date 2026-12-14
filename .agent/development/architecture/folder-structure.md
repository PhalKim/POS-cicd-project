# Folder structure

**Status: Draft.** Target layout. The skeleton exists; module folders appear as each module is built.

```
.
├── AGENTS.md                  # Points agents to .agent/README.md
├── .agent/                    # Project knowledge for humans and agents
├── .github/workflows/         # CI and deploy pipelines
├── docker/                    # php/Dockerfile (dev and production targets), nginx config
├── docker-compose.yml
├── app/
│   ├── Modules/
│   │   ├── Auth/
│   │   ├── Catalog/
│   │   ├── Dining/            # Tables, orders, kitchen tickets (ADR 0003)
│   │   ├── Inventory/
│   │   ├── Sales/
│   │   │   ├── Actions/       # CompleteSaleAction, VoidSaleAction
│   │   │   ├── Events/
│   │   │   ├── Http/
│   │   │   │   ├── Controllers/
│   │   │   │   ├── Requests/
│   │   │   │   └── Resources/
│   │   │   ├── Listeners/
│   │   │   ├── Models/
│   │   │   ├── Policies/
│   │   │   └── routes.php     # Loaded under /api/v1 by routes/api.php
│   │   ├── Reporting/
│   │   └── Settings/
│   ├── Http/Controllers/      # Cross-cutting controllers only, such as HealthController
│   └── Support/               # Shared helpers: Money, Audit
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── lang/
│   ├── en/
│   └── km/
├── resources/js/
│   ├── modules/               # Mirrors backend modules: pos/, dining/, catalog/, inventory/...
│   │   └── pos/
│   │       ├── components/
│   │       ├── pages/
│   │       ├── stores/
│   │       └── api.ts
│   ├── components/            # Shared UI components
│   ├── locales/               # en.json, km.json
│   ├── App.vue                # App shell
│   ├── i18n.ts                # vue-i18n setup, locale choice
│   └── app.ts
├── tests/
│   ├── Unit/
│   ├── Feature/
│   └── e2e/                   # Playwright
└── scripts/                   # Dev helpers (not deploy; deploy scripts live in .agent/skills/deploy/scripts)
```

## Rules

- New code goes into its module. Code shared by two or more modules goes into `app/Support`.
- Frontend `modules/` mirror backend modules by name.
- Tests mirror the source path.
