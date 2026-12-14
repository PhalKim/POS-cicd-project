---
name: deploy
description: Deploy a release to staging or production, roll back, or check health using the scripts in this skill. Use when deploying, rolling back, or changing the CI/CD pipeline.
---

# Deploy

Read `operations/deployment.md` and `operations/environments.md` first.

## Who can do what

- **Staging**: deploys automatically on merge to `main`. A person or agent may re-run it.
- **Production**: a person approves the `production` GitHub environment. Agents prepare releases and never trigger or approve production deploys.

## Scripts

Run on the target server from `/opt/pos`, or from GitHub Actions over SSH.

| Script | Purpose |
| --- | --- |
| `scripts/deploy.sh <staging|production> <image_tag>` | Back up (production), migrate, switch containers, health check, auto-rollback on failure |
| `scripts/rollback.sh <staging|production>` | Switch back to the previous image tag |
| `scripts/health-check.sh <base_url> [timeout_seconds]` | Poll `/api/v1/health` until 200 or timeout |

The server needs `/opt/pos/docker-compose.yml` that reads the image tag from `IMAGE_TAG`, and `/opt/pos/.env` with environment secrets.

## Release to production

1. Confirm `main` is green and staging passed smoke tests.
2. Check the release window (not Friday after 15:00, not 11:00–13:00 or 17:00–20:00 Asia/Phnom_Penh) unless hotfix.
3. Confirm migrations are backward compatible with the current release.
4. Update `tasks/changelog.md` and create the tag: `git tag v1.2.3 && git push origin v1.2.3` (a person runs this or approves it).
5. A person approves the production environment in GitHub Actions.
6. Watch the health check, Sentry errors, and checkout latency for 15 minutes.

## Rollback

1. Run `scripts/rollback.sh production` (or re-run the workflow with the previous tag).
2. If a migration broke compatibility, restore the pre-deploy backup listed in the deploy log. This loses sales made since the deploy, so a person decides.
3. Post the reason and impact in the team channel and add a `fix` task to the backlog.
