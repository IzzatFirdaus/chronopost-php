# Chronopost: UI/UX source review (v1.1.0)

Audit id: AUD-20261216-001. Date: 2026-12-16. Mode: M4 product audit with the WCAG 2.2 AA overlay (bounded).
Rendered evidence: TRUE for layout/viewport/accessible-name checks (headless Chromium via the installed Playwright library, `scripts/ui-measure.js`); UNMEASURED for screen-reader behaviour and manual user testing.

## Framework documents inspected

All twelve documents in `docs/framework-ui-ux/` of `IzzatFirdaus/umamusume-laravel13` were read:
`_audit-prompt.md`, `design-framework-index-2026-10-21.md`, `laws-of-ux-2026-10-21.md`,
`uilaws-2026-10-21.md`, `usability-heuristics-2026-10-21.md`, `shneiderman-golden-rules-2026-10-21.md`,
`tognazzini-first-principles-2026-10-21.md`, `gerhardt-powals-principles-2026-10-21.md`,
`gestalt-principles-2026-10-21.md`, `norman-interaction-principles-2026-10-21.md`,
`information-architecture-principles-2026-10-21.md`, `wcag-2.2-accessibility-2026-10-21.md`.

## Source versions

| Field | Value |
|---|---|
| Repository | `IzzatFirdaus/umamusume-laravel13`, branch `master` |
| Local checkout used | `D:\Projects\umamusume-laravel13` at `5b2fb047219cd8d9ba77cf0c4bbefdaa1ea442ea` (branch `nativephp/local-dev-20261216`) |
| Consistency check | Every `docs/framework-ui-ux/*.md` blob hash in the local checkout equals the blob hash served by GitHub `master` (verified 2026-12-16 with `gh api`), so the local copies are the canonical content even though the checkout HEAD differs |
| Documents dated | 2026-10-21 |

## External source verification (2026-12-16)

| Source | Finding |
|---|---|
| WCAG 2.2 errata (w3.org/WAI/WCAG22/errata, last modified 2026-12-03) | Errata exist but all current entries are **editorial**; none changes a Level AA success criterion used here (1.4.1, 1.4.3, 1.4.11, 2.1.1, 2.4.7, 2.4.11, 2.5.8, 3.3.1, 3.3.2, 4.1.2, 4.1.3) |
| lawsofux.com index (fetched 2026-12-16) | Now lists **30** entries: the 2026-10-21 collection had 29 (28 plus Zeigarnik), and **Working Memory** has since been added. The framework file remains a snapshot; this discrepancy is recorded, not silently patched |
| uilaws.com, NN/g, askTog | Not re-fetched this session; the framework files' own provenance limits stand |

## Primary and secondary sources

The framework files already record their provenance limits; carried into this audit:

- **gerhardt-powals**: primary paper paywalled; nine items in a secondary deck, conventionally ten; items 5/6 split unconfirmed.
- **information-architecture**: Dan Brown's prose unread; the eight names and one-line summaries are mirrored.
- **norman**: the book was not fetched; quotations come from the encyclopedia entry; the six-principle set is convention.
- **tognazzini**: the sixteen are the original edition's; the 2014 revision truncated and its final count is unverified.
- **laws-of-ux / uilaws**: two different collections; Closure and Continuity are uilaws.com's, Common Fate is Gestalt's and neither collection publishes it.

## Framework conflicts and their resolution for Chronopost

| Conflict | Resolution applied here |
|---|---|
| Target size: WCAG 2.5.8 AA is 24×24; Fitts / house preference suggests 44 | Chronopost policy: 24×24 CSS px minimum for every control (2.5.8, the normative bar); 44px is used for primary actions where the layout allows, described as a margin, never as 2.5.8 conformance |
| Feedback 50ms vs 400ms | Both kept: 50ms is acknowledgement (button state), 400ms is response (server round-trip); the app is server-rendered, so acknowledgement is the browser's own control feedback |
| Density vs disclosure | Chronopost's shipment tables are dense by nature (a courier list); density is confined to data tables, every other screen previews |
| Closure vs honesty | Visual closure allowed; a partial state must never claim completeness in text |

## Distinctly Chronopost

The TrainerDesk documents' repository-specific rulings (44px house rule, dark theme deviations, Database-section exemptions) are **not** adopted as Chronopost requirements. Chronopost's own policy is in `design-policy.md`.
