# Skills

Step-by-step procedures. Load a skill only when the task matches its trigger; follow its steps in order. Every skill assumes `rules/do-and-dont.md` and `rules/workflow.md` apply.

| Skill | Use when |
| --- | --- |
| [create-feature](create-feature/SKILL.md) | Building a feature from a spec in `project/features/` |
| [create-api-endpoint](create-api-endpoint/SKILL.md) | Adding or changing an `/api/v1` endpoint |
| [create-migration](create-migration/SKILL.md) | Adding or changing database tables, columns, indexes, or seed data |
| [create-ui-screen](create-ui-screen/SKILL.md) | Adding or changing a Vue page or major component |
| [write-tests](write-tests/SKILL.md) | Writing unit, feature, or E2E tests |
| [code-review](code-review/SKILL.md) | Reviewing a pull request or self-reviewing before opening one |
| [security-review](security-review/SKILL.md) | A change touches auth, permissions, payments, input handling, or secrets |
| [fix-bug](fix-bug/SKILL.md) | Fixing a reported defect |
| [deploy](deploy/SKILL.md) | Deploying, rolling back, or changing the pipeline |
| [update-docs](update-docs/SKILL.md) | After any change that alters behavior, data, or process |

## Adding a skill

Create `skills/<name>/SKILL.md` with frontmatter `name` and `description` (when to use it), then add a row here. Write a skill only for a procedure that repeats.
