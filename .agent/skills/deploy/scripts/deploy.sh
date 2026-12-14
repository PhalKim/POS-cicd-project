#!/usr/bin/env bash
# Deploy an image tag to this server and roll back automatically if the health check fails.
# Usage: deploy.sh <staging|production> <image_tag>
# Expects /opt/pos/docker-compose.yml (reads IMAGE_TAG) and /opt/pos/.env (contains APP_URL).
set -euo pipefail

ENVIRONMENT="${1:?Usage: deploy.sh <staging|production> <image_tag>}"
IMAGE_TAG="${2:?Usage: deploy.sh <staging|production> <image_tag>}"
APP_DIR="${APP_DIR:-/opt/pos}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

case "$ENVIRONMENT" in
  staging|production) ;;
  *) echo "Unknown environment: $ENVIRONMENT" >&2; exit 1 ;;
esac

cd "$APP_DIR"
APP_URL="$(grep -E '^APP_URL=' .env | cut -d= -f2-)"
CURRENT_TAG="$(cat RELEASE 2>/dev/null || true)"

echo "Deploying ${IMAGE_TAG} to ${ENVIRONMENT} (current: ${CURRENT_TAG:-none})"

export IMAGE_TAG
docker compose pull app

if [[ "$ENVIRONMENT" == "production" ]]; then
  BACKUP="backups/pre-${IMAGE_TAG}-$(date +%Y%m%d%H%M%S).sql.gz"
  mkdir -p backups
  docker compose exec -T mysql sh -c 'mysqldump --single-transaction -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' | gzip > "$BACKUP"
  echo "Database backup: ${BACKUP}"
fi

docker compose run --rm app php artisan migrate --force
docker compose up -d --remove-orphans
docker compose exec -T app php artisan optimize
docker compose exec -T app php artisan queue:restart

if "$SCRIPT_DIR/health-check.sh" "$APP_URL" 60; then
  [[ -n "$CURRENT_TAG" ]] && echo "$CURRENT_TAG" > RELEASE.previous
  echo "$IMAGE_TAG" > RELEASE
  echo "Deployed ${IMAGE_TAG} to ${ENVIRONMENT}"
else
  echo "Deploy failed health check; rolling back" >&2
  if [[ -n "$CURRENT_TAG" ]]; then
    IMAGE_TAG="$CURRENT_TAG" docker compose up -d --remove-orphans
    "$SCRIPT_DIR/health-check.sh" "$APP_URL" 60 || echo "Rollback is also unhealthy; manual action needed" >&2
  fi
  exit 1
fi
