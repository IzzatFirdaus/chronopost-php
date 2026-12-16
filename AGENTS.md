# AGENTS.md: instructions for AI coding agents

Permanent repository-wide guidance for any AI coding agent working on Chronopost. Read this before changing anything.

## 1. Project understanding (mandatory reading)

Read, in this order:

1. `PRD.md`: what the product is and must do.
2. `ARCHITECTURE-ESSENTIALS.md`: the constraints you must not break.
3. `ARCHITECTURE.md`: full technical detail, decisions and rejected alternatives.
4. `README.md`: setup, running, testing.
5. `RESTORATION.md`: what is original 2018 work versus 2026 restoration.
6. `CHANGELOG.md`: what changed already.
7. Relevant material under `docs/history/` (and `historical/` when the owner provides it).

Chronopost is a restored 2018 diploma project: procedural PHP + MySQLi, no framework. The 2018 architecture is the product; do not modernise it away.

## 2. Development rules

- **Preserve procedural PHP.** No Laravel, Symfony, Slim, Vue, React, Tailwind or build steps.
- **Preserve historical functionality and file names** unless the owner asks otherwise.
- **Follow the established naming conventions** (2018 style: `checkUser`, `addCons`, `pShip`).
- **Avoid unnecessary abstractions.** No interfaces with one implementation, no factories for one product.
- **Do not duplicate existing helpers.** Auth and `e()`/mask helpers live in `lib3.php`; DB access in `dB.php`. Check before adding a function.
- **Do not weaken security controls** (guards, CSRF, escaping, prepared statements, POST-only writes).
- **Do not invent features.** Implement only what the PRD or the owner's request supports.
- **Keep dependencies minimal.** Prefer native PHP; justify any new package (source, maintenance, PHP support, advisories, licence, transitive deps).
- **Use prepared statements** for every query carrying request data.
- **Escape output** with `e()` for every printed request/database value.
- **Validate input server-side**; client-side validation is only a convenience.
- **Enforce permissions server-side** with the guards; menu hiding is not enforcement.
- **Protect state-changing operations**: POST + CSRF token, never GET.
- **Preserve the public/private boundary**: only `public/` is served; never move config, vendor, tests, database scripts or historical material into it.

## 3. Agent execution rules

1. **Identify the root problem first**: state it in one sentence before implementing.
2. **State required tools and permissions** before using them.
3. **Inspect before editing**: read the actual files; never guess their content.
4. **Produce a concise plan** for non-trivial changes.
5. **Execute the actual implementation**; do not stop at a proposal when the work is authorised.
6. **Test your changes**: `php -l`, `php tests/static-checks.php`, `php tests/auth-checks.php`; browser journeys for UI/routing changes.
7. **Verify regressions**: rerun the affected checks, not only the new one.
8. **Update documentation** when behaviour or architecture changes (README, CHANGELOG, RESTORATION as appropriate).
9. **Report genuine blockers**; do not silently work around them with destructive actions.
10. **Never claim tests passed without evidence**: quote the command and its real result.

### UI/UX rules (v1.1.0 framework governance)

- Read `docs/ui-ux/design-policy.md` before any interface change; the policy is Chronopost's own, not another repository's.
- Cite the narrowest framework rule for a design finding (see `docs/ui-ux/source-review.md`); a framework name is not a finding, and a preference is not a rule.
- Verify rendered claims by measurement (`scripts/ui-measure.js`), never from source alone. Mark what you could not measure as `UNMEASURED` in `docs/ui-ux/audit-report.md`.
- Keep WCAG 2.2 AA as the normative bar and cite success criteria, never principles. Do not describe house preferences (e.g. 44px targets) as WCAG conformance.
- Preserve the 2018 identity: no new branding, external fonts, icon services or invented features. Accessibility and responsive fixes are in scope; a full redesign is not.
- Never communicate a state by colour alone, and never remove a text label in favour of an icon.

## 4. Git rules

- Never fabricate history, backdate commits or rewrite existing commits.
- Never force-push without explicit owner permission.
- Never commit secrets, credentials, personal data, `config.php`, `vendor/`, `historical/` or local runtime files.
- Review staged filenames and diffs before every commit (`git status`, `git diff --check`).
- Commit only when the owner asks; follow the owner's authorisation for the push scope.

## 5. Environment notes

- Isolated runtime and database live under `%LOCALAPPDATA%\Chronopost` on the owner's machine (PHP, Composer PHAR, MariaDB instances, evidence). Never modify global PHP/Composer/Node/Git/database settings.
- Use only the isolated synthetic database (`chronopost_dev`); never connect to unrelated databases.
- Do not leave temporary servers or databases running when finished.
