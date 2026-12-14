# Monitoring

**Status: Draft**

## Health checks

`GET /api/v1/health` returns 200 with:

```json
{ "status": "ok", "release": "v1.2.3", "checks": { "database": "ok", "cache": "ok" } }
```

Returns 503 with `"status": "fail"` when any check fails, and logs the failing check at `error`. The cache check writes and reads a key through the default cache store, which is Redis outside tests. A queue check arrives with the first queued job. Used by deploy scripts, the load balancer, and uptime monitoring (every 1 minute).

## Logs

- Laravel logs as JSON to stdout; Docker ships them to the log store.
- Each request gets a `X-Request-Id`, included in every log line and error report.
- Log business events at `info`: sale completed, void, refund, shift closed, stock adjusted (IDs only, no personal data).
- Retention: 14 days staging, 90 days production.

## Errors

Sentry captures exceptions in backend and frontend with release tag and user ID (no names, phone numbers, or emails).

## Alerts

| Alert | Condition | Severity | Goes to |
| --- | --- | --- | --- |
| Site down | Health check fails 3 times in a row | Critical | On-call phone + team channel |
| Error spike | More than 20 errors in 5 minutes | High | Team channel |
| Queue backlog | More than 500 jobs waiting for 10 minutes | High | Team channel |
| Slow checkout | p95 `POST /sales` above 1 s for 10 minutes | Medium | Team channel |
| Disk | Above 80% used | Medium | Team channel |
| Backup failed | Nightly backup job did not succeed | High | Team channel |
| Certificate | TLS expires in under 14 days | Medium | Team channel |

## Dashboards

Requests per minute, error rate, p95 latency per endpoint, queue depth, sales per hour per branch.
