# Chronopost / Online Parcel Tracker

Restored 2018 UTM diploma project: a native PHP + MySQL parcel tracking and courier management system, updated for PHP 8.

## Historical background

Chronopost was originally developed in 2018 as part of the DDWC3723 Software Development course at Universiti Teknologi Malaysia (UTM). This repository preserves and restores the original procedural PHP application for educational and portfolio purposes. The 2026 restoration includes AI-assisted compatibility updates, security improvements, data sanitisation and documentation.

- **Institution:** Universiti Teknologi Malaysia (UTM)
- **Programme / subject:** Diploma, DDWC3723 Software Development
- **Group / section:** 12 / 39
- **Original development period:** July-October 2018 (Agile/Scrum, three sprints)
- **Original role (as reported by the owner):** Project Leader and Lead Developer
- **Restoration:** 2026

## Original technology stack

Procedural PHP, MySQLi, MariaDB/MySQL, HTML, CSS, JavaScript, Composer, PHPMailer, league/oauth2-client and Guzzle.

## Restored technology stack

The same procedural architecture, kept recognisable. Changes are limited to what PHP 8 and modern security practice require:

- `dB.php`: configuration from `config.php`, prepared statements through `dbQuery($sql, $params)`, a caught connection error.
- `session.php`: HttpOnly/SameSite session cookies, strict mode, CSRF token helpers.
- `lib3.php`: the single authentication implementation (`password_hash`/`password_verify`).
- `helper.php`: SMTP settings from configuration; e-mail disabled by default with local logging instead.

## Features

Public pages:

- Homepage.
- Parcel tracking by consignment number (`trackParcelStatus.php` -> `trackParcelResult.php`).

Staff (officer) pages, after login at `loginParcel.php`:

- Parcel registration, listing, editing, status updates, search and reports.
- Office, manager (officer), dispatch (courier) and customer management.
- Change password and logout.

Customer pages:

- Customer registration (`addNewUser.php`) and login (`loginUserParcel.php`).

Courier (dispatch) login shares `loginParcel.php`.

## Frontend showcase

The following vector-rendered presentation composites provide a quick visual overview of the restored public and authenticated interface areas. They are illustrative portfolio graphics, **not direct browser captures or evidence of live runtime behaviour**; some labels and sample records may be stylised. Refer to the application source and testing documentation for implementation and verification details.

### Public pages

![Chronopost public frontend pages: homepage, staff/courier login, customer login and parcel tracking](docs/screenshots/chronopost-public-pages.svg)

### Staff dashboard and forms

![Chronopost staff dashboard, add shipment, add user and change password pages](docs/screenshots/chronopost-staff-dashboard.svg)

### Management pages

![Chronopost management pages for offices, managers, couriers and customers](docs/screenshots/chronopost-management-pages.svg)

### Shipment operations and reports

![Chronopost shipment search, updates, history, delivered shipments and reports](docs/screenshots/chronopost-shipment-operations.svg)

See [RESTORATION.md](RESTORATION.md) for what is original, repaired or reconstructed.

## Installation

Requirements: PHP 8.2+ with the mysqli extension, MariaDB/MySQL, Composer.

1. Install dependencies: `composer install`
2. Create the database and demo data (see below).
3. Copy `config.example.php` to `config.php` and adjust the credentials.
4. Serve with an explicit public document root: `php -S 127.0.0.1:8080 -t public scripts/router.php`

The application lives in `public/`; configuration, vendor code, tests, database scripts and historical material stay outside it and are not reachable over HTTP.

On Windows PowerShell:

```powershell
Set-Location D:\Projects\chronopost
composer install
Copy-Item config.example.php config.php
php -S 127.0.0.1:8080 -t public scripts/router.php
```

The qualified local setup used PHP 8.5.13 and MariaDB 12.3.3.

## Environment configuration

`config.php` (not tracked by Git, outside the document root) defines `$dbHost`, `$dbPort`, `$dbUser`, `$dbPass`, `$dbName`, `$appBaseUrl`, the SMTP settings and the optional `$notificationLogPath`. Leaving the SMTP values empty disables e-mail; notifications are then appended to the log (default: one directory above the project, outside the web root).

## Database setup

Start a dedicated MariaDB instance, then import the sanitised scripts into a fresh database.

```powershell
& "C:\Program Files\MariaDB 12.3\bin\mariadb.exe" -h 127.0.0.1 -P 3307 -u root chronopost_dev < database\schema.sql
& "C:\Program Files\MariaDB 12.3\bin\mariadb.exe" -h 127.0.0.1 -P 3307 -u root chronopost_dev < database\seed.sql
```

`database/schema.sql` recreates the six historical tables (`track_courier`, `track_dispatch`, `track_office`, `track_officer`, `track_shipment`, `track_user`) with their original keys and AUTO_INCREMENT behaviour. `database/seed.sql` contains fictional Malaysian demonstration records only. The original 2018 dumps contain real personal data and are never imported or committed.

Create a least-privilege application account (`SELECT, INSERT, UPDATE, DELETE` on `chronopost_dev` only) and put its credentials in `config.php`.

## HeidiSQL

To inspect the isolated database: host `127.0.0.1`, port `3307`, user `root` (administrative) or the app account, schema `chronopost_dev`. Do not touch the saved `Trainer Desk 2.0` session, which belongs to another project.

## Demonstration account setup

The seed data provides local-only demonstration logins (staff/courier login via `loginParcel.php`, customer via `loginUserParcel.php`):

| Role | Username | Password |
|---|---|---|
| Administrator / staff officer | `admin` | `admin123` |
| Staff officer | `staff` | `staff123` |
| Courier (dispatch) | `courier` | `courier123` |
| Customer | `customer` | `customer123` |

These are bcrypt hashes in `seed.sql` and are meant for local demonstration only. Change them before any real deployment.

## Testing

```powershell
php tests/static-checks.php
php tests/auth-checks.php
```

- `tests/static-checks.php`: syntax, credential scan, schema/seed assertions, single auth definitions, CSRF coverage of POST forms, POST-only mark-delivered, notification-log placement, officer-only management pages, session hardening.
- `tests/auth-checks.php`: functional authentication, CSRF and role-separation checks against the real `lib3.php`/`session.php`/`processParcel.php` with the database layer stubbed (no server needed). Requires `config.php`.

Database-backed workflows (tracking, logins, registration, status updates, delivery, password change, persistence across restart) were verified against the isolated MariaDB instance during the 2026 acceptance run.

Browser qualification: `node scripts/r10-journeys.js <evidence-dir>` drives headless Chromium through the installed Playwright library and covers 41 journeys (public, customer, officer, courier, authorisation, internal-file exposure). It requires the application running at `http://127.0.0.1:8080`.

Clean-install reproduction (verified twice): copy `public scripts tests database docs composer.json composer.lock config.example.php README.md CHANGELOG.md RESTORATION.md .gitignore` into an empty directory, run `composer install --no-plugins --no-scripts`, import `database/schema.sql` and `database/seed.sql` into a fresh database, create `config.php` from the template, then serve `public/` with the router.

## Known limitations

- Couriers share the shipment-operation pages (`isStaff`) but not the management pages; the schema has no role column, so all officers see the admin menu. This least-privilege model is a reconstruction, not a historically verified permission model.
- Browser journeys ran headless through the installed Playwright library (driven by Node), because the Playwright MCP server could not load into an already-running session. Screenshots were captured; a visible-window manual check was not performed.
- The PHP runtime used for qualification is an isolated 8.5.13 copy; the machine's global PHP (8.5.8) is older.
- `courierParcelStatus.php` is an unreferenced 2018 template page kept for historical fidelity.

## Historical attribution

Original application and coursework: 2018, UTM DDWC3723, Group 12, Section 39 (owner: Izzat Firdaus). This repository is a restoration of that work, not the original submission repository.

## Third-party dependencies

Managed through Composer: PHPMailer 7.5.0 (LGPL-2.1) and its transitive dependencies. The 2018 dependency set (league/oauth2-client, Guzzle, php-cs-fixer) is preserved as historical evidence under `historical/`; none of it is used by the restored application. Each package keeps its own license.

## AI-assisted restoration disclosure

The 2026 restoration (compatibility fixes, security remediation, sanitisation, tests and documentation) was produced with AI assistance under the owner's direction. The original 2018 application was not developed using AI.
