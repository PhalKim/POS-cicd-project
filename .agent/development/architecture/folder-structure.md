# Folder structure

**Status: Draft.** Target layout once the application is scaffolded.

```
.
├── AGENTS.md                  # Points agents to .agent/README.md
├── .agent/                    # Project knowledge for humans and agents
├── .github/workflows/         # CI and deploy pipelines
├── docker/                    # Dockerfiles, nginx and php configs
├── docker-compose.yml
├── app/
│   ├── Modules/
│   │   ├── Auth/
│   │   ├── Catalog/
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
│   │   │   └── routes.php
│   │   ├── Reporting/
│   │   └── Settings/
│   └── Support/               # Shared helpers: Money, Audit
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── lang/
│   ├── en/
│   └── km/
├── resources/js/
│   ├── modules/               # Mirrors backend modules: pos/, catalog/, inventory/...
│   │   └── pos/
│   │       ├── components/
│   │       ├── pages/
│   │       ├── stores/
│   │       └── api.ts
│   ├── components/            # Shared UI components
│   ├── locales/               # en.json, km.json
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
