---
name: code-review
description: Review a pull request or your own change against project standards and the feature spec. Use before opening a pull request and when asked to review one.
---

# Code review

## Steps

1. **Understand the intent.** Read the pull request description and the linked feature spec. Write down in one sentence what the change should do.
2. **Read the whole diff.** Note files changed outside the expected modules.
3. **Check correctness first.** Trace the main path and each edge case in the spec through the code. Look hardest at money math, stock changes, transactions, and permission checks.
4. **Go through `checklist.md`.** Mark each item pass, fail, or not applicable.
5. **Run it.** Check out the branch, run the tests, and exercise the change (API call or screen) when the risk warrants it.
6. **Write findings.** For each problem: file and line, what is wrong, why it matters, and the smallest fix. Label each as **blocking**, **should fix**, or **nit**.
7. **Security.** If the change touches auth, permissions, payments, or input handling, also run `security-review/SKILL.md`.

## Rules

- Review the code, not the author.
- Do not approve with blocking findings open.
- Agents may review but never approve their own pull request.
