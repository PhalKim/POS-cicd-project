# Local setup

**Status: Draft.** Commands apply once the application skeleton exists (roadmap phase 0).

## Requirements

- Docker and Docker Compose
- Git
- Optional for running outside Docker: PHP 8.3, Composer 2, Node.js 22, MySQL 8, Redis 7

## First run

```bash
git clone https://github.com/phalkim/pos-cicd-project.git
cd pos-cicd-project
cp .env.example .env
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
npm install
npm run dev
```

App: http://localhost:8000. Seeded users (password `password`, PIN `1234`): `owner@pos.test`, `manager@pos.test`, `cashier@pos.test`, `stock@pos.test`.

## Daily commands

| Task | Command |
| --- | --- |
| Run backend tests | `docker compose exec app php artisan test` |
| Run frontend tests | `npm run test` |
| Run E2E tests | `npx playwright test` |
| Format PHP | `docker compose exec app ./vendor/bin/pint` |
| Static analysis | `docker compose exec app ./vendor/bin/phpstan analyse` |
| Lint and format frontend | `npm run lint && npm run format` |
| Fresh database with demo data | `docker compose exec app php artisan migrate:fresh --seed --seeder=DemoSeeder` |
| Queue worker | `docker compose exec app php artisan queue:work` |

## Environment variables

| Key | Example | Purpose |
| --- | --- | --- |
| `APP_ENV` | `local` | `local`, `staging`, `production` |
| `APP_URL` | `http://localhost:8000` | Base URL |
| `APP_TIMEZONE` | `UTC` | Stored time zone; display uses `Asia/Phnom_Penh` |
| `APP_LOCALE` | `km` | Default UI language |
| `APP_FALLBACK_LOCALE` | `en` | Fallback language |
| `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | `mysql`, `pos`, `pos`, `secret` | MySQL |
| `REDIS_HOST` | `redis` | Redis |
| `QUEUE_CONNECTION` | `redis` | Queue driver |
| `SANCTUM_STATEFUL_DOMAINS` | `localhost:8000` | SPA domains |
| `KHQR_MERCHANT_ID`, `KHQR_API_KEY` | empty locally | KHQR payment provider |
| `SENTRY_LARAVEL_DSN` | empty locally | Error tracking |
