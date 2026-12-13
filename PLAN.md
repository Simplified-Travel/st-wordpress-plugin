# Plan: WordPress plugin

Where the plugin stands (2026-12-05; first written 2026-11-13). The design notes and open questions are in
[docs/design-notes.md](docs/design-notes.md); the widget it bundles is planned in `st-frontend-sdk/PLAN.md`.

## Where things stand

**Released:** `v0.5.0` (the widget's base text size follows the page, so tools like OneTap that change the text size resize it; SDK widget `v0.6.0`).
**Next: `0.6.0`**, bundling SDK widget `v0.6.1`: replacing a stop no longer makes the page jump, and the stop's label stays beside its
progress. It adds a **Design** tab to the settings page (starter text and a download of `docs/PLANNER-DESIGN-GUIDE.md`, for changing the
planner's look with an AI assistant) and hides the Flow setting for now (`st_hidden_fields()`). A `v*` tag runs `.github/workflows/release.yml`:
lint, the two PHP test scripts, a check that the tag matches the plugin `Version`, then the zip. This is the **plain embed**: the widget runs in the visitor's browser, plans are anonymous.

First real install: the Chattahoochee Hills site (a block theme on WP Engine). What it showed, and the follow-up list for
client-agnostic changes, is in [docs/feedback-chattahoochee-hills.md](docs/feedback-chattahoochee-hills.md) and
`chatthills/PLAN.md` (section B). Done from it so far: the rename, the Settings-link fix, the Google Map ID setting, a widget that
a custom skin can use.

**What it does**

- Settings > Simplified Travel: **Environment** (Production, the default, or Development for testing; Development shows a
  warning in the admin and a "Simplified Travel test environment" line above the widget), the planner, the site's own
  Google keys (one, or separate maps and photos), the flow, the longest trip.
- The API, Supabase and realtime values are built in (`includes/environments.php`), the same for every client. All
  public by design. `ST_API_URL` in `wp-config.php` overrides the API address for our own testing; it is deliberately
  not a setting.
- `[simplified_travel]` with `planner`, `flow`, `max_days`, `locale`, `plan_id`. Keys and URLs come only from the
  settings. The script is a classic script, printed only on a page with the shortcode, with optimiser opt-outs.
- The widget file is a pinned SDK release in `assets/` (version in `assets/WIDGET_VERSION`), checked against its sha256.
  `bin/update-widget.sh vX.Y.Z` changes it.

**Checked in a real WordPress 6 container (default theme):** activates with no PHP errors; settings save and read back,
with cleaning; the shortcode markup is escaped; the widget mounts; a full plan builds from the page (sign-in,
realtime, generation, photos, share and print buttons, three-thought progress); the environment switch, warning and
test notice; a template, text and CSS change from outside the plugin (a snippet printed after the widget script). The
released zip was unpacked and its widget checksum matched the SDK release.

**Not checked:**

- **Uploading the zip** to a real or staging WordPress (the container runs the source folder).
- Other themes, and page-cache or optimiser plugins.
- **CORS from a real client domain** to the production and development APIs.
- A plan built through the real production or development API from the plugin (the container used the local platform
  through `ST_API_URL`).

## How to work on it

- Container: `docker compose up -d`, then `bin/dev-setup.sh`; site at `http://wp.localhost:8890` (admin / admin; local
  only). It is on `wp.localhost` because browsers send every `localhost` cookie to every port and Apache answers 400
  when the header gets too big. The setup script sets `ST_API_URL=http://localhost` so it talks to the local platform.
- To try an unreleased widget: copy the SDK's `packages/widget/dist/plan-widget.js` over `assets/plan-widget.js`, then
  `git checkout assets/plan-widget.js` afterwards. Do not commit it.
- Tests: `php tests/attributes-test.php`, `php tests/wordpress-stubs-test.php` (stand-ins for WordPress functions: they
  check our logic, not the integration).
- Release: bump `Version` and `ST_VERSION`, `bin/update-widget.sh` if the widget changed, merge, then tag `vX.Y.Z`
  (ask first; it publishes). `bin/build-zip.sh` builds the same zip locally from the last commit.
- The SDK repo is private, so downloading its releases needs `gh` signed in. Do not read `.env` files.

## Next

1. Upload the zip to a staging WordPress and look at it on a second theme.
2. **Custom CSS** settings field (offered, not built): escaped CSS printed after the widget's stylesheet.
3. A **skin script** field for template JavaScript (limit to users with `unfiltered_html`), only if a client needs
   template changes.
4. `wp-config.php` constants as an alternative source for settings.
5. **The proxy and the API-key field**, which wait on platform work (external reference on a plan, creating and
   starting plans with a planner key, channel signing with the key). The key becomes a password-type field, never
   printed; if a key identifies its planner, the Planner field goes away (confirm on the platform first).
6. A "Customizing" page in the docs from the example that worked: `wp_add_inline_script( 'simplified-travel-planner', $js,
   'after' )` with `SimplifiedTravel.configure({ messages, templates })`, and CSS in `wp_head`.
