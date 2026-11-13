# WordPress plugin: design notes

Status: **first version built (the plain embed)** (the repo was created 2026-11-12; these notes moved here from `st-frontend-sdk`). This collects everything decided or suggested so far about a WordPress plugin that
packages the SDK. Nothing here is built except the pieces marked "done". Items are marked **Decided**,
**Idea** (suggested, not confirmed) or **Unknown** (needs checking).

## Goal

A plugin that packages the built widget (`packages/widget/dist/plan-widget.js`) so a site owner can add the plan
builder to a WordPress install without writing code. It lives in its own repo (this one), separate from the SDK: a different toolchain (PHP) and a
different release rhythm. The SDK's docs are in `st-frontend-sdk/docs` (skinning.md, google-keys.md).

## What the plugin ships

**Idea**, to confirm when work starts:

- A shortcode and a block that print the `data-st-plan` element, with attributes for the plan builder (kiosk) or a
  saved plan.
- Settings for the API URL, the planner context and the realtime URL, and **the site owner's own Google key**
  (one key, or separate maps and photos keys), passed to the widget as `data-google-key`,
  `data-google-maps-key` and `data-google-photos-key`. Those keys are public by design, restricted by website in
  Google's console, so printing them in the page is fine; the guide for the site owner is the SDK's
  `docs/google-keys.md`. Not to be confused with the private planner key below.
- The widget script enqueued as a **classic script, not a module**, pinned to a version, and kept out of
  optimiser minify, combine and defer rules. WordPress optimisers break module scripts, which is why the build is
  a classic IIFE.
- An option to load a skin stylesheet (and later a skin script for templates), as in [skinning.md](skinning.md).

**Decided:** the plugin bundles the built widget; there is no CDN. A build script downloads a pinned version of
`plan-widget.js` from the SDK's GitHub release (attached by the SDK's release workflow, with a sha256) into
`assets/`, and it is committed. The SDK repo is private, so the download needs `gh` authenticated. A CDN can be
looked at later if a client wants it.

## Identity: two ways, and they can coexist

### 1. Anonymous kiosk or Supabase accounts (no WordPress involvement)

The widget runs in the visitor's browser and calls Supabase and the platform directly, so a WordPress page behaves
exactly like a standalone page. The plugin only delivers the script.

- **Done** (PR #5): `AuthProvider` and an anonymous Supabase implementation in `packages/core`.
- **Planned:** email sign-in by one-time code, entered in the widget. There is no magic link, so no redirect URL
  and the visitor never leaves the page. The Supabase email template must include the code itself, not only the
  link.
- **Unknown:** the platform's endpoint for a user's plan list ("my plans").
- WordPress users and Supabase users would be separate identities unless we decide to bridge them.

### 2. WordPress owns the user

**Idea, and the direction preferred so far.** The plugin keeps WordPress in charge of who the visitor is, and the
platform is reached with a private planner API key that never reaches the browser.

- The plugin's PHP calls the platform with the planner's `X-API-Key`. It lists a user's plans on a "my plans"
  page, and opens one on a detail page, by querying the API.
- The widget runs the same builder as a kiosk visitor, but its writes (create a plan, start it, sign the realtime
  channel) go through **WordPress REST endpoints** (a proxy). The proxy checks that the plan belongs to the
  logged-in user, then forwards the call with the key. The widget just has its `apiUrl` pointed at the proxy.
- A logged-out visitor falls back to the anonymous kiosk flow.
- The SDK side of this is the `AuthProvider` interface: it only asks for request headers, so a WordPress proxy
  is another implementation and the widget code does not change.

**Alternative:** the platform issues a short-lived token scoped to one plan, which the browser uses directly. It is
cleaner at runtime but needs new platform work. The proxy was preferred because it needs less of that.

## Ownership is a tag

**Decided.** A plan does not need to be owned by a platform user per WordPress user. Instead:

- A plan carries an **external reference** (for example the WordPress user id) that the plans endpoint can filter
  on. WordPress lists a user's plans by searching with that filter.
- With the planner's key, WordPress can see **every plan any user of that planner created**, and is responsible
  for its own searching and filtering. If WordPress keeps a table of user to plan ids, it is a convenience, not
  the source of truth.

## Platform work this needs

None of it exists yet. It belongs in `st-platform`, not here (see `../st-platform/PLAN-frontend-sdk.md`).

1. A plan field for the external reference, accepted when a plan is created.
2. A filter on it in the plans endpoint. Plans already have filters such as `mode-equals`, and planners already
   have an `externalRef`, so there is a pattern to follow.
3. Creating and starting plans with a planner's `X-API-Key` (to confirm: who the plan belongs to when there is no
   Supabase user).
4. **Unknown:** whether realtime channel authorisation (`POST /broadcasting/auth`) accepts a caller using the key.
   If it does not, the proxy cannot sign the channel and live generation will not stream through it.
5. Already on the platform's list: a non-admin credential for provisioning planners, and a demo cap and expiry.

## Things to remember

- The planner's private `X-API-Key` (for the proxy design) becomes a settings field only when something uses it: password-type, never printed, masked on redisplay, optionally a `wp-config.php` constant. If a key identifies its planner, the Planner field goes away; check that on the platform first.
- Keep the private key in PHP only. Never print it into a page or pass it to the widget.
- The proxy must check ownership on every call, or any logged-in visitor could read or start another visitor's plan
  by guessing an id.
- Page caching, CSP headers and optimiser plugins can all affect a script that talks to another origin and
  opens a WebSocket. The realtime server is on another host (`wss://`), which a strict CSP must allow.
- A heavy theme can restyle the widget. The CSS survives a hostile theme (checked on `playground/hostile.html`),
  and `isolate` (Shadow DOM) mode is planned for stubborn ones. The guide for skinning is [skinning.md](skinning.md).
- Size: the plugin loads the whole widget on every page that uses it, so the 20 KB gzip budget matters here too.
  Lazy-load heavy parts (maps, sign-in).
- The demo pipeline builds a page and skin for a planner from a static mockup; a WordPress site would use the same
  skin files, enqueued by the plugin.

## Open questions

- Is the proxy the first version, or do we want the platform's per-plan token?
- One planner key per WordPress site? Where does the site owner paste it, and how is it stored?
- Do we ever bridge WordPress users and Supabase users, or keep them separate?
- Block, shortcode, or both at first?
- Which pages does the plugin create (builder, my plans, plan detail), and which does the site owner build?
