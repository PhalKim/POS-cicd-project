# Git workflow

## Branches

| Branch | Purpose | Deploys to |
| --- | --- | --- |
| `main` | Always releasable; protected | Staging, automatically |
| `feature/<ticket>-<short-name>` | New feature | — |
| `fix/<ticket>-<short-name>` | Bug fix | — |
| `chore/<short-name>` | Tooling, deps, docs | — |
| `hotfix/<short-name>` | Urgent production fix, branched from the latest release tag | Production after review |

Releases are tags on `main`: `v<major>.<minor>.<patch>`. A tag deploys to production after manual approval.

## Commits

[Conventional Commits](https://www.conventionalcommits.org/):

```
<type>(<scope>): <summary in imperative, max 72 chars>

<why the change was needed, if not obvious>
```

Types: `feat`, `fix`, `refactor`, `test`, `docs`, `chore`, `ci`, `perf`. Scope is the module: `sales`, `catalog`, `inventory`, `auth`, `reporting`, `settings`, `ci`.

Example: `feat(sales): add split payment for cash and KHQR`

## Pull requests

- One feature or fix per pull request; aim for under 400 changed lines.
- Title follows the commit format.
- Description: what changed, why, how it was tested, screenshots for UI changes, and linked feature spec.
- CI must pass: lint, static analysis, unit and feature tests, build.
- At least one approving review. Agents may open pull requests but never approve or merge their own.
- `.agent/` docs updated when behavior changes.
- Squash merge into `main`.
