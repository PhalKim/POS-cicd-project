#!/usr/bin/env bash
# Poll the health endpoint until it returns HTTP 200 or the timeout passes.
# Usage: health-check.sh <base_url> [timeout_seconds]
set -euo pipefail

BASE_URL="${1:?Usage: health-check.sh <base_url> [timeout_seconds]}"
TIMEOUT="${2:-60}"
DEADLINE=$(( $(date +%s) + TIMEOUT ))

while (( $(date +%s) < DEADLINE )); do
  status=$(curl -s -o /dev/null -w '%{http_code}' --max-time 5 "${BASE_URL%/}/api/v1/health" || true)
  if [[ "$status" == "200" ]]; then
    echo "Healthy: ${BASE_URL}"
    exit 0
  fi
  echo "Waiting for health check (last status: ${status:-none})..."
  sleep 3
done

echo "Health check failed after ${TIMEOUT}s: ${BASE_URL}" >&2
exit 1
