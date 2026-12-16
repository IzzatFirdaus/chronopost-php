# Changelog

All notable changes to this restored project. The 2018 original had no changelog; entries start from the 2026 restoration.

## [Unreleased] - v1.1.0 continued (presentation redesign)

Substantial presentation-layer redesign on `feature/1.1.0-ui-ux`, authorised by the owner after reviewing the first v1.1.0 pass.

### Redesigned
- **Homepage**: semantic shell (header/main/aside/footer); tracking made the primary action; legacy marketing block moved to the side; misleading promo removed.
- **Tracking**: `trackParcelStatus.php` and `trackParcelResult.php` rebuilt semantically; the result now shows the shipment history timeline (from `track_shipment`) and honest not-found state, with masked identities kept.
- **Logins**: staff and customer login pages rebuilt as labelled, single-purpose forms.
- **Officer overview** (`admins.php`): task-oriented landing with record counts from real queries and grouped actions.
- **Shared authenticated header**: compact branding, role-aware grouped navigation (Overview, Shipments, Reports, Manage, Account), visible auth state.
- **Decorated forms**: the 2018 bitmap box frames around the five add-forms replaced with a clean form panel.

### Accessibility and readability
- Body text raised from 11-12px to a 12-13px scale with 1.45 line height.
- 43 form labels bound across parcel, office, manager, courier and customer forms; remaining controls given ids.
- Skip link on every page, landing in main content (verified by keyboard).
- Focus-stealing `onLoad` autofocus removed from the login pages.
- Contrast failures measured and fixed (header links 3.92:1 -> 7.78:1, nav band 3.94:1 -> 13.4:1, panel titles, deliver button 3.21:1, red consignment 4:1 -> 6.54:1).
- Icon-only row links now measure 24x24 CSS px.

### Copy fixes
- "Add New Office Manager" heading on the Add Office screen corrected to "Add New Office".
- "Phone Numner" -> "Phone Number" in office and manager tables.
- Ambiguous "Click Here" links replaced with meaningful labels on six success pages.

### Privacy
- Public tracking history no longer shows `track_shipment.pShipComments`: comments can contain staff-authored text (delivery entries record the officer's username), so the page now discloses only status, location and time, taken from a prepared query scoped to the requested consignment.

### Tooling
- `scripts/ui-measure.js` rewritten: no machine-specific paths (env vars `CHRONOPOST_PLAYWRIGHT`, `CHRONOPOST_CHROMIUM`, `CHRONOPOST_BASE_URL`; browser resolution managed browser -> Chrome channel), all four roles covered with synthetic accounts, WCAG 2.2 luminance (0.04045 threshold), layered/translucent background compositing with a manual flag for background images, self-test fixtures (7/7), non-text contrast for controls, 24x24 target measurement with the inline exception evaluated, and an explicit coverage/exclusions record: 27 routes x 6 widths = 162/162 combinations.
- `scripts/bind-labels.php`: one-shot adjacent-cell label binder used for the 43 labels.

### Tests
- PHP lint 0 errors; static 29/29; auth 25/25; browser journeys 41/41; Composer validate (warnings only) and audit clean; final rendered measurement 162/162 combinations clean with contrast fixtures 7/7.
- Journey A3's PII assertion was made precise (names the sensitive strings) because history office names are not PII; it was not weakened.

### Corrective pass (final review round)
- Main landmark fixed for real: the shared header no longer opens `<main>`; each page owns one `<main id="cp-main">` around its content, verified in the rendered DOM (list pages previously had an empty landmark because the parser closed it at the table-cell boundary). Two pages without a header (search results branch, success page) got landmarks too.
- Focus indicator is now two-colour (black + yellow), measured 8.84:1 on navy navigation, 13.89:1 on the black header and 21:1 on white panels (WCAG 1.4.11, 2.4.7); the previous single orange ring failed on navy.
- `aria-current="page"` marks the current navigation destination (verified per page).
- Couriers no longer see Change password (the page is officer-only); courier Add page added to the measurement matrix.
- `scripts/ui-measure.js` is a qualification gate: non-zero exit on any unmeasured route, overflow, unnamed control, small target, contrast failure, focus-ring failure, keyboard failure or fixture failure (verified: exit 2 unreachable server, exit 0 clean). Accessible-name check rejects empty labels; screenshots captured at all six widths with a manifest.
- Documentation reconciled: focus tokens, button vocabulary, viewport inventory, route-role counts, zoom evidence scope and review status in `docs/ui-ux/`, `ARCHITECTURE.md` and `ARCHITECTURE-ESSENTIALS.md`.

### Review follow-up (independent agents, two rounds)
- Fail-open masking fixed: one-token names and comma-less addresses are now redacted, never returned whole.
- Staff navigation renders only for signed-in sessions; anonymous visitors see Staff login and Home.
- Real headings on list/edit pages and on the parcel form groups; `<main>` closed on every page.
- The measurement harness now aborts on fixture or login failure, asserts the skip target is the main landmark, compounds ancestor opacity correctly, parses `transparent`, and covers 29 routes x 6 widths = 174/174 combinations with an honest exclusion list.
- One `<main>` landmark per page: the shared header opens it, legacy pages close it; duplicate `cp-main` ids removed.
- Office list rebuilt on the `.cp-table` component (`<th>`, caption, empty state, scroll wrapper, no hover script).
- Success pages use the `cp-alert-success` component; unused components removed.
- All pages declare UTF-8 (they previously said ISO-8859-1 while emitting UTF-8).
- Focus ring colour raised to 4.67:1 on white; table header text to 13.4:1.
- Nine pages with the 2018 generic title renamed; the customer list page (officer-only) now uses the officer header.
- Couriers keep List/update and Add in navigation; the unused Office select was removed from the staff login; homepage navigation added.
- Public tracking deliberately omits the free-text shipment comment (it can carry staff-authored text); this is recorded as an accepted data-minimisation decision in `docs/ui-ux/audit-report.md`.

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
