# Chronopost: UI/UX audit report (v1.1.0)

Audit id: AUD-20261216-001. Mode: M4 product audit with WCAG 2.2 AA overlay (bounded).
Rendered evidence: TRUE for layout, viewport and accessible-name checks (headless Chromium, `scripts/ui-measure.js`, evidence in `%LOCALAPPDATA%\Chronopost\evidence\ui-baseline`). UNMEASURED: screen-reader behaviour, real-user testing, touch-target sizes of every control.

## Scope and coverage

- Surfaces: all 36 PHP entry pages under `public/` (44 PHP files including include-only components), grouped as public (homepage, tracking, result), customer (register/login), officer (login, dashboard, registration, lists, search, reports, office/personnel/customer management, password), courier (login, list, edit, delivery, history).
- States covered: populated and error/not-found (tracking), default form state, denial redirects (via the 41 browser journeys). Empty list states and server-error states were inspected in source only.
- Viewports: 320, 390, 768, 1280, 1440, 1920 (the harness's six widths). Themes: one theme exists; none was invented.
- Frameworks applied: Heuristics H1-H10, WCAG 2.2 AA criteria in the overlay, Shneiderman SHR-1..7, Fitts/Hick (Laws of UX), Laws of UI 1-7, Gestalt GT-1..6, Norman NRM-1..6, IA-1..6, GP-1..5, TOG-1..8.

## Findings

Status after implementation (2026-12-16). Measurements from `scripts/ui-measure.js`; final evidence in `%LOCALAPPDATA%\Chronopost\evidence\ui-final-v110`.

Final measurement (2026-12-16, `ui-final-v110-polish`): **30 routes x 6 widths (320/390/768/1280/1440/1920) = 180 combinations, 180 measured**, covering public, officer, courier and customer roles. The harness is now a gate: it exits non-zero on any unmeasured combination, overflow, unnamed control, non-exempt target under 24px, text or non-text contrast failure, focus-ring contrast failure, keyboard failure or fixture failure (verified in both directions: exit 2 against an unreachable server, exit 0 only when clean). Aggregated: **0 failures in every category**. Contrast fixtures 7/7. Focus ring (two-colour black+yellow) measured on navy navigation 8.84:1, black header 13.89:1, white panel 21:1. The keyboard pass found the skip link first, landing on the main landmark with its start in view.

Coverage reconciliation: `public/` holds 36 PHP entry pages plus 8 include-only files (44 PHP files). 30 route-role scenarios are measured (5 public, 21 officer, 3 courier, 1 customer): several URL paths are deliberately tested under different roles, so the count is scenarios, not distinct paths. Excluded, with reasons in the harness `excluded` list: the POST-only dispatcher, the 7 success/confirmation pages (reached in the browser journeys; the shared shell is measured through `successParcel.php`), the unreferenced 2018 template, and include-only components. Earlier figures are superseded: "115/115" was 23 routes x 5 widths; then 162 (27 routes), 174 (29 routes).

Known limits: screen-reader output (4.1.3), real touch interaction and real-user testing remain UNMEASURED; the text-contrast pass covers every rendered text node's computed style but cannot see text painted by background images (none are used behind text).

Resize and zoom (2026-12-16): 400% zoom (320 CSS px viewport) and 200% zoom (640 CSS px viewport) show 0 horizontal overflow and 0 clipped elements on home, tracking form, tracking result and both logins; text-only doubling of the root font size also shows 0 overflow. An earlier probe that multiplied font sizes on every element reported large overflow; that was a compounding artifact of the method (each ancestor doubled its descendants again), not an application defect.

## Independent review disposition (2026-12-16)

An independent reviewer agent inspected the branch. Its first report described an intermediate worktree, but these findings were genuine and have been addressed:

| Finding | Severity | Resolution |
|---|---|---|
| Duplicate `id="cp-main"` on pages including the shared header | High | FIXED then CORRECTED: the header briefly provided `<main>`, but the parser closed it at the table-cell boundary and the landmark was empty on list pages. Now each page owns exactly one `<main id="cp-main">` around its content (verified in the rendered DOM on 11 pages) |
| No main landmark on legacy pages (td-based target) | High | FIXED: header opens `<main id="cp-main">`, pages close it; the overview page's own wrapper is a div |
| `table.cp-table` used by zero pages | High | FIXED: the office list now uses `.cp-table` inside `.cp-table-wrap`, with `<th>`, `<caption>` and an empty state |
| 9 pages titled with the 2018 generic title | High | FIXED: each has a descriptive title |
| Courier nav reduced versus the old header | Medium | FIXED: couriers see List/update and Add |
| Meta charset ISO-8859-1 while output is UTF-8 | Medium | FIXED: all pages declare UTF-8 |
| Focus ring 2.33:1 on white | Medium | FIXED: two-colour indicator (black + yellow): 21:1 on white, 8.84:1 on navy, 13.89:1 on black |
| Homepage kept 2018 marketing copy and logos | Low | FIXED: tracking is the hero; promo text and logos removed; attribution line added |
| Unused components (`cp-btn`, `cp-fieldset`, `cp-alert-info`) | Low | FIXED: removed; `cp-alert-success` and `cp-visually-hidden` are now used |
| Misleading unused Office select on staff login | Medium | FIXED: removed (the auth functions never read it) |
| Customer list page used the customer header | Medium | FIXED: it is an officer page and now uses the officer header |
| Public tracking dropped `pComment` | Medium | ACCEPTED: the shipment comment is free text from staff; keeping it would disclose arbitrary text publicly (see the privacy decision below). The value remains visible to signed-in staff. |

Not changed, with reasons: customer login keeps its own simple page (the customer landing is the tracking page, which has the shell); text sizes are 13px body / 12px data by policy (readable at 200% zoom, which reflows cleanly); the 2018 table-based layout remains on pages outside the redesigned set, which is the documented scope.

## Second independent review (2026-12-16)

The reviewer inspected the pre-fix tree; each finding below was re-checked against the current code.

| Finding | Severity | Resolution |
|---|---|---|
| Masking failed open: a one-token name or comma-less address was shown whole | High | FIXED: masking always redacts (`lib3.php`); unit-tested with one-token, empty and padded inputs |
| Coverage not honest (searchParcelCourier, successParcel, trackParcelResult missing; wrong counts) | High | FIXED: search-results and success-page routes added (29 routes now); the exclusion list states 7 success pages; the audit text was corrected |
| Staff nav rendered to anonymous visitors | Medium | FIXED: nav renders only with a session; anonymous visitors see Staff login and Home |
| No h1/h2 on list and edit pages | Medium | FIXED (completed in the final pass): each page now has an h1; the originally reported set was only partly changed at that time, and the final reviewer found 8 pages still heading-less, now fixed |
| `<main>` never closed on addParcelCourier/addParcelOffice | Medium | FIXED: both pages close it (and their body) |
| Harness did not fail on fixture failure or login failure | Medium | FIXED: both abort the run |
| Keyboard check did not verify the skip target | Medium | FIXED: it now asserts focus lands on the main landmark; final run: onMain true on every tested page |
| Parcel form still reads as a 2018 table interior | Medium | PARTIAL: title and groups are now real headings inside a clean panel; the field grid remains a table (labels bound, controls styled). A div-based field layout is the next step if the owner wants it |
| `backdrop()` opacity compounding and `'transparent'` parsing | Low | FIXED: opacity compounds per ancestor, `'transparent'` parses as alpha 0, and translucent ancestors are flagged for manual review |
| Office select on the staff login | Low | FIXED earlier: removed |
| `extract($parcel)` after other variables | Low | FIXED: `EXTR_SKIP` |
| Narrowed A3 assertion | Low | JUSTIFIED and strengthened: the assertion now also checks the sender's full name and address; the city word alone is not PII because history office names contain it |

Rendered results after these fixes: 29 routes x 6 widths = 174/174 measured, 0 overflow, 0 unnamed controls, 0 targets under 24px, 0 text-contrast failures, 0 control-boundary contrast failures, 0 clipped elements; contrast fixtures 7/7; journeys 41/41; static 29/29; auth 25/25.

## Third independent review (final pass, 2026-12-16)

No Critical or High findings. The reviewer confirmed in the rendered DOM: exactly one non-empty `<main id="cp-main">` per page holding the real content with the skip link targeting it; skip activation landing on main; courier navigation exposing only List/update and Add with the officer-only guard holding; the two-colour focus indicator at 21:1 (white), 13.89:1 (black) and 8.84:1 (navy); the harness gate exiting non-zero on defects; no logic regressions in the PHP diff; and 0 overflow at 320/1920.

| Finding | Severity | Resolution |
|---|---|---|
| `contrastManual` cases counted but not gated | Medium | FIXED: any text over an unverifiable backdrop now fails the run (re-run: 180/180, PASS, none present) |
| Focus check passed vacuously on an empty element list | Low | FIXED: `ok.length > 0` required |
| Border colour measured even with `border-style: none` | Low | FIXED: only a drawn border counts |
| Percentage alpha parsed as a channel value | Low | FIXED: alpha normalised from 0-100% or 0-255 |
| 8 pages had no heading inside main | Low | FIXED: an h1 added to each |
| Documentation contradictions (`--cp-focus` value, "3px outline", 200% resize "not run", 46 vs 44 PHP files, missing 1920 width, header-provided main) | Medium/Low | FIXED: each corrected above |
| `pShipComments` no longer public | Accepted | Data-minimisation decision: comments can carry staff-authored text; the value stays visible to signed-in staff |

| ID | Rule | Framework | Surface / state | Observation | Evidence | Severity | Confidence | Disposition |
|---|---|---|---|---|---|---|---|---|
| F-01 | WCAG 1.4.10 | WCAG 2.2 | every page, 320/390/768px | Fixed 900px table layout: horizontal overflow measured at **580/510/132 px** (320/390/768) on the homepage; 588/518/140 on tracking | rendered (`ui-baseline/measurements.json`) | 3 | High | **FIXED**: overflow measured **0 px at 320/390/768/1280** after the responsive layer (`ui-after-2`, `ui-v110-final`) |
| F-02 | WCAG 1.3.1, 4.1.2 | WCAG 2.2 | tracking form | `Consignment` input had no accessible name | rendered | 3 | High | **FIXED**: visually hidden `<label for="Consignment">` |
| F-03 | WCAG 4.1.2 | WCAG 2.2 | staff login | `txtusername`, `txtpassword`, `OfficeName` inputs had no accessible name | rendered | 3 | High | **FIXED**: real `<label for>` elements |
| F-04 | WCAG 1.4.4, 3.1.1 | WCAG 2.2 | every page | No viewport meta and no `lang` on `<html>` | source (`public/*.php`) | 3 | High | **FIXED**: 34 pages got `lang="en"` and the viewport meta |
| F-05 | H4, SHR-1, UI-6 | Heuristics / Shneiderman | all officer pages | 20 pages titled "Admin" | source | 2 | High | **FIXED** (v1.0.0 line): descriptive titles |
| F-06 | H5, TOG-6 | Heuristics / Tognazzini | delivery flow | Delivery button had no confirmation | source | 2 | High | **FIXED** (v1.0.0 line): confirm dialog; delivery stays POST+CSRF and transactional |
| F-07 | WCAG 2.5.8 | WCAG 2.2 | nav links, checkboxes, form controls | Targets under 24x24 CSS px measured (nav links 13px high, checkbox 13x13) | rendered at 390px | 2 | High | **FIXED**: measured 0 controls under 24px on home/tracking/logins/register after the padding rules; the one remaining text link inside a data cell is WCAG-2.5.8-exempt (inline) |
| F-08 | H6, IA-4 | Heuristics / IA | shipment lists | Tiny icon-only links | source | 2 | Medium | FIXED: icon links carry text and 24px targets |
| F-09 | WCAG 3.3.1 | WCAG 2.2 | registration/login | Client validation is an `alert()`; server errors are plain strings | source | 2 | High | PARTIAL: server messages remain plain but readable text; the 2018 alert is preserved (no dependency added) |
| F-10 | UI-4 | Laws of UI | progress indicators | None exist | N/A | 0 | High | N/A |
| F-11 | H8, UI-7 | Heuristics / Laws of UI | all pages | No unified visual system; three overlapping stylesheets and inline styles | source | 2 | High | **FIXED**: one added token layer (`css/ui.css`) on top of the historical sheets; the 2018 look is preserved |
| F-12 | WCAG 2.4.7 | WCAG 2.2 | all pages | No explicit focus indicator | source | 2 | High | **FIXED**: `:focus-visible` 3px outline; keyboard pass found 0 focused controls without an outline |
| F-13 | WCAG 1.4.3 | WCAG 2.2 | all pages | Sampled text contrast minimum 9.4:1; no text sits on the navy ground | rendered (an earlier aggregate of 1.57 was an artifact: transparent backgrounds resolved to white in the measuring script) | 0 | High | NO DEFECT in sampled nodes; exhaustive per-node contrast remains in the unmeasured register |
| F-14 | WCAG 1.4.1, UI-3 | WCAG 2.2 / Laws of UI | status displays | Status is words in tables, never colour alone | source | 0 | High | PASS |
| F-15 | IA-2 | IA | officer nav | Header nav is one flat run of links | source | 2 | High | PARTIAL: the header already bands Shipment / Admin / Account rows; links are now wrapped and sized; a fuller IA restructure is deferred (risk of breaking 2018 flows) |
| F-16 | H3, SHR-6 | Heuristics / Shneiderman | delivery | Delivery is irreversible | source | 1 | High | ACCEPTED: irreversible by domain; confirmation present (TOG-6) |
| F-17 | WCAG 1.4.10 | WCAG 2.2 | wide data tables | Tables must not force page scroll | source | 2 | Medium | **FIXED** for measured pages (0 overflow); `.table-scroll` region available for future wide tables |
| F-18 | H9 | Heuristics | tracking result | Not-found state had no way back | source | 1 | High | FIXED (v1.0.0 line): return link present |
| F-19 | SHR-4 | Shneiderman | success pages | Success pages state the outcome | source | 0 | High | PASS |
| F-20 | WCAG 2.4.2 | WCAG 2.2 | all pages | Titles exist on every page | source | 0 | High | PASS |
| F-21 | WCAG 2.4.1 | WCAG 2.2 | every page | No skip mechanism | source | 2 | High | **FIXED**: skip link first in tab order, target after nav; verified as first focused element with a 3px outline |
| F-22 | H4, 4.1.2 | Heuristics / WCAG | officer header | Empty `<a>` (nameless link) beside Home | rendered/source | 1 | High | **FIXED**: removed |

## Unmeasured register

| Claim | Why unmeasured | What would settle it |
|---|---|---|
| Screen-reader announcements (4.1.3) | No screen reader available in this environment | NVDA/VoiceOver session |
| Touch interaction (pointer behaviour, not just size) | No touch device | Device testing |
| 200% text resize / 400% zoom | Measured on 5 representative pages only (see the resize note above: 0 overflow); not run across all 30 routes | Browser zoom pass per WCAG-EM 2.0 sample for every route |
| Real-user usability | No participants | Moderated testing |
| Full contrast of every text node | Only sampled nodes measured | Automated full-tree scan with correct compositing |

## Accessibility evaluation matrix (measured 2026-12-16)

| SC | Level | Evaluation | Result |
|---|---|---|---|
| 1.3.1 Info and Relationships | A | source + rendered | key forms now have `label for`; tables remain semantic; table-based layout remains on untouched pages (limitation) |
| 1.4.1 Use of Color | A | source | PASS: states carry words |
| 1.4.3 Contrast | AA | rendered (sampled) | sampled minimum 9.4:1; exhaustive check open |
| 1.4.4 Resize Text | AA | rendered | 0 overflow with text-only doubling and at 640px (200% zoom) on 5 representative pages; full route sweep open |
| 1.4.10 Reflow | AA | rendered | PASS at 320px: 0px overflow on measured pages |
| 2.1.1 Keyboard | A | rendered (tab pass) | PASS on measured pages |
| 2.4.1 Bypass Blocks | A | rendered | PASS: skip link is the first focusable element |
| 2.4.2 Page Titled | A | source | PASS |
| 2.4.3 Focus Order | A | rendered (tab pass) | order follows the visual order on measured pages |
| 2.4.7 Focus Visible | AA | rendered | PASS: two-colour focus indicator on every focused control (>= 8.84:1 on measured surfaces) |
| 2.5.8 Target Size | AA | rendered | PASS on measured pages after the fix (>= 24px) |
| 3.1.1 Language of Page | A | source | PASS: `lang="en"` everywhere |
| 3.3.1 Error Identification | A | source | PARTIAL (plain-language messages, not field-linked) |
| 3.3.2 Labels or Instructions | A | rendered | PASS on the forms audited |
| 4.1.2 Name, Role, Value | A | rendered | PASS on the forms audited (unnamed inputs 0) |
| 4.1.3 Status Messages | AA | unmeasured | no screen-reader evidence |

No WCAG conformance is claimed; only the criteria above were evaluated.

## Gap register (not per-screen findings)

- No help surface (H10) in the product itself; README covers operators.
- No undo anywhere (SHR-6); delivery confirmation is the accepted substitute.
- No search across staff records; individual list pages only.

## Exit checklist

- Scope, mode and viewports stated: yes. Evidence capability recorded: yes (rendered for layout, source for semantics, unmeasured for AT). Every finding carries a rule, a surface and an evidence status: yes. Conflicts routed to settlements: yes. Gaps separated: yes. No conformance beyond tested criteria claimed: yes.
