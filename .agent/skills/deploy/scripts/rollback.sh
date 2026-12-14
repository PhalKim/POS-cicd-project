#!/usr/bin/env bash
# Switch this server back to the previous image tag. Does not undo migrations or restore data.
# Usage: rollback.sh <staging|production>
set -euo pipefail

ENVIRONMENT="${1:?Usage: rollback.sh <staging|production>}"
APP_DIR="${APP_DIR:-/opt/pos}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

cd "$APP_DIR"
PREVIOUS_TAG="$(cat RELEASE.previous 2>/dev/null || true)"
CURRENT_TAG="$(cat RELEASE 2>/dev/null || true)"

if [[ -z "$PREVIOUS_TAG" ]]; then
  echo "No previous release recorded in ${APP_DIR}/RELEASE.previous" >&2
  exit 1
fi

APP_URL="$(grep -E '^APP_URL=' .env | cut -d= -f2-)"
echo "Rolling back ${ENVIRONMENT} from ${CURRENT_TAG:-unknown} to ${PREVIOUS_TAG}"

export IMAGE_TAG="$PREVIOUS_TAG"
docker compose pull app
docker compose up -d --remove-orphans
docker compose exec -T app php artisan optimize
docker compose exec -T app php artisan queue:restart

"$SCRIPT_DIR/health-check.sh" "$APP_URL" 60

echo "$PREVIOUS_TAG" > RELEASE
echo "$CURRENT_TAG" > RELEASE.previous
echo "Rolled back to ${PREVIOUS_TAG}. If migrations broke compatibility, restore the pre-deploy backup."
