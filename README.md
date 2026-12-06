# st-wordpress-plugin

WordPress plugin that adds the Simplified Travel plan builder to a site. It bundles the built widget from
[st-frontend-sdk](https://github.com/Simplified-Travel/st-frontend-sdk) (a pinned release, no CDN).

Status: first version, the **plain embed**. The widget runs in the visitor's browser and the plugin delivers the
script. Plans are anonymous. WordPress-owned users and the proxy wait on platform work; see
[docs/design-notes.md](docs/design-notes.md).

## Use

1. Install and activate the plugin (copy this folder to `wp-content/plugins/simplified-travel-planner`).
2. Settings > Simplified Travel: the **planner**, and optionally your own Google keys
   ([how to create them](https://github.com/Simplified-Travel/st-frontend-sdk/blob/main/docs/google-keys.md)), the
   flow and the longest trip. The API, Supabase and realtime addresses are built in and the same for every client; the
   **Environment** switch is Production (live, the default) or Development (testing). While Development is on, the
   settings page warns and visitors see a "Simplified Travel test environment" line above the widget.
   **Google Map ID** is a Map ID from Google Cloud, not a key; it is only used by a skin that draws interactive maps
   (printed as `data-google-map-id`).
3. Put `[simplified_travel]` on a page. Options: `planner`, `flow` (`survey` or `conversation`), `max_days`,
   `locale`, or `plan_id` to show one saved plan instead of the builder. Keys and URLs are site settings only, so
   page editors cannot change them.

The script loads only on a page that has the shortcode.

### Replacing an older "Simplified Travel" plugin

The plugin's folder and name are `simplified-travel-planner` ("Simplified Travel Planner"). A site may already have an
older plugin called "Simplified Travel" (folder `simplified-travel`), for example one built for the site before this
one. Deactivate and delete it first (Plugins > Installed Plugins), then install this one, so the two never run side
by side. This plugin does not touch the older plugin's settings. If you had an earlier 0.1.x release of *this* plugin
under the old folder name, the same swap applies; the settings (`st_settings`) and the `[simplified_travel]`
shortcode carry over unchanged.

## Widget version

`assets/plan-widget.js` is a pinned SDK build; the version is in `assets/WIDGET_VERSION`.

**Now: `main-1bf661f`, an unreleased build of SDK `main` (PR #33).** The last SDK release, v0.2.0, is older than the skinning
guide: it has no `ctx.part`, `ctx.regeneration`, `transformText`, the transport question or `data-st-state`, which a custom skin
needs. This build is the one the Visit Thunder Bay and Chatt Hills demos use. **Replace it with a released version
(`bin/update-widget.sh vX.Y.Z`, needs `gh` signed in since the SDK repo is private) before publishing a plugin release.**

## Releasing

Bump `Version` in `simplified-travel-planner.php` and `ST_VERSION`, merge, then `git tag v0.2.0 && git push --tags`. The
workflow lints, runs the tests, checks the tag matches the plugin version, and attaches
`simplified-travel-planner-<version>.zip` to a GitHub release. That zip is what a site owner uploads under Plugins > Add
New > Upload (it holds only the plugin and the bundled widget). `bin/build-zip.sh` builds the same zip locally
from the last commit. **The release workflow has not run yet.**

## Try it in a container

No WordPress needed. `docker compose up -d`, then `bin/dev-setup.sh` (installs WordPress, activates the plugin, makes a
page with the shortcode). Open http://wp.localhost:8890/plan-builder/ (admin: http://wp.localhost:8890/wp-admin, admin /
admin). The setup script sets the planner (`leif`) and a `ST_API_URL` constant in `wp-config.php`, which points the plugin at the local platform (`http://localhost`). That constant is for our own testing only, deliberately not a setting; without it the plugin uses the Environment switch. The plugin folder is mounted, so edits show at once.
The site is on `wp.localhost`, not `localhost`: browsers send every `localhost` cookie to every port, and the
cookies from your other local apps can make the request too big (Apache answers 400 Bad Request, "Size of a request
header field exceeds server limit"). Chrome and Firefox resolve `*.localhost` by themselves. Stop with `docker compose down`; add `-v` to wipe the site. For local use only. The platform must allow the
origin `http://wp.localhost:8890` for the page to talk to it.

## Tests

`php tests/attributes-test.php` and `php tests/wordpress-stubs-test.php`. The second uses stand-ins for the
WordPress functions, so it checks our logic, not the integration. The plugin has been run in a real WordPress (the container above): see the PR for what was checked.
