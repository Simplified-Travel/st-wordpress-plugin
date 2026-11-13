# CLAUDE.md

WordPress plugin that embeds the Simplified Travel widget. Design notes: `docs/design-notes.md`.

## Rules that matter

- The widget is a **classic script, not a module**, pinned to a version, bundled in `assets/`. No CDN.
- Keep the private planner key in PHP only; never print it into a page.
- Escape everything printed (`esc_attr`, `esc_html`, `esc_url`); check capabilities and nonces on settings and REST routes.
- Plugin text is "plan", not "itinerary". Prefix everything `st_` / `ST_`.
- Don't edit the widget file by hand; update it from an SDK release.
