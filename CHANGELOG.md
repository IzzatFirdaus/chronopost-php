# Changelog

All notable changes to this restored project. The 2018 original had no changelog; entries start from the 2026 restoration.

## [1.1.0] - 2026-12-16

UI/UX modernisation, accessibility and design-governance release.

### Added
- `docs/ui-ux/`: `source-review.md` (framework provenance and source-currency findings), `design-policy.md` (Chronopost's own design system) and `audit-report.md` (M4 product audit with the WCAG 2.2 AA overlay, findings register and accessibility matrix).
- `public/css/ui.css`: one design-token layer (colour, spacing, focus ring, target sizes, responsive rules) on top of the historical stylesheets.
- `scripts/ui-measure.js`: rendered measurement of horizontal overflow, unnamed form controls and sampled text contrast at 320/390/768/1280px (headless Chromium via the installed Playwright library).
- Skip-to-content link on every page, as the first focusable element.

### Changed
- All 34 full-page documents now carry `lang="en"` and a viewport meta tag, so mobile browsers render at device width.
- Responsive layout: the fixed 900px table frame now reflows; measured horizontal page overflow went from 580/510/132px (320/390/768) to **0px at every width** on the measured pages.
- Accessible names for every form control on the forms audited (tracking, both logins, registration): real `<label for>` elements, a visually hidden label where the visible text sits outside the cell.
- Every control reaches the WCAG 2.5.8 24x24 CSS px minimum target; focus is visible everywhere (3px `:focus-visible` outline).
- An empty, nameless `<a>` removed from the officer header, and its unbalanced table cell repaired.

### Fixed
- Homepage never loaded `mystyle.css`, so it had none of the shared styles; it now loads `aalpha.css` plus the new `ui.css`.
- Long words no longer force a ~400px minimum table width at 320px (`overflow-wrap: anywhere` under 480px).

### Documentation
- `PRD.md` §14-16 updated for the v1.1.0 UI/UX scope; `ARCHITECTURE.md` records the UI layer; `ARCHITECTURE-ESSENTIALS.md` and `AGENTS.md` carry the accessibility verification requirements.

## [Unreleased] - 2026 restoration

### Added
- `public/` document root with `scripts/router.php`, so configuration, vendor code, tests, database scripts and historical material are not reachable over HTTP.
- `scripts/r10-journeys.js` browser qualification (41 journeys) and `scripts/Start-Chronopost.ps1` / `scripts/Stop-Chronopost.ps1`.
- `session.php` CSRF helpers wired into every state-changing form, with server-side `csrfCheck()` in `processParcel.php` and token checks on the "mark delivered" links.
- `e()` output-escaping helper, applied to data shown in tracking, search and list pages.
- `database/schema.sql` (six historical tables, original keys) and `database/seed.sql` (fictional Malaysian demo data, bcrypt logins).
- `config.example.php` configuration template.
- `tests/static-checks.php` and `tests/auth-checks.php`.
- `README.md`, this `CHANGELOG.md` and `RESTORATION.md`.
- Local notification logging (`notifications.log`) when e-mail is disabled.

### Fixed
- Duplicate `checkUser()`/`isUser()` definitions in `lib.php` and `lib3.php` that would fatal at runtime; authentication now lives only in `lib3.php`.
- Customer login (`loginUserParcel.php`) called the staff `checkUser`; it now calls `checkCustomer`, and lands on the tracking page instead of a staff-only page.
- Courier (dispatch) login could never run; `loginParcel.php` now falls back to `checkCourier`.
- Courier sessions passed the shared login guard and could open officer-only management pages; `isUser()` is officer-only again, with `isCourier()` and `isStaff()` for their own scopes.
- Mark-delivered changed data through a GET link; it is now a POST form whose handler rejects non-POST requests.
- Notification log sat inside the web root and could be downloaded; it is written above the web root by default and no longer records e-mail addresses.
- Redirects did not exit immediately; session guards now terminate the request.
- Parcel registration dropped the sender and receiver e-mail columns, so notifications could never be sent.
- Admin menu never rendered (`user_type` was never set); it is now shown to logged-in officers.
- Missing `arrow_white.gif` asset references replaced with the existing `arrow_right.gif`.
- `MYSQL_NUM` -> `MYSQLI_NUM` for PHP 8.
- Unreachable change-password page linked from the admin header.
- `searchParcelEdit.php` pointed at a missing script and a case-mismatched file name.
- `mysqli_connect()` failure now shows the friendly message instead of an uncaught exception.
- `addParcelOffice.php` and `addParcelCourier.php` had no access guard; they now require an officer and a staff/courier session respectively.
- `userProfile2.php` still printed unescaped database values; all outputs are escaped now.
- Mark-delivered now records the delivery in `track_shipment` history and is a no-op when the parcel is already delivered.
- Internal include-only files (`lib3.php`, `session.php`, `dB.php`, `helper.php`, headers) were directly executable over HTTP; the router now returns 404 for them.
- Delivery form was nested inside the status-update form, so the browser dropped it and its button submitted the wrong form; the delivery form now sits outside it.
- Customer had no logout affordance on the landing page; a logout link shows while a customer session is active.
- `css/style.htm` references (file never existed) and a `http://localhost/...` absolute script URL corrected.
- Invalid `type="userPass"` password input corrected to `type="password"`.
- The 2018 Google Analytics snippet is neutralised (original kept under `historical/legacy-prototypes/`).

### Fixed after independent review (R13)
- Stored XSS: every database value printed by `editParcelCourier.php`, `userProfile2.php`, `searchParcelCourier.php` and `loginUserParcel.php` now goes through `e()`.
- Every state-changing `processParcel.php` action now rejects non-POST requests (405) with a CSRF check; previously a GET could still execute the handler.
- Mark-delivered is a single conditional `UPDATE ... WHERE pStatus NOT IN ('Delivered','Completed')`; history is written only when a row actually changed, and `Completed` parcels are no longer re-delivered.
- `dB.php` now captures affected rows from the prepared statement (`mysqli_stmt_affected_rows`), because connection-level `mysqli_affected_rows()` returns -1 after prepared statements.
- `pDelDate` is set when the parcel is delivered (nullable in the schema) instead of at registration.
- Change password now requires the current password.
- Login page helper dependency fixed: `e()`, `maskName()`, `maskAddress()` moved to `lib3.php`, which every page loads, removing a duplicate-definition fatal risk.
- Logout expires the session cookie in addition to destroying the session.
- Router returns 404 for a null byte in the path instead of a 500.
- Removed deprecated `mt_srand()` calls, dead code in `courierParcelList.php`/`loginParcel.php`, meaningless `GROUP BY` clauses, and an unclosed table cell.

### Changed (UI/UX and accessibility)
- Every page titled "Admin" now has a descriptive title ("Chronopost - Shipment List" etc.).
- Decorative images carry `alt=""`; the delivery button asks for confirmation before submitting.
- Login forms gained a password visibility toggle.
- Fixed a stray debug echo in `searchParcelCourier.php`.
- Product, architecture and agent-governance documents added: `PRD.md`, `ARCHITECTURE.md`, `ARCHITECTURE-ESSENTIALS.md`, `AGENTS.md`, `CLAUDE.md`.

### Security
- Removed hardcoded Gmail SMTP credentials from `helper.php`.
- Removed the 2018 authentication bypass (the `$password = ''` assignment and hardcoded staff/dispatch logins).
- Plaintext passwords replaced by `password_hash()`/`password_verify()`.
- SQL injection removed: every query uses prepared statements.
- Hardened session cookies (HttpOnly, SameSite=Lax, strict mode) and session ID regeneration on login.
- Excluded `lib4.php` (unreferenced, contained the bypass) from the active application; preserved in `historical/legacy-prototypes/`.
- Least-privilege guards: `isUser()` (officer), `isCourier()`, `isStaff()`; mark-delivered is POST-only; the notification log is written outside the web root.
- Public tracking by consignment number now shows masked sender/receiver names and first address segments, with no phone numbers or e-mail addresses.

### Documentation
- Consolidated the original workspace into `historical/`, with a SHA-256 manifest (`historical/manifests/`).
- Removed the unused legacy `php-cs-fixer` dev dependency from `composer.json` (its locked chain requires PHP < 7.3); `composer.lock` still lists it until regenerated online.
