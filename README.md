# Credits (parent theme)

Shared theme for the Credits sites. Activate a child theme (`counselor-credits`); the parent on its
own shows neutral wording, no state statuses and no page patterns.

## What lives where

- **Parent (here):** templates, components (`style.css`), the `state` post type, guides, helpers.
- **Child:** palette, wording, state statuses, planned states, block patterns, site-only CSS.
- **Plugin (not built yet):** business logic, e.g. the free check, payments, course handoff.

## Child hooks

| Filter | Supplies |
|---|---|
| `credits_text` | Template wording; keys are in `inc/content.php` |
| `credits_header_button_url` | Where the header button goes |
| `credits_state_statuses` | Status categories (none by default) |
| `credits_planned_states` | Status slug => state names for the homepage |
| `credits_footer_after_legal` (action) | Anything below the footer disclaimer |

## Homepage

- A Page set as the static homepage, filled from the child's Homepage pattern. `front-page.php` only wraps it.
- State dropdown and cards are shortcodes: `[credits_state_select]`, `[credits_state_cards]`, `[credits_state_chips names="..."]` (`inc/states.php`).

## State pages

- `state` post type, plus the `topup_status` taxonomy when a child supplies statuses: `inc/states.php`.
- Each page's body is built from a child pattern and keeps its own copy afterwards.
- `single-state.php` wraps the content; `archive-state.php` is `/states/`: all 50 states, linked where a page title matches.
- The editor loads parent and child `style.css` (`inc/editor.php`). Write block-page rules as `.block-page <selector>`, with the space.

## Guides

- Ordinary posts. Setup: a Page "Guides" set as the Posts page, permalinks `/guides/%postname%/`.
- Templates: `home.php`, `single.php`, `archive.php`, `template-parts/post-list.php`; helpers in `inc/guides.php`.

## Per site, in the admin

- Menus (Primary and Footer). There are no built-in links, and assignments are per theme.
- Site title (drives the text logo), Reading settings, permalinks, page content.

## Maybe later

- Move the `state` post type into a plugin, so content survives a theme change.
- After 3 to 5 states, decide whether block patterns still work or fields + a template would be better.
- The default palette in `theme.json` is still Counselor's; children override it in full.
