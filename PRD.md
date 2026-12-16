# Chronopost / Online Parcel Tracker: Product Requirements Document

## 1. Product overview

Chronopost is a server-rendered parcel tracking and courier management application written in procedural PHP with MySQLi/MariaDB. It was built in 2018 as a diploma coursework project and is preserved and restored in this repository. It has two faces:

- a **public face**: anyone can track a consignment number and see its status history;
- a **staff face**: officers register and manage parcels, offices, couriers and customers; couriers (dispatch) work the parcel lifecycle; customers can register and log in.

This PRD describes what the application actually does in this repository (verified against the source), not what a modern courier product might do.

## 2. Historical background

- Institution: Universiti Teknologi Malaysia (UTM), Diploma programme, subject DDWC3723 Software Development.
- Group 12, Section 39; development July-October 2018 under Agile/Scrum (three sprints). The owner reports being Project Leader and Lead Developer.
- Original stack: procedural PHP, MySQLi, MariaDB/MySQL, HTML, CSS, JavaScript, Composer, PHPMailer, league/oauth2-client, Guzzle.
- Deliverables in 2018 included a Software Development Plan, Software Requirement Specification (SRS), design documents, Product Backlogs, a User Manual and sprint submissions.
- The 2018 submission archive is preserved privately under `historical/archives/` (not published). A sanitised summary lives in `docs/history/project-history.md`.

## 3. Problem statement

A small courier operation needs one system where:

1. the public can find out where a parcel is, without an account;
2. staff can record parcels and the organisations involved (offices, couriers, customers);
3. couriers can move each parcel through its lifecycle and record history;
4. delivery is recorded once and audibly.

The 2018 code solved this functionally but with security defects (SQL injection, plaintext passwords, an authentication bypass, hardcoded SMTP credentials, unescaped output). The 2026 restoration keeps the application recognisable while making it safe to run and honest to document.

## 4. Product objectives

- Preserve the 2018 application's architecture and features as historical work.
- Make it run on current PHP (8.2+) and MariaDB.
- Remove exploitable security defects without redesigning the product.
- Replace real personal data with synthetic demonstration data.
- Provide reproducible setup, tests and documentation.

## 5. Intended users and actors

| Actor | Description | Access |
|---|---|---|
| Public visitor | Anyone, unauthenticated | Homepage, parcel tracking by consignment number |
| Customer | Registered customer (`track_user`) | Login, then public tracking; logout |
| Officer (staff) | Courier-company employee (`track_officer`) | All staff management pages plus the parcel workflow |
| Courier (dispatch) | Delivery rider/driver (`track_dispatch`) | Parcel workflow pages only (list, edit, status, deliver) |
| Administrator | Not modelled | No role column exists in the historical schema; every officer sees the admin menu |

## 6. User needs

- A sender, receiver or bystander wants the parcel's current status and history from a consignment number alone.
- An officer wants to add parcels and keep office, courier, customer and officer records.
- A courier wants to see assigned parcels, add status updates and confirm delivery.
- A customer wants to register an account and log in to track parcels.
- Whoever operates the deployment wants credentials and data kept out of the web root and out of version control.

## 7. Core user journeys

1. **Track a parcel**: visitor opens the tracking page, enters a consignment number, sees status, history and masked identities; a wrong number shows "not found".
2. **Officer registers a parcel**: logs in, fills the parcel form (sender/receiver, type, weight, payment, freight, mode), the system generates a consignment number, and the parcel appears in lists.
3. **Courier updates a parcel**: logs in, opens the parcel from the courier list, changes status, optionally adds a history entry.
4. **Courier marks delivery**: from the edit page, a POST form marks the parcel Delivered; delivery date is set and a history row is written; repeating it is a no-op.
5. **Officer maintains records**: adds offices, managers (officers), couriers (dispatch) and customers; edits customer profiles; searches parcels.
6. **Customer registers/logs in**: creates an account with CSRF-protected form, logs in and lands on tracking.
7. **Officer changes password**: provides current password, new password and confirmation.

## 8. Functional requirements

Legend: **[O]** original 2018 behaviour documented by the source and history; **[R]** repaired historical functionality; **[C]** reconstructed from documentation; **[X]** rejected in 2018 or excluded; **[N]** new 2026 restoration improvement.

### 8.1 Public
- FR1 [O] Homepage introducing the service.
- FR2 [O] Track by consignment number with status history.
- FR3 [O] "Not found" message for unknown numbers (escaped output).
- FR4 [N] Public tracking masks sender/receiver names and address segments and never shows phone numbers or e-mail addresses.

### 8.2 Customer
- FR5 [O] Customer registration (`addNewUser.php`).
- FR6 [R] Customer login against `track_user`; lands on the tracking page.
- FR7 [R] Logout affordance while a customer session is active.
- FR8 [X] Customer profile management: the 2018 SRS lists it as rejected; not restored (staff-side profile editing still exists).

### 8.3 Officer (staff)
- FR9 [O] Login at `loginParcel.php`.
- FR10 [O] Register parcels with auto-generated consignment number.
- FR11 [O] List, search, edit and report parcels.
- FR12 [O] Add offices, managers, couriers, customers (`addParcelOffice.php`, `addNewManager.php`, `addParcelCourier.php`, `addNewUser.php`).
- FR13 [O] List customers and edit a customer profile (`userProfile.php`, `userProfile2.php`).
- FR14 [R] Change own password, requiring the current password.
- FR15 [R] Admin menu visible to logged-in officers.
- FR16 [N] Officer-only guards on all management pages, enforced server-side.

### 8.4 Courier (dispatch)
- FR17 [R] Courier login shares `loginParcel.php` (falls back to `checkCourier`).
- FR18 [O] Courier parcel list, edit and status update (`courierParcelList.php`, `editParcelCourier.php`).
- FR19 [R] Mark delivered is a POST-only action with CSRF token, a conditional update, delivery date and a history row; duplicates are no-ops.
- FR20 [N] Couriers cannot reach officer-only management pages even by URL.

### 8.5 Cross-cutting
- FR21 [N] Every state-changing action is POST with a CSRF token; GET is rejected (405).
- FR22 [N] Internal include-only PHP files are not served over HTTP (router 404).
- FR23 [O] Optional e-mail notification on parcel events; disabled by default, logged locally outside the web root.

## 9. Non-functional requirements

- NFR1 Procedural PHP 8.2+, no framework; recognisable 2018 structure.
- NFR2 Runs with `php -S ... -t public scripts/router.php`; document root is `public/` only.
- NFR3 Configuration, vendor code, tests, database scripts and historical material stay outside the document root.
- NFR4 Reproducible install: `composer install` from a committed `composer.lock` (PHPMailer 7.5.0).
- NFR5 Automated checks: `tests/static-checks.php`, `tests/auth-checks.php`, browser journeys in `scripts/r10-journeys.js`.
- NFR6 Portability: Windows/Unix, Git Bash or PowerShell documented commands.
- NFR7 No external network calls at runtime beyond the optional SMTP mail.

## 10. Security requirements

- SR1 Prepared statements for every query carrying request data.
- SR2 Passwords stored with `password_hash()` and checked with `password_verify()`.
- SR3 No authentication bypass; explicit empty-credential rejection.
- SR4 Session cookies HttpOnly, SameSite=Lax, strict mode, regenerated on login; logout destroys session and cookie.
- SR5 CSRF token on every state-changing form and server-side check.
- SR6 Output escaped with `e()` (`htmlspecialchars`, ENT_QUOTES, UTF-8).
- SR7 Server-side role guards: `isUser()` officer, `isCourier()`, `isStaff()`, `isCustomer()`.
- SR8 No secrets in the repository; `config.php` is git-ignored and outside the web root.
- SR9 Notification log written outside the web root, without e-mail addresses.
- SR10 Mark-delivered is POST-only, transactional, idempotent.

## 11. Accessibility requirements

- AR1 Preserve the 2018 look; forms keep labels and ALT text from the original markup.
- AR2 Keyboard-operable forms and links; no JavaScript-only navigation paths required for core flows.
- AR3 Target WCAG 2.2 AA where applicable, but **no formal accessibility certification is claimed**: the 2018 markup predates it and only limited automated checks were run.

### 11.1 v1.1.0 accessibility objectives

- AR4 Every page declares its language and scales to the device width (viewport meta), so mobile browsers do not zoom out.
- AR5 Every form control on audited forms has a programmatic accessible name.
- AR6 No page requires horizontal scrolling at 320 CSS px.
- AR7 Every keyboard-focusable control shows a visible focus indicator, and a skip link bypasses repeated navigation.
- AR8 Every control meets the WCAG 2.5.8 AA 24×24 CSS px minimum target size.
- AR9 Status and errors are never communicated by colour alone.
- AR10 These objectives are verified by measurement (`scripts/ui-measure.js`, keyboard passes) and recorded in `docs/ui-ux/audit-report.md`; screen-reader and real-user verification are explicitly out of reach and documented as unmeasured.

## 12. Database requirements

- Six historical tables preserved: `track_courier`, `track_dispatch`, `track_office`, `track_officer`, `track_shipment`, `track_user`.
- Original primary keys and AUTO_INCREMENT behaviour kept (`database/schema.sql`).
- No foreign keys were added; `track_shipment.cid` references `track_courier.cid` by application convention only (as in 2018).
- Password columns widened to varchar(255) for hashes.
- `track_courier.pDelDate` is nullable and set on delivery.
- Synthetic demonstration data only (`database/seed.sql`); historical dumps are never imported.

## 13. Acceptance criteria

- AC1 Tracking works for a seeded consignment and shows masked identities.
- AC2 Officer, courier and customer logins succeed with demo accounts; role denials enforced.
- AC3 Parcel registration, status update, delivery and password change work end to end.
- AC4 Duplicate delivery changes nothing.
- AC5 Static checks 29/29 and auth checks 25/25 pass; browser journeys 41/41 pass.
- AC6 Internal PHP files, `config.php`, `vendor/`, `.git/` and traversal attempts return 404 over HTTP.
- AC7 A clean copy installs and runs with a fresh database.

## 14. Out of scope

- Customer profile management (rejected in 2018).
- Real e-mail delivery in development (SMTP optional, disabled by default).
- Payment processing, maps, SMS, mobile apps, public APIs.
- Multi-tenant or cloud deployment, Docker requirement.
- Historical data migration.
- Formal accessibility or security certification.

## 15. Known limitations

- No role column: every officer sees the admin menu; the least-privilege model is a reconstruction.
- No record-level parcel scoping per office/courier (the schema has no ownership column).
- Public tracking still shows shipment attributes (tracking number, type, weight, freight, status, comment); only identities are masked.
- Login forms carry no CSRF token (login CSRF only).
- `courierParcelStatus.php` is an unreferenced 2018 template kept for fidelity.
- Browser journeys run headless through the Playwright library (Playwright MCP was not activated).
- No rate limiting or bot protection.
- UI/UX (v1.1.0): the 2018 table-based page structure is preserved; layout tables were not converted to semantic HTML on untouched pages. Client-side validation is still the original `alert()`-based JavaScript. Screen-reader behaviour, 200% text resize, full-page contrast and real-user testing remain unmeasured (see `docs/ui-ux/audit-report.md`).

## 16. Future improvements

- A role column and per-office parcel scoping.
- Rate limiting on login and registration.
- HTTPS deployment with `Secure` cookies.
- Optional customer parcel dashboard (needs the rejected story to be reconsidered).

## 17. Requirements traceability

| 2018 source | This PRD | Disposition |
|---|---|---|
| SRS user stories US1 (customer sees parcel list), tracking, staff modules | FR2, FR5-FR19 | Preserved/restored |
| SRS "MANAGE CUSTOMER PROFILE DETAILS" | FR8 | Rejected in 2018; not restored |
| Backlog admin role | §5 Administrator row | Not modelled (no role column) |
| 2018 login bypass and plaintext passwords | SR2, SR3 | Removed 2026 |
| 2018 SQL string building, unescaped output | SR1, SR6 | Remediated 2026 |
