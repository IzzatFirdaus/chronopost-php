# Chronopost design policy (v1.1.0)

Chronopost's own UI/UX policy. It applies the framework research in `docs/framework-ui-ux` where relevant, but its decisions are Chronopost's, chosen for this application's users and identity, not copied from another repository.

## Visual identity

The restored 2018 identity is kept: the blue-and-yellow courier palette, the header banner image, the boxed page frame, the compact table-based data presentation. Modernisation is controlled: spacing, contrast, focus states, layout behaviour and semantics improve; the branding does not change.

## Colour system (CSS custom properties in `css/ui.css`)

| Token | Value | Use |
|---|---|---|
| `--cp-blue` | `#2284d5` | header band, primary accent (the 2018 header blue) |
| `--cp-blue-dark` | `#0a2f5b` | body background (2018), footer text |
| `--cp-yellow` | `#ffcc00` | 2018 accent strip, warning states |
| `--cp-surface` | `#ffffff` | page surface |
| `--cp-bg-page` | `#0a2f5b` | page ground |
| `--cp-text` | `#222222` | body text |
| `--cp-text-muted` | `#555555` | secondary text (4.5:1+ on white) |
| `--cp-border` | `#c9d4de` | table and control borders |
| `--cp-link` | `#00509e` | links on white (contrast >= 4.5:1) |
| `--cp-success` | `#1d6f42` | success text (paired with words always) |
| `--cp-danger` | `#b3261e` | error text (paired with words always) |
| `--cp-focus-inner` / `--cp-focus-outer` | `#000000` / `#ffcc00` | two-colour focus indicator (black ring >= 18:1 on light surfaces; yellow ring 8.84:1 on navy, 13.89:1 on black) |

Rules: every hue carries meaning (UI-2); no state is communicated by colour alone (UI-3, WCAG 1.4.1); the palette adds no decorative gradient.

## Typography

- Family: Verdana, Arial, Helvetica, sans-serif (2018 choice kept; no external fonts).
- Scale (UI-1: three steps plus the dense data size): page title 18px, section 14px, body 13px (raised from the 2018 11-12px), table data 12px (the 2018 density is kept only inside data tables), line height 1.45.
- Labels are never larger than the data they label (Tognazzini Readability).

## Spacing

8px base scale: 4, 8, 16, 24. Space carries grouping (UI-6, Laws of UI 3); borders are not used where space suffices.

## Layout

- Fluid container: `max-width: 960px`, `width: 100%`, centred, with 16px page gutters; authenticated shell `max-width: 1040px`.
- Public pages use one shell (`.cp-page`): compact brand header, yellow accent rule, main region, footer.
- Authenticated pages share one header component (`headerParcel.php`): compact brand bar with account actions and a role-aware banded navigation (Overview, Shipments, Reports, Manage; courier sees only its workflow).
- No fixed-width element may force horizontal page scrolling at 320px (WCAG 1.4.10).
- Tables of shipment data stay semantic `<table>`; wide tables scroll horizontally inside a labelled wrapper, never the page.
- Presentation-only tables are replaced by semantic HTML and CSS layout on the pages redesigned in v1.1.0 (homepage, tracking, logins, overview). Pages not redesigned keep their 2018 tables and receive the responsive CSS layer.

## Buttons and controls

- One button vocabulary (styled `input[type=submit]`, `button`, `input[type=button]`, `input[type=reset]` elements in `ui.css`, no alias class); minimum target 24×24 CSS px (WCAG 2.5.8) and primary actions aim for 40px height (Fitts margin, not a conformance claim).
- `<input>`/`<select>`/`<textarea>` share one style; every control has a visible focus indicator (2.4.7).

## Forms

- Every input has an accessible name (`<label for>` or wrapping `<label>`); placeholder is never the only label.
- Required fields are stated in text near the form.
- Errors: plain language, near the source, non-blaming (H9); never mark a field the user is still typing in.
- Server-side validation remains authoritative; JS validation stays as a convenience.

## Navigation

- Banded by task (IA-2): public band (Home, Track), account band (Customer login, Staff login), and, once authenticated, the role's own band (Shipment, Manage, Report, Password, Logout).
- The current location is identifiable, and the authentication state is visible (H1, TOG-3).
- Officer-only destinations never appear to couriers or customers, and guards remain the authorisation mechanism (menu hiding is not).

## Tables and data presentation

- Real data stays in `<table>` with `<th>` headers; layout-only tables are replaced by CSS layout where touched.
- Chronological shipment history reads oldest to newest with a status column, never colour alone.
- Long cell values wrap; the table scrolls inside its region if needed.

## Status indicators

Statuses (In Transit, Landed, Delivered, Completed, Picked Up) are words first; any added tint is secondary and must keep >= 4.5:1 for the word itself.

## Feedback and errors

- Success pages state what now exists (SHR-4).
- The delivery action keeps its confirmation (TOG-6) and remains POST+CSRF.
- Authentication errors state what to do next ("check your username and password").

## Responsive behaviour

Breakpoints: 768px (stack two-column layouts), 480px (single column, compact header). Required widths (the harness measures all six): 320, 390, 768, 1280, 1440, 1920. Images scale (`max-width: 100%`); the header banner does not force overflow.

## Accessibility requirements

Target WCAG 2.2 AA. Required for v1.1.0:
- 1.3.1/4.1.2: labels for every form control; semantic tables.
- 1.4.1/1.4.3/1.4.11: non-colour indicators; >= 4.5:1 text contrast; >= 3:1 borders and focus.
- 1.4.4/1.4.10: 200% text resize; no page-level horizontal scroll at 320px.
- 2.1.1/2.4.3/2.4.7/2.4.11: keyboard operation, visible focus, focus order, no sticky obstruction.
- 3.3.1/3.3.2: identified errors and instructions.
- 3.1.1: `lang` on `<html>`; 2.4.2: descriptive titles.

Not claimed: WCAG conformance certification, screen-reader verification, real-user testing.
