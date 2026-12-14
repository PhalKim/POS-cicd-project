# POS CI/CD Project

Point of sale system for restaurants and cafés in Cambodia (Khmer/English, USD/KHR), built with a CI/CD pipeline. Laravel 12 API + Vue 3 SPA modular monolith (ADR 0002).

Before any task, read `.agent/README.md` and follow its reading order. The hard rules in `.agent/rules/do-and-dont.md` and the steps in `.agent/rules/workflow.md` apply to every change. How agents split work, branch, commit, and review is in `.agent/rules/agent-team.md`; read `.agent/rules/database.md` before any database task. Procedures for common tasks are in `.agent/skills/README.md`.

Checks to run before saying a change is done: `vendor/bin/pint --test`, `vendor/bin/phpstan analyse`, `vendor/bin/pest`, `npm run lint`, `npm run format:check`, `npm run typecheck`, `npm run test`, `npm run build`.
