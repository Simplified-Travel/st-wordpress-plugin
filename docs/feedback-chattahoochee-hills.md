# Plugin feedback: Chattahoochee Hills demo install

First real-world install of the plugin, on a copy of a client's WordPress site (Chattahoochee Hills, a block theme on
WP Engine, imported into a local Docker site with Duplicator). Written 2026-12-05 against plugin `v0.1.1` (widget
`v0.2.0`). Use this as the source for plugin issues and PRs.

Severity: **High** blocks or misleads a client, **Medium** needs a fix before clients use it, **Low** polish or docs.
"Verified" means I saw it happen; "Unverified" means it is a suspicion to check.

## What was done

1. Installed the **released zip** (`dist/simplified-travel-0.1.1.zip`) by unpacking it into `wp-content/plugins/`
   (the same result as Plugins > Add New > Upload, minus the WordPress upload screen itself).
2. Settings: `environment=production`, `planner=leif` (no Chattahoochee Hills planner exists yet), and the local-only
   `ST_API_URL=http://localhost` constant so the page talks to the local platform.
3. Created the page **Trip Planner Demo** (`/trip-planner-demo/`) containing a Shortcode block with `[simplified_travel]`.
4. Built a real plan from the page (Chattahoochee Hills, Georgia, 18 to 20 Dec 2026). Anonymous sign-in, realtime
   progress thoughts, generation and the day-by-day result all worked. No PHP errors, no console errors seen.

## What worked

- Activation with no errors; the script loads only on the page with the shortcode and carries the optimiser opt-outs.
- The widget mounts inside a block theme's content area and the whole flow completes. CORS from `http://localhost:8085`
  to the local platform was fine.
- The released zip is small and clean (12 files).

## Issues

### 1. High (verified): another plugin with the same folder name is already on the client's site

**Update 2026-12-05:** the stub was the client's *current* implementation, and our plugin is its replacement. So
replacing it is intended, but the plugin still needs a migration note (what the old one did, how to switch over) and
should stay client agnostic: any client may have a homemade plugin with this slug.

The client's site already had a **different** plugin called "Simplified Travel" v1.0.0 (author "Jason Hall",
`https://https://` URIs, description "This is a description of the plugin."), a WordPress Plugin Boilerplate stub
with the same folder and main file: `simplified-travel/simplified-travel.php`. It was **active**.

- Unpacking our zip over it produced a mixed folder: our files next to the stub's `admin/`, `public/` and
  `class-simplified-travel-*.php` files. Our plugin still activated, but the result is not a clean install.
  I moved the merged folder aside and unpacked the zip fresh.
- Through the WordPress upload screen the user would get "replace current with uploaded", which silently replaces the
  stub. That may be fine, but a client would not know the old plugin existed or what it did (unverified: whether the
  stub registered any shortcode or hook that mattered).
- Ideas: (a) document "check Plugins for an existing Simplified Travel entry first, and deactivate and delete it";
  (b) a distinct plugin name and folder (`simplified-travel-planner`), accepting a one-time rename for anyone who
  installed 0.1.x; (c) a short admin notice when a second plugin with a conflicting text domain or function prefix is
  active. Decide before wider release, since a folder rename is harder after clients install it.

### 2. High (verified): the theme's heading and button colours leak into the widget

**Update 2026-12-05: fixed locally, in the theme, with no change to the SDK.** The widget exposes `--st-brand-*`
variables (primary, header-bg, header-title, text, font and more). Setting them on `[data-st-plan]` in the child
theme's `style.css`, plus four selectors that restore the widget's own colour (`.st-day-title`, `.st-survey-title`,
`.st-list-title`, `.st-button`), gave white on `#036067` (about 7:1). What remains for the plugin and SDK: the widget's
selectors are weaker than common theme heading and button rules, so every site needs that second block; and the
`--st-brand-*` variables are not documented anywhere a WordPress client would look. See the plan.

On the Chattahoochee Hills block theme, the widget's day heading is `#990000` on `#314f6a` (about 1.6:1 contrast) and
buttons are `#990000` on coral `#ff6f61`. The heading text is nearly unreadable. The widget sets its background but
not its text colour, so the theme's global `h2`/`button` colour wins.

- The widget's own CSS should set colour for every element where it sets a background (and fall back to a contrast
  pair), or the widget should isolate itself from page CSS (a reset on `[data-st-plan]`, or CSS custom properties with
  safe defaults). That belongs in `st-frontend-sdk`; link the SDK issue here when it exists.
- Until then the plugin's planned **Custom CSS** field is the escape hatch. Document the `[data-st-plan]` selectors.
- Links in the result are coral (`#ff6f61`) on white, also low contrast (about 2.5:1). Same fix.
- Other themes are still untested (PLAN.md already lists this); this theme proves the problem is real.

### 3. Medium (verified): a client has no way to know which planner value to enter

The Planner field is free text. There is no Chattahoochee Hills planner on the platform yet, so I used `leif`. Nothing in
the settings page says where the value comes from, and nothing checks it. A typo would presumably give a broken
widget or a confusing error (unverified; try it).

- Add a **Test connection** button on the settings page (calls the API with the planner and reports the planner's
  name, or a clear error).
- Explain in the field help and the docs that the planner value is issued by Simplified Travel for each client.
- Onboarding step for us: create the planner, experiences and knowledge base before the client installs the plugin
  (see the Visit Thunder Bay demo for what that takes).

### 4. Medium (verified): the page has to be built by hand, and the block editor path is easy to get wrong

On a block theme the shortcode must sit in a Shortcode block. A plain paragraph with the text works too, but nothing
tells the editor that. There is no block, no "insert planner" button, and no example page.

- Build the Gutenberg **block** already mentioned in `docs/design-notes.md` (server-rendered, same attributes as the
  shortcode).
- Offer a **"Create a planner page"** button on the settings page that makes a draft page with the block or shortcode.
- At minimum, document the page markup and the WP-CLI one-liner (see the docs section below).

### 5. Medium (verified): no way to point the plugin at a local or staging API without editing `wp-config.php`

`ST_API_URL` is a constant by design, which is right for clients. For our own demos it meant a `wp config set` step
that is easy to forget, and it silently points the **production** setting at localhost. The Development environment
warning does not appear when the override is active.

- Show an admin notice and the page's test line whenever `ST_API_URL` is set ("API address overridden: http://localhost").
- Document it in a "Testing against a local platform" page.

### 6. Medium (unverified, needs an SDK check): typing a Depart date did not stick

In Chrome, typing the Arrive date worked, but typing the Depart date left it at `2026-02-01` after several attempts; the
fields have no `min`/`max`. Setting the value from script and firing `input` and `change` worked. This may be my
automated typing (Chrome's date field accepts a six-digit year), or the widget re-rendering on each change. Check in
`st-frontend-sdk` with a real keyboard, and check that changing Arrive does not reset Depart.

### 7. Medium (unverified): cookie and consent banners

The site runs a cookie banner (WPConsent). The widget stores an anonymous Supabase session in the visitor's browser and
the plan is built on a third-party service. A client in a regulated region may need to list it in their cookie
policy or gate the widget on consent. Decide what the docs say, and whether the plugin should support "load only after
consent". The banner also overlays the bottom of the page while the widget is long (cosmetic).

### 8. Low (verified): the production path was not exercised

This install used the local platform through `ST_API_URL`, so **CORS from a real client domain to the production API,
and a plan built through production, are still untested** (same as PLAN.md's list).

### 9. Low (verified): settings page and admin were not looked at

I set the options with WP-CLI and did not open Settings > Simplified Travel in the browser. Check it on this site (the
site has Yoast, Gravity Forms, The Events Calendar and others, which can add noise to admin pages).

## Round 2: building the client's design on the plugin (2026-12-05)

The client sent a design (a panel of questions on the left, the plan on the right). It was built once as a skin (`skin.css` plus
`templates.js`) and used on a standalone page and on the WordPress page. What it showed:

### 10. High (verified): the bundled widget is older than the skinning guide

The plugin bundles widget `v0.2.0` (13 Nov). The SDK has had 27 commits since, and the skinning guide describes that newer SDK.
A skin written from the guide failed on the bundled widget with `TypeError: ctx.part is not a function`, and the plan never drew.
Also missing from v0.2.0: `ctx.regeneration` and `ctx.media`, `transformText`, `experience` on a stop, the transport question,
`data-st-state`, the moving progress bar. There is no SDK release after v0.2.0.
- Cut an SDK release (v0.3.0) and a plugin release that bundles it **before** any client skin is built on the plugin.
- The guide should say which release each feature needs, or the plugin docs should name the minimum widget version.
- For this install the installed copy's `assets/plan-widget.js` was replaced with the build the Visit Thunder Bay demo uses
  (not committed; the repo's own PLAN describes this way of trying an unreleased widget).

### 11. High (verified): wrong Google settings break maps and photos silently

Someone saved the settings page with a Google key and a Google **Map ID** (`3e0a2dbababfaec8e49287ff`) in the "Google maps key"
field. The page printed it as `data-google-maps-key`, and the plan came out with **no maps and no photos** and no message
anywhere (the widget leaves out what fails; the settings page does not check). On the same plan with no keys set (the platform's
own Google access) maps and photos both appeared.
- The plugin has **no Map ID field**, and the widget's interactive day maps (which the Visit Thunder Bay demo has) are not in the
  plugin at all. A client who has a Map ID will put it where it does not belong. Add a Map ID setting and the interactive map, or
  say plainly in the field help that only static maps are supported.
- Validate on save: a key starts `AIza` and is about 39 characters; warn when it does not. Better, **Test keys** on the settings page
  (one Static Maps and one Places Photo request, with Google's own error text) and a visible warning when the last test failed.
- A key restricted to other web addresses fails from the client's site and from localhost; the help text should say which
  addresses to allow, including `localhost` for testing.
- The widget should log a console warning when a map or photo request is refused (SDK).

**Update:** the plugin now has a **Google Map ID** field (`data-google-map-id`) and the Map ID was moved out of the maps-key field.
With the key and Map ID set, the skin's interactive day maps and the photos work. The settings page still does not test the keys.

### 11a. High (verified): interactive maps are not in the plugin, and the page-level approach has a trap

The Visit Thunder Bay demo draws interactive Google maps in its own page script, not in the widget. Doing the same on WordPress
meant the skin carries `maps.js` (loaded after the widget). The trap: the widget redraws its DOM as a plan streams in, which
detaches the map's element; putting it back drops Google's advanced markers, so the maps showed no pins. The fix is to keep each
day's map and markers and re-add the markers whenever the element is put back. Every skin will hit this.
- Move the interactive day map into the SDK (as a `ctx.part('map')` option when a Maps key and Map ID are given) or into the plugin,
  so a client does not write this, and so the guide stops describing a page-script workaround.

### 12. Medium (verified): a client skin has no supported place to live

The skin is two files that must load after the widget and before it mounts, only on pages that use the shortcode. With no plugin
feature for this, they went into the **client's child theme** with a small `inc/` file (`wp_enqueue_script` depending on the plugin's
`simplified-travel-planner` handle, priority 20, only when `has_shortcode()`), which worked: the widget mounts after footer scripts
run, so `SimplifiedTravel.configure()` was in time. A client without a child theme has nowhere to put it.
- Document that exact pattern (the handle name is part of the plugin's public surface now; keep it stable).
- Settings fields for **Custom CSS** and a **skin script** (already in the plan), or a "Skin" upload of one CSS and one JS file.
- The brand CSS custom properties (`--st-brand-*`) and the `.st-root` hook worked for tokens; the guide's `#plan` selectors do not
  suit a shortcode (no id), so the docs should use `.st-root` or a wrapper class the shortcode can add (`class=""` attribute).

### 13. Medium (verified): small SDK gaps found while skinning

- The `progress` template's `values` (the survey answers, per the guide) was empty, so a skin that shows the answers beside the
  progress had to remember them itself at form submit.
- `progress.thoughts` is newest first (the guide does not say).
- The map and photo parts leave an empty element when there is nothing to show; a skin has to hide `:empty`.
- A planner's Share and Print only appear when the planner enables them; the Chatt Hills planner has both off, so a skin cannot
  show them. (Not a bug; worth a line in the planner onboarding.)
- The widget root is a size container, so `@container` queries in a skin respond to the planner's own width, not the window's.
  This worked well and should be in the guide as the way to make a skin responsive on WordPress.

### 14. Low (verified): plugin settings keep what a person saves

Opening Settings > Simplified Travel and saving it changed `environment` to `development` (so the test notice appeared) alongside
the keys above. Fine, but it is easy to leave a client on Development by accident; the plan already has a warning, and the page's
test line did show.

## Docs we need (feeds the "documentation for humans and agents" task)

- **Install and set up** for a client: upload the zip, check for the old stub plugin, enter the planner, add the
  page, optional Google keys, what the Environment switch does.
- **Shortcode reference**: attributes, defaults, examples (`plan_id`, `flow`, `max_days`, `locale`).
- **Customizing**: CSS overrides for theme clashes (issue 2), `SimplifiedTravel.configure({ messages, templates })`
  from PLAN.md next-item 6.
- **Troubleshooting**: widget does not appear (shortcode block, caching or optimiser plugins, CORS), plan never
  starts, unreadable colours, consent banners.
- **For agents**: one page (and an `llms.txt`/`AGENTS.md` at the repo root) that states the plugin slug, option name
  (`st_settings`), the exact WP-CLI commands to install, configure and create the page, how to verify (curl for
  `data-st-plan`, the script tag), and the rules from `CLAUDE.md`. The commands used in this install are below.

### Commands that worked (WP-CLI, in a container)

```bash
unzip -q simplified-travel-0.1.1.zip -d wp-content/plugins/        # after removing any existing simplified-travel folder
wp plugin activate simplified-travel
wp option update st_settings '{"environment":"production","planner":"<planner>"}' --format=json
wp config set ST_API_URL http://localhost --type=constant           # local testing only
wp post create --post_type=page --post_status=publish --post_title="Trip Planner" --post_name=trip-planner \
  --post_content='<!-- wp:shortcode -->
[simplified_travel]
<!-- /wp:shortcode -->'
curl -s https://<site>/trip-planner/ | grep -E 'data-st-plan|plan-widget'   # verify it rendered
```

## Environment notes (this demo site, not the plugin)

- Local site: `chatthills/` (Docker: WordPress `php8.2-apache` and MariaDB 10.11, with a `cli` WP-CLI service
  under the `tools` profile), http://localhost:8085. Running `wp rewrite structure '/%postname%/' --hard` rewrote
  `.htaccess` on the imported site; harmless locally but do not do that on a live WP Engine site.
- Merged copy of the stub plus our plugin was kept in the session scratchpad; the original stub is in the Duplicator
  archive.
