# Phase A plan — Contact Us (approval package)

Read-only analysis for slug **`contact-us`**, title **Contact Us**. Detail: `spacing-map.md`, `content-map.md`, `assets-manifest.md`, `inputs.md`.

## Tools and safety

| Check | Result |
|---|---|
| Figma MCP | **NOT CONNECTED** (file) — `create_session`, `get_metadata`, `get_screenshot` return **“could not access the requested file”** for `fbUQqiTccympP3F2njakpr`. `whoami` succeeds (`pankajkumbhar920`). |
| Browser fallback | **Used** — Figma file opens in Cursor browser; frame sizes read from Design panel; overviews `.figma-elementor/contact-us-*-overview.png`. |
| Elementor MCP | **CONNECTED** (`user-f2e-elementor`). |
| Page slug `contact-us` / title **Contact Us** | **No match** (draft/publish/trash search 16 Dec 2026). Trashed draft **p5** (ID 119) is unrelated. **Safe to create draft in Phase B.** |
| `contact-us.css` | **Does not exist** (verified). |
| `p5.css` | Exists from prior experiment — **not** used for this page per `inputs.md`. |
| SVG uploads | Supported per `inputs.md` — unchanged in Phase A. |
| Elementor license | **Free** (`pro_not_installed`). |
| Max upload | **2 MB** (system info). |

## Frames

| Frame | Node | Size | Use |
|---|---|---|---|
| Desktop_Contact | `1:8` | **1640 × 3631** | Desktop (**verified** browser) |
| Mobile_Contact | `1:499` | **480 × 4659** | Tablet **and** mobile (**verified** browser; user confirmed same URL) |

## Build order (sections)

1. Header (utility + nav + logo + appointment CTA)
2. Hero (“Contact Us” + scroll cue)
3. Breadcrumb
4. Get in touch + **contact form** (form card overlaps hero)
5. Map
6. Opening hours + communities served
7. Members row
8. Closing brown CTA band
9. Footer (full stack on `1:499`; confirm desktop extent)

## Active nav

**`CONTACT US`** — brown/active on this page (overview visual; **NOT layer-verified**).

## Typography and fonts

| Item | Figma (this run) | Build (`inputs.md`) |
|---|---|---|
| Body / UI | Appears **Avenir**-like on Encore; **missing fonts** warning on `1:499` in browser | **Manrope** fallback unless user approves webfont |
| Display headings | Serif-style (“Get In Touch”) | Manrope at matched metrics **or** approved serif webfont |

## Global grid (desktop) — **review (provisional)**

| Token | Value |
|---|---|
| `--container-max` | **1393px** (**assumed** — Encore 1640 / 124–1517 pattern) |
| `--gutter-d` | left **124**, right **123** (**assumed**) |

480px frame: gutters and inner widths **TBD** per section on `1:499`.

## Colors (overview only — NOT VERIFIED in Inspect)

| Use | ~Value |
|---|---|
| Brand brown | ~`#A67049` / `#B06D3E` |
| Body text | Dark grey |
| Nav bar | Light grey |
| Form card | White + shadow |

Hero: photo + brown overlay (opacity **TBD**).

## Forms

Figma shows Name, Email, Phone, Subject, Message, **SEND MESSAGE**. **Elementor Pro Form not available.** Site has **Contact Form 7** (used on experimental **p5** build with form ID **118**). Phase B should create or reuse a CF7 form matching Figma labels — **user approval required** (new “Contact Us” form vs reuse 118).

## Map

Figma shows embedded map aesthetic. Options: **static export** from Figma vs **live Google Maps** widget — **user decision** (address must match Figma text layers once extracted).

## CSS plan (Phase B)

| Item | Value |
|---|---|
| File | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/contact-us.css` (**new file**) |
| Wrapper | `page-contact-us` on top container |
| Load | **(b)** enqueue in `wp-content/themes/ipsum/functions.php` (per `inputs.md`; log edit in build log) |
| Likely rules | Scoped reset; `--container-max` / gutters / spacing scale; hero & map overlays; form card shadow/overlap helpers; member logo grayscale filters; `object-position` on hero/map; CF7 submit styling if needed |

## Image export (Phase B)

All assets **`planned`** in `assets-manifest.md`. Prefix **`contact-us-`**.

**Blocker:** grant Figma MCP access to file `fbUQqiTccympP3F2njakpr` (share with `pankajkumbhar920@gmail.com`) or exports may become **placeholders**.

## Flags

1. **Figma MCP file access denied** — no `download_assets` / `get_design_context` this run.
2. **Tablet = mobile frame `1:499`** — approved in inputs; 768–1024 spacing may be assumed.
3. **Manrope vs Avenir / serif headings** — open.
4. **Contact phone/address conflict** between desktop vs mobile overview reads — must resolve from Figma layers (see `content-map.md`).
5. **Opening hours rows** and **community city list** — **not extracted**; do not copy from Patients.
6. **Communities eyebrow wording** ambiguous (`ATTEND` vs `SERVE`) — verify in Figma.
7. **Elementor Free** — CF7 (or approved alternative) for functional form.
8. **Nav label ambiguities** on shared Encore header.
9. **Grid 124 / 1393** — assumption until measured on `1:8`.
10. **No global** Elementor/site changes except per-page **Canvas** + approved `functions.php` CSS enqueue.
11. Unrelated drafts (**p3**, **p4**, trashed **p5**) on site — this build is **Contact Us** only.

## Open questions — **answered (16 Dec 2026)**

| # | Answer |
|---|---|
| 1 | Grid/spacing **from Figma** (measure on frames in Phase B). |
| 2 | **Manrope** only. |
| 3 | **Simple Elementor form** (not CF7). |
| 4–5 | Map section: **Google Maps iframe embed** (user-supplied URL); not static Figma map export. See `inputs.md` for full embed URL. |
| 5 (MCP) | Figma file share still open — exports may be placeholders until access works. |
| 6 | **Same layout** for tablet and mobile from `1:499`. |

## Approval

**Approved** with answers above. Run **`/phase-b`** to build.

**Do not publish** the page.