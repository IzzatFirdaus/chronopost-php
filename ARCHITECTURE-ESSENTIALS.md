# Chronopost: Architecture Essentials

Quick reference. Full detail: [ARCHITECTURE.md](ARCHITECTURE.md). Product scope: [PRD.md](PRD.md).

## Technology stack

- PHP 8.2+ (tested 8.5.13), procedural, no framework, no ORM, no template engine.
- MariaDB/MySQL via MySQLi (tested MariaDB 12.3.3).
- Composer with PHPMailer 7.5.0 as the only runtime dependency.
- HTML/CSS/JavaScript form validation only. Tests: plain PHP scripts plus a Node Playwright journey script.

## Architectural boundaries

- Document root is `public/` only. Everything else (config, vendor, tests, database scripts, historical material) is above it and never HTTP-reachable.
- `scripts/router.php` serves only real files inside `public/` and returns 404 for internal include-only files and traversal.
- One write endpoint: `public/processParcel.php` (dispatcher).

## Directory structure

```
public/            application pages + shared libs (document root)
scripts/           router.php, Start/Stop PowerShell, r10 browser journeys
database/          schema.sql, seed.sql (synthetic data only)
tests/             static-checks.php, auth-checks.php, support/mysqli-stub.php
docs/history/      sanitised project history
historical/        private originals (git-ignored, never published)
config.php         local credentials (git-ignored, outside public/)
```

## Database entities

`track_courier` (parcels, PK cid), `track_shipment` (history, PK id, cid), `track_office` (PK id), `track_officer` (staff accounts), `track_dispatch` (courier accounts), `track_user` (customers). No foreign keys; relationships are by value and enforced only by the application.

## Authentication model

Three credential stores, each checked with `password_verify()` against bcrypt hashes:
- officer (`track_officer`) via `checkUser()`
- courier (`track_dispatch`) via `checkCourier()`
- customer (`track_user`) via `checkCustomer()`

Login sets session variables and regenerates the session ID.

## Authorisation rules

| Guard | Admits | Used for |
|---|---|---|
| `isUser()` | officer session | management pages |
| `isStaff()` | officer or courier | parcel workflow |
| `isCourier()` | courier session | courier management |
| `isCustomer()` | customer session | customer-only pages |

No role column exists: roles equal session type. Guards run server-side at the top of pages.

## Security invariants

1. Every request value in SQL goes through `dbQuery($sql, $params)` prepared statements.
2. Every printed request/database value goes through `e()`.
3. Every state-changing action is POST with a CSRF token (`csrfField()` in forms, `csrfCheck()` server-side; GET -> 405).
4. Mark-delivered is transactional and idempotent (`Delivered`/`Completed` are terminal).
5. Passwords are bcrypt hashes; password change requires the current password.
6. Session cookies are HttpOnly, SameSite=Lax, strict mode; logout destroys session and cookie.
7. No secrets in the repo; `config.php` stays out of Git and out of `public/`.
8. The notification log is written outside the web root and never contains e-mail addresses.

- One `<main>` landmark per page, owned by the page (never opened inside the shared header or a table cell), targeted by the header's skip link.
- Exactly one shared navigation: `headerParcel.php` (role-aware; officer-only links hidden from couriers but still guarded server-side).
- No framework, no build step, no new dependency.

## Coding conventions

- Procedural functions, snake/lower camel names as in 2018 (`checkUser`, `addCons`).
- Pages: includes first (`session.php`, `dB.php`, `lib.php`), guard next, query, then HTML.
- Helpers live once: auth and `e()`/mask helpers in `lib3.php`; DB access in `dB.php`.
- Prepared statements only; no string-interpolated SQL with request data.
- Escape at output; validate at the boundary.

## Implementation constraints

- Keep the 2018 file layout and page names.
- Do not add frameworks, build steps or Docker requirements.
- Do not alter the six-table schema without recording why.
- Do not import historical data or real credentials.
- Demo data stays synthetic.

## Testing requirements

After any change:
- `php -l` on changed files
- `php tests/static-checks.php` (29 checks)
- `php tests/auth-checks.php` (25 checks)
- browser journeys `node scripts/r10-journeys.js <evidence-dir>` when UI or routing changes (41 journeys, server running)

UI/UX changes additionally follow `docs/ui-ux/design-policy.md`, and rendered measurements are taken with `node scripts/ui-measure.js <evidence-dir>`: no page may overflow horizontally at 320px, every control keeps a visible focus ring and a >= 24px target, and every audited form control keeps an accessible name. Findings and unmeasured items go in `docs/ui-ux/audit-report.md`; a rendered claim without a measurement is not a pass.

## Prohibited architectural changes

- Adding a framework or ORM.
- Moving the document root away from `public/` or serving the repo root.
- Reintroducing `lib4.php` or the 2018 bypass code.
- Widening public tracking to show identities.
- Merging the three credential stores into one without an owner decision.
- Adding foreign keys or role columns without an owner decision.
