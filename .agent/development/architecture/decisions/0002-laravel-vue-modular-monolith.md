# 0002. Laravel API with Vue SPA as a modular monolith

**Status:** Accepted
**Date:** 2026-12-14

## Context

The POS needs fast delivery of CRUD and business rules, strong transactional consistency for sales and stock, and a responsive touch UI. The team is small. Hosting options in Cambodia favor standard PHP and MySQL stacks.

## Decision

- One Laravel application exposes a versioned JSON API (`/api/v1`).
- A Vue 3 + TypeScript SPA, built by Vite and served by the same app, provides the POS and back office.
- Code is split into modules (Auth, Catalog, Dining, Inventory, Sales, Reporting, Settings; Dining per ADR 0003) inside the monolith, not separate services.
- MySQL is the single database; Redis handles cache and queues.

## Alternatives considered

- **Microservices**: too much operational cost for the team size and v1 scope.
- **Inertia.js instead of a JSON API**: faster at first, but a JSON API keeps the door open for an offline client and mobile apps in later phases.
- **Next.js / Node backend**: the team has stronger Laravel experience.

## Consequences

- One deploy unit keeps CI/CD simple.
- Module boundaries must be enforced by convention and review, since the framework does not enforce them.
- Splitting a module into a service later is possible because modules communicate through actions and events.
