# Local setup

**Status: Draft.**

## Requirements

- Docker and Docker Compose
- Git
- Optional for running outside Docker: PHP 8.3, Composer 2, Node.js 22, MySQL 8, Redis 7

## First run

```bash
git clone https://github.com/phalkim/pos-cicd-project.git
cd pos-cicd-project
cp .env.example .env   # set UID and GID to the output of `id -u` and `id -g`
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
npm install
npm run dev
```

App: http://localhost:8000. Health check: http://localhost:8000/api/v1/health. Role users (password `password`, PIN `1234`: `owner@pos.test`, `manager@pos.test`, `cashier@pos.test`, `waiter@pos.test`, `kitchen@pos.test`, `stock@pos.test`) arrive with the auth feature in phase 1.

Without Docker, use PHP 8.3+ and Node 22: `composer install`, `cp .env.example .env`, set `DB_CONNECTION=sqlite`, `CACHE_STORE=file`, `SESSION_DRIVER=file`, `QUEUE_CONNECTION=sync`, then `php artisan key:generate`, `php artisan migrate`, `php artisan serve --port=8000`, and `npm run dev`.

## Daily commands

| Task | Command |
| --- | --- |
| Run backend tests | `docker compose exec app ./vendor/bin/pest` |
| Run frontend tests | `npm run test` |
| Run E2E tests | `npx playwright test` |
| Format PHP | `docker compose exec app ./vendor/bin/pint` |
| Static analysis | `docker compose exec app ./vendor/bin/phpstan analyse` |
| Lint and format frontend | `npm run lint && npm run format` |
| Type check frontend | `npm run typecheck` |
| Fresh database with demo data | `docker compose exec app php artisan migrate:fresh --seed --seeder=DemoSeeder` |
| Queue worker | `docker compose exec app php artisan queue:work` |

## Environment variables

| Key | Example | Purpose |
| --- | --- | --- |
| `APP_ENV` | `local` | `local`, `staging`, `production` |
| `APP_URL` | `http://localhost:8000` | Base URL |
| `APP_TIMEZONE` | `UTC` | Stored time zone; display uses `Asia/Phnom_Penh` |
| `APP_RELEASE` | `dev` | Release shown by `/api/v1/health`; CI sets it to the commit SHA |
| `APP_LOCALE` | `km` | Default UI language |
| `APP_FALLBACK_LOCALE` | `en` | Fallback language |
| `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | `mysql`, `pos`, `pos`, `secret` | MySQL |
| `REDIS_HOST` | `redis` | Redis |
| `QUEUE_CONNECTION`, `CACHE_STORE`, `SESSION_DRIVER` | `redis` | Queue, cache, and session drivers |
| `KHQR_MERCHANT_ID`, `KHQR_API_KEY` | empty locally | KHQR payment provider |
| `SENTRY_LARAVEL_DSN` | empty locally | Error tracking |
