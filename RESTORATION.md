# Chronopost / Online Parcel Tracker: restoration notes

Restoration of a 2018 UTM diploma project (native PHP + MySQL parcel tracking and courier management). This document separates 2018 original work from 2026 restoration work.

## 1. Historical source selection and confidence

- **Baseline:** `ONLINE PARCEL TRACKER.rar` (1388 files, sha256 `83215ec3...`), the original submission archive. Preserved at `historical/archives/`.
- **Verified equal** to the workspace copy `xampp/htdocs/ONLINE PARCEL TRACKER` for the application files: `dB.php`, `composer.json`, `composer.lock`, `database/trackparcel-db_2018-07-31.sql`, `database/trackparcel-db_2018-10-01.sql`.
- The older procedural prototype `courierTempNew` (using the removed `mysql_*` API) is preserved under `historical/legacy-prototypes/`.
- **Confidence: high.** The archive was read with Windows bsdtar (libarchive); no file in the application tree differed from the workspace copy.

## 2. Repository location

`D:\Projects\chronopost` (the original owner workspace). The intermediate `D:\Projects\chronopost-php` staging directory was migrated into it after hash verification and then removed. The intended GitHub remote keeps its historical name `chronopost-php`.

## 3. Workspace consolidation (spring cleaning)

The original workspace material was inventoried, hashed (`historical/manifests/pre-consolidation.sha256`) and moved by category into `historical/`:

| Category | Location |
|---|---|
| Original archives (RAR/ZIP submissions, OneDrive exports) | `historical/archives/` |
| Academic documents (SDP, SRS, design, backlog, user manual, notes) | `historical/original-documents/` |
| Historical SQL dump (`trackparcel.sql`) | `historical/original-database/` |
| Older prototypes and duplicate project folders | `historical/legacy-prototypes/` |
| Bundled XAMPP / UniServerZ distributions | `historical/tools/` |

Archives and the private dump stay out of Git via `.gitignore` (`/historical/`).

## 4. Original and restored architecture

- **2018:** procedural PHP pages, MySQLi wrapper in `dB.php`, no framework, Bootstrap-style CSS, PHPMailer for e-mail, Composer for `phpmailer`, `league/oauth2-client`, `guzzle`.
- **2026:** the same procedural architecture is preserved. `dB.php` reads configuration from `config.php` and supports prepared statements through `dbQuery($sql, $params)`. `session.php` provides hardened session cookies and CSRF helpers. `lib3.php` is the single authentication implementation.

## 5. Implemented functionality (from historical source)

Public: homepage, parcel tracking by consignment number, status display.

Staff: login, parcel registration, office/staff/courier/customer management, status updates, lists and reports, password change, logout.

## 6. Reconstructed functionality

- Customer login (`checkCustomer`) and courier login (`checkCourier`) in `lib3.php` were rebuilt on `track_user` / `track_dispatch`, because the 2018 code had a single shared `checkUser` with plaintext comparison and a hardcoded bypass.
- Change-password handler matches the actual form fields (`txtp`, `txtcp`), verifies the current password and updates the logged-in officer.
- Customer profile: the 2018 SRS lists "MANAGE CUSTOMER PROFILE DETAILS" as **REJECTED**, while US1 ("As customer we can view the list of parcels") is complete. Customer login therefore lands on the public tracking page; no separate customer profile page was restored. `userProfile2.php` (staff editing a customer record) is kept for staff, and `userProfile.php` lists customers for staff.
- Admin menu visibility: the 2018 code showed it only for the bypassed `admin-role`; since the schema has no role column, it is shown to any logged-in officer.

## 6.1 Role model (least privilege)

The historical schema has no role column, so roles are enforced by session type:

| Session | Guard | Can reach |
|---|---|---|
| Unauthenticated | none | Public: homepage, tracking |
| Customer (`customer_name`) | `isCustomer()` | Public tracking only |
| Courier (`courier_name`) | `isCourier()` / `isStaff()` | Shipment workflow (`courierParcelList`, `editParcelCourier`, `addParcelCourier`); no management pages |
| Officer (`user_name`) | `isUser()` / `isStaff()` | All staff management pages plus the shipment workflow |
| Administrator | not modelled | The schema has no role column; every officer sees the admin menu |

Server-side enforcement, not menu visibility, is what the guards do: a courier session fails the officer-only `isUser()` pages even if it requests the URL directly, and an officer fails `isCourier()`. `addParcelOffice.php` (officer) and `addParcelCourier.php` (staff/courier) previously had no guard at all and were fixed. This is a least-privilege reconstruction, not a historically verified permission model.

## 7. Privacy and security remediation

| Finding (2018) | Remediation (2026) |
|---|---|
| Hardcoded Gmail SMTP credentials in `helper.php` | Removed; SMTP read from `config.php`, empty disables mail |
| `$password = ''` assignment in `lib3.php` (auth bypass) | Replaced with explicit empty check |
| Hardcoded `admin`/`dispatch` bypass logins in `lib.php` / `lib4.php` | Removed; `lib4.php` excluded from the active app and preserved historically |
| Plaintext password comparison | `password_hash()` / `password_verify()` everywhere |
| SQL built by string interpolation | Prepared statements in every query path |
| No CSRF protection | `csrfField()` on every state-changing form, `csrfCheck()` on the server |
| Mark-delivered performed by a GET link | Converted to a POST form; handler rejects non-POST requests (405) |
| Notification log inside the web root | Log written above the web root by default (`$notificationLogPath` overrides) |
| Shared login guard gave couriers officer access | Separate `isUser()` / `isCourier()` / `isStaff()` guards |
| Unescaped database output | `e()` (`htmlspecialchars`) on displayed values |
| PII in historical SQL dumps | Dumps excluded from Git; `seed.sql` is synthetic only |

## 8. Database restoration status

`database/schema.sql` and `database/seed.sql` were imported into an isolated MariaDB 12.3.3 instance (dedicated data directory under `%LOCALAPPDATA%\Chronopost\mariadb\data`, loopback port 3307, no service registered). Verified: six InnoDB tables with the original primary keys and AUTO_INCREMENT, and the synthetic fixture counts (2 offices, 2 officers, 2 dispatches, 2 customers, 2 parcels, 5 shipment-history rows). The application connects through a least-privilege account (`SELECT, INSERT, UPDATE, DELETE` on `chronopost_dev` only). HeidiSQL connection: host `127.0.0.1`, port `3307`, schema `chronopost_dev`.

## 9. PHP and Composer compatibility

- Runtime used for this acceptance pass: an isolated official PHP 8.5.13 NTS x64 build (`php-8.5.13-nts-Win32-vs17-x64.zip`, SHA-256 `4ae6c72b...eea97` verified against php.net), kept under `%LOCALAPPDATA%\Chronopost\runtime` with a dedicated `php.ini`. The machine's global PHP 8.5.8 was left untouched.
- Per php.net (2026-12-16): 8.5.13 is the latest 8.5 patch, 8.6.0 was released 19 Nov 2026, and 8.5 keeps security support until 31 Dec 2029. Recommended target remains 8.5.13; move to 8.6 only after re-testing.
- `MYSQL_NUM` replaced by `MYSQLI_NUM` in `dB.php`.
- `each`, `ereg`, `eregi`, `split` had zero actual calls in application code.
- `composer.json` now requires `php >=8.2` and `phpmailer/phpmailer ^7.5` only. `composer.lock` was regenerated online with a checksum-verified Composer 2.11.4 PHAR. `composer validate --strict`, `check-platform-reqs`, `composer audit` (no advisories) and a clean install from the lockfile in an isolated copy all succeeded.
- The historical dependency set (league/oauth2-client, Guzzle, php-cs-fixer and the original PHPMailer 6.0.5 vendor tree) is preserved under `historical/` as evidence and is no longer installed.

## 10. Tests executed and results

| Check | Result |
|---|---|
| `php -l` across all active app and test files | VERIFIED: 0 parse errors |
| `php tests/static-checks.php` | VERIFIED: 29/29 checks passed |
| `php tests/auth-checks.php` | VERIFIED: 25/25 checks passed (DB stubbed, real lib3/session/processParcel logic) |
| Role separation (`isUser`/`isCourier`/`isStaff`) | VERIFIED: courier rejected from officer pages and vice versa |
| Mark-delivered endpoint | VERIFIED: GET rejected, tokenless POST rejected, valid POST updates status and records history, duplicate delivery is a no-op |
| Session termination | VERIFIED: logout clears all role variables and destroys the session |
| Seed/schema column consistency | VERIFIED: all seed columns exist in the schema |
| HTTP smoke test (`php -S 127.0.0.1`): index, track, login, register pages | VERIFIED: HTTP 200 |
| Authenticated workflows against a live database | VERIFIED (2026-12-16): officer/courier/customer logins, role denials, registration, status update, delivery + idempotency, password change, persistence after restart |
| Browser rendering (in-app Browser, accessibility tree) | VERIFIED: homepage, tracking, both logins, registration render; assets load with 0 failed requests |
| Browser interactive journeys (Chromium via installed Playwright library, headless) | VERIFIED after R13 fixes: 41/41 journeys passed (`scripts/r10-journeys.js`); the 14 console entries are exactly the deliberate negative probes (13 refused internal/traversal requests plus the CSRF-less registration 403) |
| Internal PHP files reachable over HTTP (`/lib3.php`, `/session.php`, `/dB.php`, `/helper.php`) | FAILED then FIXED: router now refuses internal includes (404) while pages keep working |
| Clean installation (R11) | VERIFIED: two independent clean copies, fresh Composer home, new MariaDB data directories (ports 3311/3312), workflows passed |
| Independent agent review | PERFORMED: 26 findings (F1-F26) from a separate agent; every Critical/High reproduced and fixed, Medium/Low triaged |

## 11. Independent review disposition

An independent reviewer agent (no prior context of the restoration) inspected the repository and returned 26 findings (F1-F26). Every High finding was reproduced by line inspection and fixed; the Medium/Low/Info items were fixed or explicitly dispositioned:

| Finding | Severity | Disposition |
|---|---|---|
| F1 unescaped echoes in `editParcelCourier.php` | High | FIXED: all values go through `e()` |
| F2 unescaped echoes in `userProfile2.php` | High | FIXED |
| F3 unescaped echo in `searchParcelCourier.php` | High | FIXED |
| F4 GET could execute state-changing handlers | Medium | FIXED: non-POST rejected (405) for every action but logout |
| F5 `add-user` had no POST/CSRF restriction | Medium | FIXED: same dispatcher check (registration stays public) |
| F6 mark-delivered not atomic; `Completed` re-delivered | Medium | FIXED: conditional UPDATE, statement-level affected rows, history only on change |
| F7 no record-level parcel scoping per office/courier | Medium | ACCEPTED RISK: the historical schema has no parcel-ownership column; adding one would change the schema. Staff and couriers are authenticated and office-scoped sessions, documented as a limitation |
| F8 public tracking shows full sender/receiver PII | Medium | FIXED: names and addresses masked, phone numbers and e-mail removed |
| F9 no `Secure` cookie flag; logout did not expire the cookie | Low | PARTIALLY FIXED: logout now expires the cookie; `Secure` is unsuitable for the documented local HTTP setup (`secure` flag requires HTTPS and would break it) |
| F10 unescaped `$error` in `loginUserParcel.php` | Low | FIXED: `e($error)` |
| F11 `mt_srand((double)microtime()*1000000)` deprecation | Low | FIXED: removed (mt_rand auto-seeds) |
| F12 router `%00` caused a 500 | Low | FIXED: null byte rejected with 404 |
| F13 `GROUP BY` with non-aggregated columns | Low | FIXED: meaningless clauses removed |
| F14 `track_user.id int(3)` caps at 999 | Low | REJECTED: `int(3)` is display width, not a value cap; the column holds full 32-bit values |
| F15 no foreign keys on shipment history | Info | ACCEPTED: the 2018 schema had none; application writes are consistent |
| F16 dead code in `courierParcelList.php` | Info | FIXED: removed |
| F17 dead `$_POST['officeName']` read in `loginParcel.php` | Info | FIXED: removed |
| F18 `pDelDate` set at registration | Info | FIXED: set on delivery, nullable in the schema |
| F19 change password did not ask for the current password | Info | FIXED |
| F20 docs overstated XSS remediation | Info | RESOLVED: F1-F3 fixed, docs reconciled |
| F21 auth tests are stubbed and cannot catch the above | Info | DOCUMENTED: the stub now emulates the conditional UPDATE; real-database checks backed the delivery change |
| F22 `config.php` holds a live local password | Info | EXPECTED: git-ignored, local-only, documented |
| F23 missing `</td>` in `chronoParcelList.php` | Info | FIXED |
| F24 no CSRF token on login forms | Info | ACCEPTED: login CSRF only lets an attacker log a victim into the attacker's own account; standard practice does not token login forms |
| F25 no SQL injection found | Info | CONFIRMED: all request data goes through prepared statements |
| F26 internal-file deny depends on the router | Info | DOCUMENTED: the public document root plus router is the deployment model; Apache/nginx deployments need equivalent rules (see README) |

After the fixes: 0 PHP lint errors, `tests/static-checks.php` 29/29, `tests/auth-checks.php` 25/25, browser journeys 41/41.

## 12. Remaining blockers

- Browser journeys ran through the installed Playwright library driven by Node (headless Chromium), because the Playwright MCP server could not load into an already-running session; the MCP server itself was not invoked.
- The in-repo history table in the ORIGINAL 2018 dump lineage was not imported (private data); only the sanitised schema and synthetic seed were used.

## 13. Run the application (PowerShell)

Prerequisites: the isolated runtime and database from the acceptance run (`%LOCALAPPDATA%\Chronopost`), or any PHP 8.2+ / MariaDB setup following the README.

```powershell
# Start the isolated database and HTTP server (explicit document root)
powershell -File D:\Projects\chronopost\scripts\Start-Chronopost.ps1
# Open http://127.0.0.1:8080/

# Stop only the Chronopost-owned processes
powershell -File D:\Projects\chronopost\scripts\Stop-Chronopost.ps1
```

## 14. Initial Git commit (PowerShell)

```powershell
Set-Location D:\Projects\chronopost
git status            # review
git add -A
git commit -m "Restore original 2018 Chronopost Online Parcel Tracker System"
```

The owner performs the commit and publication personally.

## 15. Recommended GitHub description

"Chronopost / Online Parcel Tracker: restoration of a 2018 UTM diploma project in native PHP + MySQL, modernised for PHP 8 with prepared statements, hashed passwords and synthetic demo data."

## 16. Publication and licensing considerations

The original academic work has no explicit license in the source; adding one is an owner decision. Historical SQL dumps contain real personal data and must not be published. Third-party `vendor/` packages carry their own licenses (MIT/LGPL/GPL variants).
