# Database rules

Read before any database-related work. Conventions for names and columns are in `development/database/conventions.md`; the `create-migration` skill holds the procedure.

- Assign a Database Agent and an independent Database Reviewer.
- Never run production database changes automatically. Use isolated development or test databases and check the connection target before running commands.
- Never expose credentials or production customer data. Use sanitized fixtures.
- Use parameterized queries or ORM bindings. Avoid SQL injection and N+1 queries.
- Use version-controlled migrations. Assess backward compatibility, locking, table size, indexes, constraints, and data integrity.
- Prefer reversible migrations. Document rollback and backup or restore needs. Do not assume a rollback can recover deleted data.
- Get explicit approval for destructive operations, bulk updates, schema drops, and production deployment.
- Test migrations and rollback in non-production where safe. Review query plans in an approved environment.
- Report migration impact, validation results, risks, and deployment sequence on the pull request. People approve and run production changes separately.
