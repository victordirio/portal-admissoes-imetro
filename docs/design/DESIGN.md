# Design

## Visual World

The public portal follows the live IMETRO institutional website: a deep-blue header with a gold rule, the unmodified institutional logo, Fraunces headings, Poppins interface text, and white or cool-neutral content surfaces. The backoffice remains task-focused but uses the same palette, typography, and logo.

## Palette

- `--blue-950`: #082F55
- `--blue-800`: #0B4F8A
- `--blue-600`: #0077BE
- `--gold-500`: #DAA520
- `--gold-100`: #F7EBC4
- `--paper`: #F4F7FA
- `--ink`: #0F1A2A
- `--line`: #E1E8F0
- `--muted`: #5A6678

## Typography

- Display: Fraunces, weights 600 and 700.
- Interface: Poppins, weights 400, 500, 600, and 700.
- Source: Google Fonts, matching the fonts loaded by the institutional website.

## Layout

- Header container: 1240px maximum; content: 1200px maximum.
- Institutional header: 76px desktop, 72px compact layout, with a 3px gold lower rule.
- Course cards use a 14px radius; the original quick-access cards on the institutional site use an 18px radius.
- Navigation collapses into a labelled menu at 1100px and below.

## Components

- Primary actions use the institutional gold; deep blue anchors navigation and section headings.
- Font Awesome 6.4.0 supplies the same icon family used on the institutional page.
- Status and error messages use explicit copy rather than colour alone.
- Forms use visible labels, keyboard focus and server-side validation.

## Interaction

- The pre-application is a five-step client-side flow with final server validation.
- Navigation collapses behind a labelled menu control on small screens.
- Course and application filters submit through standard forms.
