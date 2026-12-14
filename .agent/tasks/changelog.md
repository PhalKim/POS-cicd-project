# Changelog

Newest first. One entry per merged change that affects behavior, data, process, or these docs. Say what changed and why.

Format: `## YYYY-MM-DD` then bullets `- <type>(<scope>): <what> — <why>`.

## 2026-12-14

- feat(ci): scaffolded the Laravel 12 + Vue 3 + TypeScript app with Docker Compose, GitHub Actions CI, `/api/v1/health`, `Money` helpers (paying either displayed total, USD or rounded KHR, is enough), and Khmer/English i18n — completes most of roadmap phase 0 so features can be built and tested.
- docs(agent): retargeted the project to restaurants: tables, orders, kitchen tickets, modifiers, service charge, waiter and kitchen roles, ADR 0003, and the table-ordering spec (Draft) — the product owner chose restaurants as the first market.
- docs(rules): added the agent team workflow, database rules, and pull request template — the owner supplied them as team policy.

- docs(agent): created the `.agent` knowledge base with project, development, operations, rules, skills, and tasks — gives humans and AI agents one source of truth before the app is scaffolded.
- docs(architecture): proposed Laravel API + Vue SPA modular monolith (ADR 0002) — fits team skills, hosting in Cambodia, and transactional sales and stock.
