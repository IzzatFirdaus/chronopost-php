# Chronopost: UI/UX audit report (v1.1.0)

Audit id: AUD-20261216-001. Mode: M4 product audit with WCAG 2.2 AA overlay (bounded).
Rendered evidence: TRUE for layout, viewport and accessible-name checks (headless Chromium, `scripts/ui-measure.js`, evidence in `%LOCALAPPDATA%\Chronopost\evidence\ui-baseline`). UNMEASURED: screen-reader behaviour, real-user testing, touch-target sizes of every control.

## Scope and coverage

- Surfaces: all 46 PHP entry pages under `public/`, grouped as public (homepage, tracking, result), customer (register/login), officer (login, dashboard, registration, lists, search, reports, office/personnel/customer management, password), courier (login, list, edit, delivery, history).
- States covered: populated and error/not-found (tracking), default form state, denial redirects (via the 41 browser journeys). Empty list states and server-error states were inspected in source only.
- Viewports: 320, 390, 768, 1280 (and 1440 by CSS reasoning; not separately measured). Themes: one theme exists; none was invented.
- Frameworks applied: Heuristics H1-H10, WCAG 2.2 AA criteria in the overlay, Shneiderman SHR-1..7, Fitts/Hick (Laws of UX), Laws of UI 1-7, Gestalt GT-1..6, Norman NRM-1..6, IA-1..6, GP-1..5, TOG-1..8.

## Findings

Status after implementation (2026-12-16). Measurements from `scripts/ui-measure.js`; final evidence in `%LOCALAPPDATA%\Chronopost\evidence\ui-v110-final`.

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
| 200% text resize / 400% zoom | Not run this session | Browser zoom pass per WCAG-EM 2.0 sample |
| Real-user usability | No participants | Moderated testing |
| Full contrast of every text node | Only sampled nodes measured | Automated full-tree scan with correct compositing |

## Accessibility evaluation matrix (measured 2026-12-16)

| SC | Level | Evaluation | Result |
|---|---|---|---|
| 1.3.1 Info and Relationships | A | source + rendered | key forms now have `label for`; tables remain semantic; table-based layout remains on untouched pages (limitation) |
| 1.4.1 Use of Color | A | source | PASS: states carry words |
| 1.4.3 Contrast | AA | rendered (sampled) | sampled minimum 9.4:1; exhaustive check open |
| 1.4.4 Resize Text | AA | source | viewport meta added; 200% not run (open) |
| 1.4.10 Reflow | AA | rendered | PASS at 320px: 0px overflow on measured pages |
| 2.1.1 Keyboard | A | rendered (tab pass) | PASS on measured pages |
| 2.4.1 Bypass Blocks | A | rendered | PASS: skip link is the first focusable element |
| 2.4.2 Page Titled | A | source | PASS |
| 2.4.3 Focus Order | A | rendered (tab pass) | order follows the visual order on measured pages |
| 2.4.7 Focus Visible | AA | rendered | PASS: 3px outline on every focused control |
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
