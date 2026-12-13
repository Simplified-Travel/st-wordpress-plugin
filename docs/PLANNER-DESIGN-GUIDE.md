# Planner design guide (for the AI assistant)

You are helping the owner of a WordPress site change how their **Simplified Travel trip planner** looks. The owner may not be technical. Read this whole file before you change anything.

## What you are working on

The Simplified Travel plugin puts a trip planner on any page that has the `[simplified_travel]` shortcode. The plugin draws the planner with a script called the **widget**. The widget does the work (questions, creating the plan, showing it). The site's **skin** decides how it looks. A skin is a few files in the site's theme:

| File (usually in the theme's `assets/planner/` folder) | What it is |
|---|---|
| `*-planner.css` | Colours, fonts, spacing and layout. |
| `*-planner.js` | Optional. Replaces the planner's HTML for a different layout. |
| `*-maps.js` | Optional. Draws the day maps. |
| `inc/*-planner.php` in the theme | Loads the files above on pages that use the shortcode. |

Find them first: search the active theme (or child theme) for `simplified_travel` and `SimplifiedTravel.configure`. If the site has **no skin yet**, create one: a CSS file in the child theme, loaded with `wp_enqueue_style` on pages with the shortcode, after the plugin's own styles. Never edit a parent theme; use a child theme.

## Rules

1. **Change only the skin files.** Never edit the plugin or its widget file (`plan-widget.js`, `plan-widget-conversation.js`). A plugin update replaces them, and your changes would be lost.
2. **Back up before every change.** Copy the skin files into a `planner-backups/<date-time>/` folder next to them, then edit. Tell the owner how to go back ("I can restore the backup from 14:32"). If the site is in git, commit before and after instead.
3. **Start small.** Use the least change that does the job, in this order: tokens (a few colours and fonts), then CSS rules, then HTML templates. Most requests are tokens or CSS.
4. **Work on the local or staging copy.** Never on the live site.
5. **Keep it accessible.** Keep visible keyboard focus. Keep text contrast at 4.5:1 or better (3:1 for large text). Keep the text size following the page: leave the base font size as `inherit` unless the owner asks for a fixed size. This lets visitors' text-size tools work.
6. **Keep it working on a phone.** Check the planner at about 360px wide and about 1200px wide.
7. **Say what you changed.** At the end, list the files you changed and what changed, in plain words.

## Level 1: tokens

Tokens are CSS variables set on the planner's element (the id of the widget's element, often `#plan`, or `.st-root` for all planners):

```css
#plan {
    --st-primary: #6b4f2a;        /* links, rating stars, accents */
    --st-header-bg: #3d2b1f;      /* day and list title bars */
    --st-header-title: #f6e7c8;   /* text on those bars */
    --st-radius: 8px;             /* corner radius of cards and bars */
    --st-font-family: Lato, sans-serif;
}
```

| Token | What it changes |
|---|---|
| `--st-primary` | Links, rating stars, accents |
| `--st-text`, `--st-muted` | Body text; times, ratings and small print |
| `--st-bg`, `--st-border` | Background; borders of stop cards |
| `--st-header-bg`, `--st-header-title` | Day and list title bars. Always change these two together. |
| `--st-radius` | Corner radius |
| `--st-font-family`, `--st-line-height`, `--st-gap` | Font, line height, spacing unit |
| `--st-font-size` | Base size. Defaults to `inherit` (follows the page). |

Do not set any `--st-brand-*` variable. They come from the planner's profile on the platform. Your CSS always wins over them, and you never need `!important`. Use `px` and `em`, not `rem`.

## Level 2: CSS

Every part has a stable class. Scope your rules to the planner's element so they cannot leak: `#plan .st-activity { ... }`. The ones you will use most:

| Class | What it is |
|---|---|
| `.st-day`, `.st-day-title` | One day, and its title bar |
| `.st-activity`, `.st-activity-header`, `.st-activity-title`, `.st-activity-time`, `.st-activity-body`, `.st-activity-details` | One stop, its heading line, time, and description |
| `.st-activity-photo` | A stop's photo |
| `.st-link` | Links (map, website) |
| `.st-survey`, `.st-field`, `.st-input`, `.st-select`, `.st-chip` | The question form |
| `.st-button`, `.st-survey-submit` | Buttons |
| `.st-progress`, `.st-progress-bar`, `.st-progress-thoughts` | The "creating your plan" screen |
| `.st-regenerate`, `.st-regenerate-button` | "Replace this stop" form and its buttons |

Browser tools (inspect element) show the rest. Do not rely on a class that is not on this list unless you can see it in the page.

## Level 3: HTML templates

Only when the design needs different structure or order (for example a left panel and the plan on the right). The skin's `*-planner.js` calls `SimplifiedTravel.configure({ templates: { ... } })` before the widget starts. It may replace one template at a time; the rest keep the defaults. The templates are `survey`, `progress`, `plan`, `day`, `activity`, `list`, `actions`, `restart`.

Rules for templates:
- Build HTML only with the `SimplifiedTravel.html` tag. The plan's text is written by an AI and is untrusted, so never use `raw()` on it. Run links through `SimplifiedTravel.safeUrl()`.
- **Keep the `data-st-*` attributes.** The widget finds buttons and fields by them, not by class. If one goes missing the feature stops silently. The important ones: `data-st="survey"` on the form, `data-st-cancel` on Stop, `data-st="restart"` on Start again, `data-st-action="share"` and `"print"`, `data-st-regenerate="open"|"ask"|"close"` with `data-st-target-date` and `data-st-target-id`, `data-st-photo`, `data-st-key` on each day and stop, and `data-st="pending"` with `tabindex="-1"` where a stop is being replaced.
- Prefer the built-in parts over writing those buttons by hand: `ctx.part('regenerate', ...)`, `ctx.part('photo', stop)`.
- Cope with missing data: a stop may have no photo, time, rating or location.
- When a stop is being replaced, `ctx.regeneration.pending` holds its progress. Put it where the stop was (keeping the stop's label if the design has one) so the page doesn't jump.
- Different wording for built-in text (buttons, errors) goes in `SimplifiedTravel.configure({ messages: { ... } })`.

## What is not a design change

These are planner settings on the platform, not the skin. Tell the owner to contact Simplified Travel (or use the management panel for their planner):

- The destination, the questions asked, which questions are hidden or locked.
- The planner's own brand colours (they feed the `--st-brand-*` values).
- Turning features on or off (maps, share, print, photos).
- Plan quality or generation behaviour.

## Check your work

Before you say you are done, load the planner page on the local site and check:

1. **It still works.** Fill in the form and start a plan if the local site is connected to a planner. If it can't be, at least check the form and an example plan if one is available.
2. **Contrast.** Check these pairs: `--st-header-title` on `--st-header-bg`; `--st-text` on `--st-bg`; `--st-muted` on `--st-bg`; `--st-primary` on `--st-bg`. If the owner's brand colour fails, use a darker shade for text and keep the brand colour for decoration. Tell the owner about it.
3. **Narrow and wide.** About 360px and 1200px.
4. **Long and missing content.** A very long title; a stop with no photo.
5. **Keyboard.** Tab through the planner. Every button, link and field shows a focus ring.
6. **No errors** in the browser console.
7. **Hard reload.** Browsers cache scripts and styles. If a change doesn't show, hard-reload before assuming it's broken.

## If something breaks

Restore the files from the latest backup in `planner-backups/` (or `git checkout` them), reload, and tell the owner what happened. If the planner shows "This plan could not be loaded", the cause is usually the connection to the service, not the design. Check the plugin settings and the browser's network tab, and ask the owner to contact Simplified Travel if it persists.

## More detail

The full SDK documentation is `skinning.md` (every token, class, text key and event) and `build-a-theme.md` (a path from a mockup to a working page), in the `st-frontend-sdk` repo. Use them when this guide isn't enough.
