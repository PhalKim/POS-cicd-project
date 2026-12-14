# Restaurant POS

Point of sale for restaurants and cafés in Cambodia: tables, kitchen tickets, bills in USD and KHR, Khmer and English. Laravel 12 API with a Vue 3 + TypeScript SPA, built and tested by GitHub Actions on every pull request.

## Run it

```bash
cp .env.example .env   # set UID and GID to the output of `id -u` and `id -g`
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
npm install
npm run dev
```

Open http://localhost:8000. The health check is at http://localhost:8000/api/v1/health.

## Checks

| What | Command |
| --- | --- |
| PHP format | `vendor/bin/pint --test` |
| PHP static analysis | `vendor/bin/phpstan analyse` |
| Backend tests | `vendor/bin/pest` |
| Frontend lint, format, types | `npm run lint && npm run format:check && npm run typecheck` |
| Frontend tests | `npm run test` |
| Production build | `npm run build` |

## Where things are

Project knowledge for people and AI agents lives in [`.agent/`](.agent/README.md): scope, business rules, architecture decisions, database and API design, and the team workflow. Read it before changing code.
