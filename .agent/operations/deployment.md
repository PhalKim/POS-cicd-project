# Deployment

**Status: Draft.** Target CI/CD design on GitHub Actions. The deploy skill (`skills/deploy/`) holds the scripts.

## Pipeline

```
Pull request ─► CI
                 ├─ lint: Pint, ESLint, Prettier
                 ├─ static analysis: Larastan, vue-tsc
                 ├─ security: composer audit, npm audit
                 ├─ tests: Pest (MySQL + Redis services), Vitest
                 ├─ build: npm run build, Docker image
                 └─ E2E: Playwright against the built image

Merge to main ─► CI ─► push image ghcr.io/phalkim/pos-cicd-project:<sha>
                     ─► deploy to staging ─► health check ─► smoke E2E

Tag v1.2.3 ────► CI ─► tag image :v1.2.3
                     ─► manual approval (GitHub environment "production")
                     ─► backup database
                     ─► deploy to production ─► health check
                     ─► on failure: automatic rollback
```

## What runs today

`.github/workflows/ci.yml` runs on every pull request and every push to `main`:

- `backend`: Pint, Larastan, `composer audit`, Pest on MySQL 8, and a migrate → rollback → migrate check.
- `frontend`: ESLint, Prettier check, vue-tsc, `npm audit --audit-level=high`, Vitest, Vite build.
- `image`: builds the `production` target of `docker/php/Dockerfile`; on `main` it pushes `ghcr.io/phalkim/pos-cicd-project:<sha>`.

The staging deploy and E2E jobs are not wired yet: the staging server is not chosen (`tasks/backlog.md`). The production image runs PHP-FPM only; the server compose file must also give nginx the image's `public/` directory (shared volume or an nginx image stage) before the first staging deploy.

## Deploy steps (per server)

Run by `skills/deploy/scripts/deploy.sh <environment> <image_tag>`:

1. Pull the image tag.
2. Put the app in maintenance mode only if the release has a breaking migration.
3. Run `php artisan migrate --force`.
4. Restart app and queue containers with the new image (`docker compose up -d`).
5. Run `php artisan optimize` and `php artisan queue:restart`.
6. Check `GET /api/v1/health` until it returns 200 (timeout 60 s).
7. Record the deployed tag in `/opt/pos/RELEASE` and keep the previous one in `/opt/pos/RELEASE.previous`.

## Rollback

Automatic when the health check fails; manual with `skills/deploy/scripts/rollback.sh <environment>`:

1. Read the previous tag from `/opt/pos/RELEASE.previous`.
2. Start containers with that tag.
3. Only if the failed release ran migrations that break the old code: restore the pre-deploy backup. Prefer backward-compatible migrations so this step is rarely needed.
4. Confirm health check, then post in the team channel with the reason.

## Rules

- Production deploys only from a tag on `main` that passed CI.
- No deploys Friday after 15:00 or during shop peak hours (11:00–13:00, 17:00–20:00 Asia/Phnom_Penh) unless it is a hotfix.
- Migrations must work with the previous release's code (expand, then contract in a later release).
- Agents never trigger production deploys; a person approves the GitHub environment.
