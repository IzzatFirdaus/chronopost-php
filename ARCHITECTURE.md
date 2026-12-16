# Chronopost / Online Parcel Tracker: Architecture

This document describes the architecture as implemented in this repository. It is a procedural PHP application on purpose: the 2018 architecture is the product being preserved, and the restoration keeps it recognisable.

## 1. System architecture

### 1.1 Overall shape

Classic server-rendered PHP: each URL maps to a PHP page that includes shared libraries, queries MariaDB through a thin MySQLi wrapper, and prints HTML. There is no framework, no ORM, no template engine and no client-side application; JavaScript is limited to small form validations.

```
Browser (HTML forms, links, small JS validators)
   |
   v
PHP built-in server: php -S 127.0.0.1:8080 -t public scripts/router.php
   |
   +-- scripts/router.php       gate: serves only real files inside public/,
   |                            refuses internal include-only files (404)
   |
   +-- public/*.php             pages (entry points)
   |     include session.php -> dB.php -> lib.php -> lib3.php
   |     forms post to processParcel.php
   |
   +-- public/processParcel.php dispatcher for state-changing actions
   |
   +-- public/dB.php            mysqli wrapper: dbQuery($sql, $params), fetch helpers
   +-- public/session.php       hardened session + CSRF helpers
   +-- public/lib3.php          e()/mask helpers, auth checks, role guards
   +-- public/helper.php        PHPMailer e-mail notification / local log
   |
   v
MariaDB (isolated dev instance, 127.0.0.1:3307) chronopost_dev
```

### 1.2 Application entry points

- Web entry points: every page in `public/` (36 PHP entry pages; 44 PHP files including the 8 include-only components). `public/index.php` is the homepage.
- Form targets: `public/processParcel.php` for all writes.
- Operational entry points: `scripts/Start-Chronopost.ps1`, `scripts/Stop-Chronopost.ps1` (PowerShell), `scripts/router.php` (server router).
- CLI entry points: `tests/static-checks.php`, `tests/auth-checks.php`, `scripts/r10-journeys.js` (Node + Playwright).

### 1.3 HTTP routing

The router (`scripts/router.php`) is the deployment boundary when using the PHP built-in server:

1. Decode the request path; reject a null byte with 404 (realpath would throw on PHP 8).
2. `/` serves `index.php`.
3. Otherwise resolve the path against the realpath of `public/`. A request is served only if it resolves to a real file strictly inside `public/` and its basename is not on the internal deny-list (`lib.php`, `lib2.php`, `lib3.php`, `dB.php`, `session.php`, `helper.php`, `headerParcel.php`, `headerUserParcel.php`).
4. Everything else: 404.

Under Apache or nginx the same guarantees require equivalent rules (the router is not used there); see §9.

### 1.4 Procedural organisation and shared libraries

| File | Responsibility |
|---|---|
| `public/session.php` | Session bootstrap (strict mode, HttpOnly, SameSite=Lax), `csrfToken()`, `csrfField()`, `csrfCheck()` |
| `public/dB.php` | Connection from `config.php`, `dbQuery($sql, $params)` with prepared statements, fetch/affected-rows helpers, `dbLastAffected` capture |
| `public/lib.php` | 2018 utility helpers (random ID generation, misc) plus `require` of lib3 |
| `public/lib2.php` | Legacy helper copy kept for historical pages (`get_rand_id2`) |
| `public/lib3.php` | The single authentication implementation (`checkUser`, `checkCustomer`, `checkCourier`), guards (`isUser`, `isCourier`, `isStaff`, `isCustomer`), and output helpers `e()`, `maskName()`, `maskAddress()` |
| `public/helper.php` | `sendMail()` via PHPMailer when SMTP is configured, otherwise `logNotification()` to a file outside the web root |
| `public/headerParcel.php`, `headerUserParcel.php` | Shared HTML headers/menus (include-only) |
| `public/processParcel.php` | Dispatcher plus handlers for all writes |

### 1.5 Authentication and authorisation

- Three credential stores: `track_officer` (staff), `track_dispatch` (courier), `track_user` (customer). All use `password_hash()`/`password_verify()`.
- `loginParcel.php` tries `checkUser()` then falls back to `checkCourier()`; `loginUserParcel.php` calls `checkCustomer()`.
- On success each check sets session variables: `user_name`/`officer_id`/`office`/`user_type` for officers, `courier_name`/`courier_id`/`office` for couriers, `customer_name`/`customer_id` for customers, and regenerates the session ID.
- Guards redirect to a login page when the required session variable is absent:
  - `isUser()`: officer only (management pages).
  - `isStaff()`: officer or courier (parcel workflow).
  - `isCourier()`: courier only (courier-management pages).
  - `isCustomer()`: customer.
- There is no role column; roles are implicit in which session type exists. Every officer therefore sees the admin menu.

### 1.6 Session lifecycle

`session.php` starts one strict session per request; login calls `session_regenerate_id()`; logout (`processParcel.php` `logOut()`) clears `$_SESSION`, expires the cookie with matching path/domain/secure/httponly/samesite attributes, and calls `session_destroy()`.

### 1.6.1 Presentation layer (v1.1.0)

The pages remain server-rendered procedural PHP; the presentation layer changed without touching routing, authentication or business logic:

- `public/css/ui.css` is loaded after the historical stylesheets on every full page. It defines CSS custom-property tokens (colour, spacing, typography, focus), component classes (panels, headings, buttons, form controls, alerts, status words, `.cp-table`, empty/error states, timeline, facts, stats), a two-colour `:focus-visible` indicator (black inner ring plus yellow outer ring, because no single colour reaches 3:1 on both white and navy), 24×24 minimum targets, fluid images, a responsive rule set and skip-link/visually-hidden utilities.
- `lang="en"` and a `width=device-width` viewport on every page; UTF-8 declared everywhere.
- Form controls carry meaningful `<label for>` names (the harness treats an empty label as no label).
- **Main landmark ownership**: the shared header `headerParcel.php` never opens `<main>`; each page owns exactly one `<main id="cp-main">` around its real content, and the skip link in the header targets it. This was a corrective pass: an earlier version opened `main` inside a table cell in the header, and the HTML parser closed it at the cell boundary, leaving the landmark empty on list pages (verified in the rendered DOM).
- The shared header renders a compact brand bar, account actions (role-dependent: the officer-only Change password link is hidden from couriers) and a grouped, role-aware navigation with `aria-current="page"` on the current destination.
- Design decisions and their evidence live in `docs/ui-ux/`; the measurement harness is `scripts/ui-measure.js`, which is a qualification gate (non-zero exit on any measured defect) and covers 30 route-role scenarios × 6 widths with authenticated sessions.

The historical inline styles and layout tables remain on pages outside the redesigned set. This is deliberate and documented: the presentation was modernised where evidence showed a defect, without rewriting working 2018 pages.

### 1.7 CSRF protection

- `csrfField()` (a hidden `csrf_token` input) is placed in every state-changing form.
- `processParcel.php` enforces, for every action except `logOut`: HTTP method POST (otherwise 405) and `csrfCheck()` (403 on mismatch, compared with `hash_equals`).
- Login forms carry no token (login CSRF is accepted; see PRD §15).

### 1.8 Database interaction

All queries go through `dbQuery($sql, $params)`. With parameters it prepares a statement, binds them as strings, executes, and records `mysqli_stmt_affected_rows()` (connection-level affected rows is unreliable after prepared statements). Without parameters it runs a plain query (used for static SQL such as `START TRANSACTION`/`COMMIT`). Fetch helpers: `dbFetchAssoc`, `dbFetchArray`, `dbFetchRow`, `dbNumRows`, `dbInsertId`, `dbAffectedRows`, `dbFreeResult`, `dbSelect`.

### 1.9 E-mail notification architecture

`helper.php` sends a status notification with PHPMailer only when `$smtpHost`, `$smtpUser` and `$smtpPass` are configured in `config.php`. Otherwise it appends the notification to `$notificationLogPath` (default: outside the web root), without e-mail addresses. No mail is sent in the documented local setup.

### 1.10 Error handling and configuration

- `dB.php` catches the connection failure and shows a friendly message.
- Query preparation/execution failures stop with a generic message; details go to the PHP error log, which lives outside the web root.
- `config.php` (git-ignored, outside `public/`) defines `$dbHost`, `$dbPort`, `$dbUser`, `$dbPass`, `$dbName`, `$appBaseUrl`, SMTP settings and optional `$notificationLogPath`. `config.example.php` is the tracked template.

## 2. Database architecture

Six InnoDB tables in `database/schema.sql`, restored from the 2018 dump structure with no historical rows.

### 2.1 Table responsibilities

| Table | Responsibility | PK |
|---|---|---|
| `track_courier` | One row per parcel: sender/receiver contact data, parcel attributes, current status, delivery date | `cid` (AUTO_INCREMENT) |
| `track_shipment` | Parcel history: one row per status event (location, status, comment, time) | `id` (AUTO_INCREMENT) |
| `track_office` | Offices (name, address, city, contact, service time, contact person) | `id` (AUTO_INCREMENT) |
| `track_officer` | Staff accounts (username, bcrypt hash, address, e-mail, phone, office, registration date) | `cid` (AUTO_INCREMENT) |
| `track_dispatch` | Courier accounts (username, bcrypt hash, e-mail, phone, office, transport) | `cid` (AUTO_INCREMENT) |
| `track_user` | Customer accounts (username, bcrypt hash, address, e-mail, phone) | `id` (AUTO_INCREMENT) |

### 2.2 Columns and data types (summary)

- `track_courier`: `cid` int, `trackID` varchar(20), `pShip`, `pReceive` varchar(100), `phoneNo`/`pReceivePhoneNo` varchar(12), `shipAdd`/`pReceiveAdd` varchar(200), `shipEmail`/`receiveEmail` varchar(100), `pType` varchar(40), `pWeight` double, `pInvoiceNo` varchar(20), `pQty` int, `pPay`/`pMode`/`pStatus` varchar(20), `pFreight` double, `pDate` varchar(20), `pTime` varchar(10), `pComment` varchar(250), `pDelDate` date NULL.
- `track_shipment`: `id` int, `cid` int, `trackID` varchar(20), `pLocation` varchar(100), `pStatus` varchar(30), `pShipComments` varchar(255), `pShipTime` datetime.
- `track_office`: `id` int, `officeName` varchar(100), `pAdd` varchar(230), `pCity` varchar(100), `pContact` varchar(20), `pOfficeTime` varchar(100), `pPersonContact` varchar(100).
- `track_officer`: `cid` int, `pOfficer` varchar(40), `pOfficerPass` varchar(255), `pOfficerAdd` varchar(250), `pOfficerEmail` varchar(100), `pOfficerPhone` varchar(12), `pOffice` varchar(100), `regDate` datetime.
- `track_dispatch`: `cid` int, `pDispatch` varchar(40), `pDispatchPass` varchar(255), `pDispatchEmail` varchar(100), `pDispatchPhone` varchar(12), `pDispatchOffice` varchar(100), `pDispatchTransport` varchar(100).
- `track_user`: `id` int, `userName` varchar(100), `userPass` varchar(255), `userAdd` varchar(250), `userEmail` varchar(100), `userPhone` varchar(14).

Note: `int(3)`/`int(10)` are display widths, not value caps.

### 2.3 Keys, relationships and indexes

- Every table has its single-column primary key (auto-increment).
- There are **no foreign keys** and **no secondary indexes** beyond the primary keys; this matches the 2018 schema.
- Logical relationship (application-enforced only): `track_shipment.cid` -> `track_courier.cid`; `track_shipment.trackID` duplicates the consignment number; `track_officer.pOffice` -> `track_office.officeName` by value; `track_dispatch.pDispatchOffice` -> `track_office.officeName` by value.

### 2.4 ERD (logical, as enforced by the application)

```
track_courier (cid PK) ----< track_shipment (id PK, cid)
        |  trackID                                trackID
        +------------------------------------------+

track_office (id PK)
   ^ officeName (by value)         ^ pDispatchOffice (by value)
track_officer (cid PK)          track_dispatch (cid PK)

track_user (id PK)      (standalone: customers are not linked to parcels)
```

Dashed concern: because these links are by value, renames or deletions can orphan rows; the application never deletes parcels, and offices are referenced by name.

### 2.5 Data lifecycle and delivery state transitions

- Parcel registration inserts into `track_courier` (`pStatus` initial value from the form, e.g. "In Transit"); status changes insert history rows into `track_shipment`.
- Delivery: `markDelivered()` runs inside a transaction: `UPDATE track_courier SET pStatus='Delivered', pDelDate=NOW() WHERE cid=? AND pStatus NOT IN ('Delivered','Completed')`, then inserts a history row only if the statement affected exactly one row, then `COMMIT` (or `ROLLBACK`).
- Status values are free text (`varchar`); the application does not enumerate them. `Delivered` and `Completed` are treated as terminal for delivery.

## 3. Technology stack (tested versions)

| Layer | Technology | Tested version |
|---|---|---|
| Language | PHP (NTS x64, isolated copy) | 8.5.13 (requires >= 8.2) |
| Database | MariaDB | 12.3.3 (isolated instance) |
| DB extension | MySQLi | bundled with PHP |
| Dependency manager | Composer | 2.11.4 (project-local PHAR) |
| Mail | PHPMailer | 7.5.0 |
| Front end | HTML, CSS, JavaScript (form validation only) | 2018-era markup |
| Browser testing | Chromium via Playwright library (Node) | chromium-1248 |
| Tests | Plain PHP scripts, Node script | `tests/*.php`, `scripts/r10-journeys.js` |

## 4. Security architecture

- **Authentication boundaries**: public (nothing), customer (session `customer_name`), courier (`courier_name`), officer (`user_name`). Each page calls its guard first thing after includes.
- **Officer and courier permissions**: officers reach management and workflow pages; couriers only workflow pages. Server-side guards, not menu hiding, enforce this.
- **Customer access**: login plus public tracking only.
- **Password storage**: bcrypt through `password_hash()`; verification with `password_verify()`; password change re-verifies the current password.
- **Session security**: strict mode, HttpOnly, SameSite=Lax, ID regeneration on login, full destruction on logout. `Secure` is set only when served over HTTPS (the documented setup is plain-HTTP loopback).
- **CSRF**: hidden token in every state-changing form, POST-only dispatch, `hash_equals` comparison.
- **SQL injection prevention**: every query carrying request data is a prepared statement; no request value is concatenated into SQL.
- **XSS prevention / output escaping**: `e()` around every printed request/database value; masked identities on public tracking.
- **HTTP security headers**: none are set by the application itself in the documented local setup (the built-in server adds no policies). A production deployment behind a reverse proxy should add them; this is a documented gap.
- **Public/private file separation**: `public/` is the only document root; config, vendor, tests, database scripts and historical material live above it; the router denies internal include-only files.
- **Notification privacy**: local log outside the web root, no e-mail addresses.
- **Secrets management**: no secrets in the repository; credentials in git-ignored `config.php`; the 2018 hardcoded Gmail credentials were removed.

## 5. Design decisions

### 5.1 Why procedural PHP is retained

- It is the historical artifact: the 2018 coursework was procedural and the restoration's purpose is to preserve it.
- It runs on cheap shared hosting with no build step.
- Rewriting into Laravel/Symfony (or Vue/React on the front end) would discard the original work, invalidate the historical documentation, and add dependencies for a six-table, single-tenant application that does not need them.
- Security is achieved with prepared statements, hashing, guards and escaping, which do not require a framework.

### 5.2 Recorded decisions and rejected alternatives

| Decision | Chosen | Rejected alternative | Why |
|---|---|---|---|
| Auth implementation | Single `lib3.php` | Keep duplicates in `lib.php`/`lib4.php` | Duplicates fataled at runtime; `lib4.php` contained the bypass |
| Role model | Session-type guards | Add a role column | Would alter the historical schema; least-privilege reconstruction documented instead |
| Delivery | POST + transaction + conditional update | GET link | GET changed state; duplicate history rows were possible |
| Public tracking | Mask identities | Show everything (2018) | Privacy exposure on a public page |
| Dependencies | PHPMailer only | Restore league/oauth2-client, Guzzle | Unused by the restored app; historical copies preserved under `historical/` |
| Document root | `public/` + router | Serve repo root | Private files would be downloadable |
| Customer profile | Not restored | Rebuild it | The 2018 SRS rejected it |

## 6. Data-flow diagrams

### 6.1 Parcel registration (officer)

```
officer form (addParcelCourier.php)
  -> POST processParcel.php?action=add-cons  [isStaff, POST, CSRF]
     -> generate consignment number (lib.php get_rand_id)
     -> INSERT track_courier (prepared)
     -> optional helper.php notification (log if no SMTP)
  -> redirect courierParcelAddSuccess.php
```

### 6.2 Delivery (courier or officer)

```
editParcelCourier.php (POST form outside the edit form)
  -> processParcel.php?action=delivered  [isStaff, POST, CSRF]
     -> SELECT trackID, pStatus
     -> START TRANSACTION
        UPDATE ... WHERE cid=? AND pStatus NOT IN ('Delivered','Completed')
        if affected == 1: INSERT track_shipment; COMMIT else ROLLBACK
  -> redirect deliveredParcelSuccess.php
```

### 6.3 Public tracking

```
trackParcelStatus.php (form) -> POST trackParcelResult.php
  -> SELECT parcel + history by consignment number (prepared)
  -> print status/history, masked names/addresses, no phone/e-mail
```

## 7. Deployment model

- Development/qualification: PHP built-in server on 127.0.0.1:8080 with the router and an isolated MariaDB on 127.0.0.1:3307 (`scripts/Start-Chronopost.ps1`).
- Production: any PHP 8.2+ host; document root must be `public/`, with equivalent deny rules for the internal include files under Apache/nginx, and HTTPS so session cookies get `Secure`.

## 8. Testing architecture

- `tests/static-checks.php`: parse checks, credential scan, schema/seed assertions, single auth definitions, CSRF coverage, POST-only delivery, notification-log placement, officer-only management pages, session hardening.
- `tests/auth-checks.php`: drives the real `lib3.php`/`session.php`/`processParcel.php` with a MySQLi stub (`tests/support/mysqli-stub.php`) that emulates rows and the conditional update's affected-rows result.
- `scripts/r10-journeys.js`: 41 browser journeys across public, customer, officer, courier, authorisation and internal-exposure groups, driven by the Playwright library against a running server.

## 9. Known architectural gaps

- Internal-file protection depends on the router (or equivalent server rules); a misconfigured Apache/nginx deployment could expose `lib3.php` etc.
- No foreign keys: shipment history can orphan if parcels are ever deleted out of band.
- No record-level scoping: any courier/officer session can edit any parcel.
- No security headers or rate limiting in the application.

## 10. Architectural challenge (design review)

Answers recorded after challenging the architecture against the actual application.

1. **What will break?** The 2018 markup and its inline JavaScript validators (fixed input names, `document.form1...` references); renaming fields or forms breaks them. Also any page that assumes `lib.php` is loaded: put shared helpers in `lib3.php` (loaded everywhere), as done for `e()` after a real 500 regression.
2. **What edge cases are we missing?** `int(3)` display width was mistaken for a value cap; terminal statuses (`Delivered`/`Completed`) in delivery; affected rows after prepared statements (returns -1 at connection level); null bytes in router paths; duplicate function definitions between `lib.php` and `lib3.php`.
3. **What's over-engineered?** Nothing in the application. The qualification tooling (journeys, isolated runtimes, evidence) is heavier than the app but serves reproducibility.
4. **What is unnecessarily complicated?** The dual helper files `lib.php`/`lib2.php` are historical; they are kept for fidelity but new helpers must not go there.
5. **What security assumptions are incorrect?** That escaping in "most" pages is enough (it was not: F1-F3); that `mysqli_affected_rows($conn)` works after prepared statements (it does not); that the admin role exists (it does not: no role column).
6. **Which historical requirements could be accidentally lost?** The rejected customer-profile story (must stay out); the courier workflow; the public tracking page's core purpose.
7. **Which database operations could corrupt shipment history?** Non-transactional update+insert on delivery; re-delivering a terminal parcel; deleting parcels (not supported by the app).
8. **Which user permissions could be bypassed?** Before 2026: courier sessions reaching officer pages, and the authentication bypass. Now guards are server-side; the remaining gap is record-level scoping (no ownership column).
9. **Which dependencies are unnecessary?** league/oauth2-client, Guzzle and php-cs-fixer (2018 leftovers) were removed from the active app; only PHPMailer remains.
10. **What would become difficult to maintain in two years?** The procedural pages with duplicated inline HTML; the historical helper files; deployment that relies on the router without equivalent server config.

Outcome: no architectural change was required. The recorded decisions stand (§5.2), and the remaining gaps are documented rather than papered over.
