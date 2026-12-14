# Tech stack

**Status: Draft.** Versions are the targets for the initial skeleton; confirm before scaffolding.

| Area | Choice | Version | Why |
| --- | --- | --- | --- |
| Backend | Laravel | 12.x | Mature, fast to build CRUD and business logic; strong testing and queue support |
| Language | PHP | 8.3 | Required by Laravel 12; typed properties and enums |
| Frontend | Vue | 3.x (Composition API, `<script setup>`) | Simple, fast POS UI; good TypeScript support |
| Frontend language | TypeScript | 5.x | Catches cart and money calculation mistakes early |
| Build tool | Vite | 6.x | Laravel default |
| UI styling | Tailwind CSS | 4.x | Fast, consistent styling for touch screens |
| State | Pinia | 2.x | Cart and session state |
| i18n | vue-i18n + Laravel lang files | 10.x | Khmer and English |
| Database | MySQL | 8.0 | Widely hosted in Cambodia, team familiarity |
| Cache / queue | Redis | 7.x | Queues, cache, sessions |
| Auth | Laravel Sanctum | 4.x | SPA cookie auth with CSRF protection |
| Roles and permissions | spatie/laravel-permission | 6.x | Standard role and permission tables, works with policies |
| Money | brick/money | latest | Exact decimal math, multiple currencies |
| Backend tests | Pest | 3.x | Readable unit and feature tests |
| Frontend tests | Vitest | 2.x | Unit tests for components and stores |
| E2E tests | Playwright | latest | Checkout and shift flows in a real browser |
| Static analysis | Larastan (PHPStan) level 6, ESLint | latest | Catch type errors in CI |
| Formatting | Laravel Pint, Prettier | latest | One code style, no debates |
| Containers | Docker, Docker Compose | latest | Same environment locally and on servers |
| CI/CD | GitHub Actions | — | Repository is on GitHub |

## Changing the stack

Adding or replacing a framework or a major library needs an ADR in `decisions/`.
