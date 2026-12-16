# Phase A plan — c1 (approval package)

Read-only analysis for slug **`c1`**, title **c1**. Detail: `spacing-map.md`, `content-map.md`, `assets-manifest.md`, `inputs.md`.

**Figma URLs in use** (from `inputs.md` — must match `/initial-requirement`):

| Frame | URL |
|---|---|
| Desktop | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-8 |
| Tablet | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-499 |
| Mobile | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-499 |

## Tools and safety

| Check | Result |
|---|---|
| Figma MCP | **NOT CONNECTED (file)** — `create_session`, `get_metadata` return **“could not access the requested file”** for `fbUQqiTccympP3F2njakpr`. `whoami` succeeds (`pankajkumbhar920`). |
| Browser fallback | **PARTIAL** — `cursor-ide-browser` navigation to Figma stayed `about:blank` this session. Used overview PNGs in `.figma-elementor/c1/` (copied from prior workspace captures of the same frames). |
| Elementor MCP | **CONNECTED** (`user-f2e-elementor`). |
| Page slug `c1` / title **c1** | **No match** among site pages (16 Dec 2026). Unrelated draft **Contact Us** (ID 134) exists — **not** this slug. **Safe to create draft in Phase B.** |
| `c1.css` | **Does not exist** (verified). |
| SVG uploads | Supported per `inputs.md` — unchanged in Phase A. |
| Elementor license | **Free** (`pro_not_installed`). |
| Max upload | **2 MB** (system info). |

## Frames

| Frame | Node | Size | Use |
|---|---|---|---|
| Desktop_Contact | `1:8` | **1640 × 3631** | Desktop (**verified** overview) |
| Mobile_Contact | `1:499` | **480 × 4659** | Tablet **and** mobile (**verified** overview; same URL in inputs) |

## Build order (sections)

1. Header (utility + nav + logo + appointment CTA; mobile hamburger)
2. Hero (“Contact Us” + scroll cue)
3. Breadcrumb
4. Get in touch + **contact form** (form card overlaps hero on desktop)
5. Map
6. Opening hours + communities served
7. Members row
8. Closing brown CTA band
9. Footer (full stack on `1:499`; confirm desktop extent on `1:8`)

## Active nav

**`CONTACT US`** — brown/active on this page (overview visual; **NOT layer-verified**).

## Typography and fonts

| Item | Figma (this run) | Build (`inputs.md`) |
|---|---|---|
| Body / UI | Appears **Avenir**-like + missing-font warnings possible on Encore files | **Manrope only** unless user approves webfonts |
| Display headings | Serif-style (“Get In Touch”) | Manrope at matched metrics **or** user-approved serif — **needs approval** |

## Global grid (desktop) — review (provisional)

| Token | Value |
|---|---|
| `--container-max` | **1393px** (**assumed** — 1640 / 124–1517 Encore pattern) |
| `--gutter-d` | left **124**, right **123** (**assumed**) |

480px frame: gutters and inner widths **TBD** per section on `1:499`.

## Colors (overview only — NOT VERIFIED in Inspect)

| Use | ~Value |
|---|---|
| Brand brown | ~`#A6704D` / `#A66F46` (Figma UI swatch on overview) |
| Body text | ~`#5D5D5D` |
| Nav bar | Light grey |
| Form card | White + shadow |

Hero: photo + brown overlay (opacity **TBD**).

## Component inventory → Elementor mapping

| Section / component | Elementor approach | Pro / data / notes |
|---|---|---|
| Utility bar text + icons | `e-flexbox` + `e-paragraph` / `e-heading` + `e-svg` or `e-list` | Link targets **TBD** (tel:, mailto:, maps) |
| Primary nav | `e-flexbox` + `e-button` or linked text widgets | **No Nav Menu** in promoted V4 list; not Pro menu widget |
| Logo | `e-image` | Media export **planned** |
| Appointment CTAs | `e-button` | URL **TBD** |
| Hero title + scroll | `e-heading` + `e-button` / `e-svg` | |
| Breadcrumb | `e-flexbox` + text widgets + chevron `e-svg` | |
| Get in touch copy | `e-heading`, `e-paragraph` | |
| Contact rows | `e-list` or row flex + icon + text | |
| Social row | `social-icons` or custom `e-svg` tiles | Match Figma brown squares |
| **Contact form** | **Elementor Form** | **`pro_license_required`** on `form` widget — **not available** |
| Form fallback options | (1) **Contact Form 7** (active plugin) via composition if V3 shortcode supported in Phase B probe; (2) MCP **Free path** mailto + copy; (3) User upgrades Pro | **User must choose** |
| Map | `e-google-maps` (`location`, `zoom`) | Address must match resolved Figma copy; **Google Maps API** may be required (`_google_api_key_notice`) |
| Map alternative | Static `e-image` from Figma export | If API/embed not approved |
| Hours table | `e-flexbox` rows + text widgets (no table widget) | All day/time strings from Figma |
| Communities checklist | Two column `e-flexbox` + bullets | List items from Figma only |
| Members logos | `e-image` row or single sprite | Grayscale via page CSS |
| Footer columns | Nested `e-flexbox` | Mobile-dense on `1:499` |
| Mobile menu | **No native popup/menu** in widget list | Accordion/toggle pattern or visible links per Figma — **confirm behavior** (hamburger may be non-functional in static design) |

## Forms (detail)

Figma desktop shows: **Name, Email, Phone, Subject, Message**, **SEND MESSAGE**. Mobile overview may show fewer fields — confirm layers.

**Elementor Pro Form:** NOT available. Phase B must not silently fake a form with a screenshot.

## Map (detail)

Figma shows embedded Google Maps aesthetic. **`e-google-maps`** is available on free Elementor (V4).

Need from user or Figma layers:

- **Location string** for pin (after resolving GA vs NC conflict in `content-map.md`)
- Whether **live map** is required vs **static map image** from export
- If using iframe embed: no `html` widget in promoted V4 list — Phase B **probe** may find V3 HTML or use maps widget only

## CSS plan (Phase B)

| Item | Value |
|---|---|
| File | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/c1.css` (**new file**) |
| Wrapper | `page-c1` on top container |
| Load | **(a)** user enqueue snippet per `inputs.md` |
| Likely rules | Scoped reset; `--container-max` / gutters / spacing scale; hero & map overlays; form card shadow/overlap helpers; member logo grayscale; `object-position` on hero/map; CF7 submit styling only if CF7 chosen |

## Image export (Phase B)

All assets **`planned`** in `assets-manifest.md`. Prefix **`c1-`**.

**Blocker:** Grant Figma MCP access to file `fbUQqiTccympP3F2njakpr` (share with `pankajkumbhar920@gmail.com`) or many assets may become **placeholders**.

## Flags

1. **Figma MCP file access denied** — no `download_assets` / `get_design_context` this run.
2. **Figma browser did not load** — overviews may be stale vs live file.
3. **Tablet = mobile frame `1:499`** — per inputs; 768–1024 spacing may be assumed.
4. **Manrope vs Avenir / serif headings** — open.
5. **Contact phone/address conflict** desktop vs mobile overviews — must resolve from Figma layers.
6. **Opening hours rows** and **community city list** — **not extracted**; do not copy from other pages.
7. **Elementor Free** — form requires Pro or approved fallback (CF7 / mailto).
8. **Nav** built from links, not Nav Menu widget.
9. **Grid 124 / 1393** — assumption until measured on `1:8`.
10. **Elementor Canvas** for on-page header/footer (`inputs.md`).
11. No global Elementor/site changes except per-page Canvas + user-chosen CSS load method.
12. Unrelated drafts on site — this build is **c1** only.

## Open questions — **need your answers before `/phase-b`**

| # | Question |
|---|---|
| 1 | **Grid:** Lock provisional `--container-max` **1393px** / gutters **124** after Phase B measure from Figma, or keep measuring-only with no override? |
| 2 | **Typography:** **Manrope only** for everything (including “Get In Touch”), or approve a serif webfont for display headings? |
| 3 | **Contact form:** Elementor Pro (upgrade), **Contact Form 7** matching Figma fields, or **mailto / static** free path? |
| 4 | **Map:** **`e-google-maps`** with address from Figma, **static exported map image**, or **custom iframe URL** (if you supply embed URL)? |
| 5 | **Map location:** Which address wins after you verify Figma — **Roswell GA** (desktop utility read) vs **Archdale NC** (mobile read)? |
| 6 | **Figma MCP:** Can you share file `fbUQqiTccympP3F2njakpr` with the MCP account to enable exports? |
| 7 | **Mobile hamburger:** Build interactive toggle (needs pattern/approval) or visual-only per static frame? |
| 8 | **Form fields on mobile:** Hide Phone/Subject at ≤767 if Figma `1:499` omits them? |

## Approval

**Approved** 16 Dec 2026:

- Manrope only
- Elementor form (Pro not on site → visual form on layout until Pro)
- Google Maps **iframe** embed (URL in `inputs.md`)
- Figma via browser when MCP denied

Phase B in progress — see `build-log.md`.

**Do not publish** the page.