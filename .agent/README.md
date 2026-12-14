# .agent

This folder is the single source of truth for humans and AI agents working on the POS CI/CD project. It says what we build, how we build it, how it runs, how agents must behave, and what is happening now.

## Reading order

1. `rules/do-and-dont.md`, `rules/workflow.md`, and `rules/agent-team.md`: hard rules. Read before any change. Add `rules/database.md` for database work.
2. `project/overview.md`: goal, users, scope.
3. `tasks/in-progress.md`: what is being worked on now.
4. The feature spec in `project/features/` for the task at hand.
5. `development/` files relevant to the change (architecture, database, API, standards).
6. `skills/README.md`: load a skill only when its procedure matches the task.

## Folders

| Folder | Answers | Changes when |
| --- | --- | --- |
| `project/` | What are we building? | Scope, flows, or features change |
| `development/` | How do we build it? | Architecture, stack, or standards change |
| `operations/` | How does it run? | Environments or pipeline change |
| `rules/` | How must the agent behave? | The team agrees on a new rule |
| `skills/` | Which step-by-step procedure fits this task? | A repeated procedure is worth writing down |
| `tasks/` | What is happening now? | Every task start and finish |

## Keeping it current

Every change that alters behavior, data, or process updates the matching file here in the same pull request. Use `skills/update-docs/SKILL.md`. Decisions with lasting impact get an ADR in `development/architecture/decisions/`.

Files marked **Status: Draft** contain assumptions that the team has not confirmed yet.
