# Environments

**Status: Draft.** Hosting provider not chosen yet; this describes the target setup.

| | Development | Staging | Production |
| --- | --- | --- | --- |
| Purpose | Daily coding | Test merged work, demos, UAT | Real shops |
| Runs on | Developer machine, Docker Compose | One VPS, Docker Compose | VPS or managed hosts, Docker Compose behind a load balancer when traffic needs it |
| URL | http://localhost:8000 | `https://staging.<domain>` | `https://app.<domain>` |
| Deploys | Manual | Every merge to `main` | Tag `v*.*.*` after manual approval |
| Data | Seeded demo data | Anonymized copy or demo data; reset weekly | Real data; daily backups |
| `APP_ENV` / `APP_DEBUG` | `local` / `true` | `staging` / `false` | `production` / `false` |
| Payments | Mocked | Provider sandbox | Provider live keys |
| Error tracking | Off | Sentry (staging project) | Sentry (production project) |
| Access | Developer | Team and test users | Customers; server access for ops leads only |

## Rules

- Production data never goes to development or staging without anonymization.
- Configuration differs only through environment variables, never through code branches on `APP_ENV` for business logic.
- Staging mirrors production versions of PHP, MySQL, Redis, and Nginx.
