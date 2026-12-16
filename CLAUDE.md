# CLAUDE.md: Claude-specific guidance

`AGENTS.md` is the authoritative shared instruction document for this repository. Read it first, together with `PRD.md` and `ARCHITECTURE-ESSENTIALS.md`. This file adds only what is specific to Claude-based agents and must not contradict `AGENTS.md`.

## Reading order

1. `AGENTS.md` (shared rules)
2. `PRD.md` (product scope)
3. `ARCHITECTURE-ESSENTIALS.md` (constraints)
4. `ARCHITECTURE.md`, `README.md`, `RESTORATION.md`, `CHANGELOG.md` when the task touches them

## Project in one paragraph

Chronopost is a restored 2018 UTM diploma project: a procedural PHP + MySQLi parcel tracker. The historical design is deliberately preserved, so your job is usually a small, surgical change inside an old codebase, not a redesign.

## Working style for this repository

- Prefer evidence over assumption: read the file, run the command, quote the result.
- Make the smallest diff that actually fixes the root cause; do not refactor surrounding code.
- Keep the 2018 procedural style (plain functions, page-per-URL, inline HTML).
- If output from the database or the request is printed, it must pass through `e()`.
- If SQL contains request data, it must be a prepared statement via `dbQuery()`.
- If an action writes, it must be POST with a CSRF token.
- Verify security and regressions after each material change: `php -l`, `php tests/static-checks.php`, `php tests/auth-checks.php`, and the browser journeys when UI or routing changed.
- Do not migrate to a framework or invent requirements; the customer-profile story was rejected in 2018 and stays out.

## Long-context caution

When context is compacted, re-read `AGENTS.md` and `ARCHITECTURE-ESSENTIALS.md` before continuing; do not rely on remembered summaries of the rules.
