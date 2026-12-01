# Design

## Visual World

The public and administrative interfaces use an academic editorial direction inspired by institutional handbills: strong blue fields, gold accents, warm paper surfaces and prominent editorial type.

## Palette

- `--blue-950`: #10284f
- `--blue-800`: #163a78
- `--gold-500`: #d8a829
- `--paper`: #f7f3e8
- `--ink`: #1e2433

## Typography

- Display: Georgia for headings and editorial emphasis.
- Interface: Segoe UI/Arial for navigation, forms and dense information.

## Layout

- Wide desktop container with strong vertical rhythm.
- One-column, touch-friendly layouts below 800px.
- Public pages use a compact institutional hero; backoffice uses a fixed navigation rail.

## Components

- Six-pixel action buttons and twelve-pixel content cards.
- Gold is reserved for primary actions, dates and visual emphasis.
- Status and error messages use explicit copy rather than colour alone.
- Forms use visible labels, keyboard focus and server-side validation.

## Interaction

- The pre-application is a five-step client-side flow with final server validation.
- Navigation collapses behind a labelled menu control on small screens.
- Course and application filters submit through standard forms.
