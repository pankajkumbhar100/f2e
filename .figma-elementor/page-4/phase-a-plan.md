# Phase A plan — page-4

**Date:** 16 Dec 2026  
**Run:** `.figma-elementor/page-4/`  
**Status:** **Approved** — see `approvals.md`. Ready for `/phase-b`.

---

## Tools re-check

| Tool | Status |
|---|---|
| Figma MCP | CONNECTED — `get_metadata`, `get_design_context`, `get_screenshot`, `download_assets` |
| Elementor MCP | CONNECTED — Pro active |
| Browser | Available (`cursor-ide-browser`) — screenshots saved to RUN |
| WordPress | Read-only; **no page** titled/slug `page-4` |

**Figma URLs used** (match `inputs.md`):

- Desktop: `node-id=1-102`
- Tablet/Mobile: `node-id=1-433` → **`Mobile_New Patients` only** (no `Tablet_*` frame in file)

---

## Page safety

| Check | Result |
|---|---|
| Slug `page-4` | **Clear** |
| Title `page-4` | **Clear** |

Phase B may create a new **draft** with slug `page-4`.

---

## Frame summary

| Frame | Node | Size | Role |
|---|---|---|---|
| Desktop_New Patients | `1:102` | 1640 × 4722 | Desktop layout |
| Mobile_New Patients | `1:433` | 480 × 7654 | Mobile layout |
| Tablet | — | **Missing** | Use assumptions below |

**Screenshots:** `page-4-desktop-overview.png`, `page-4-mobile-overview.png`

---

## Section order (build order)

1. **Header** (top bar + nav + CTA) — on-page per `inputs.md`
2. **Hero**
3. **Breadcrumbs**
4. **Intro** (NEW PATIENTS + headline + body)
5. **Portrait image**
6. **First visit** (brown band + copy + checklist)
7. **Three resource cards** (overlap band)
8. **New patient forms** (gray section)
9. **Members / logos**
10. **CTA bar** (“ready to transform…”)
11. **Site footer** — **tablet + mobile only** (`1:659`); **desktop: omit** (verified: desktop `1:102` ends at CTA `1:106`, no footer nodes)

**Page settings (Phase B):** Elementor **Canvas** (or hide theme header/footer) so on-page header/footer do not duplicate Twenty Twenty-Five.

---

## Component inventory → Elementor widgets

| # | Section / component | Elementor mapping | Pro? |
|---|---|---|---|
| 1 | Top bar text + icons | Container + Icon List / Image icons + Text | Core |
| 2 | Primary nav + dropdown chevrons | **Nav Menu** (Pro) or Text links + Icon in containers | Pro preferred |
| 3 | Book CTA | Button | Core |
| 4 | Hero bg + title + scroll | Container bg + Heading + Text + Icon/Button | Core |
| 5 | Breadcrumbs | Text Editor or inline Heading links | Core |
| 6 | Headings / body | Heading + Text Editor | Core |
| 7 | Photos | Image or container background | Core |
| 8 | Checklist | Icon List (custom SVG icons) | Core |
| 9 | Resource cards | Container + Image/SVG icon + Heading + Button (circle +) | Core |
|10 | Forms CTA | Button (link to PDF — URL from user) | Core |
|11 | Logo row | Image widgets | Core |
|12 | CTA band | Container + Heading + Button | Core |
|13 | Footer columns | Containers + Text + Icon List + Social Icons | Core / Pro for social |
|14 | Hours table | Rows: Text label + Text value | Core |
|15 | Back to top | Button (anchor `#` top) | Core |

**Not in design:** forms widget, map, carousel, accordion, posts feed.

---

## Responsive strategy (requires approval)

| Breakpoint | Source | Plan |
|---|---|---|
| >1024px | `1:102` | Desktop layout |
| ≤1024px (tablet) | **No frame** | **Option A (recommended):** same as mobile `1:433` for both tablet and mobile (matches duplicate URL in inputs). **Option B:** interpolate spacing/columns between desktop and mobile — many values **ASSUMED**. |
| ≤767px | `1:433` | Mobile layout |

---

## Tablet / mobile note

Inputs list tablet URL = mobile node `1:433`. File contains **only** `Desktop_New Patients` and `Mobile_New Patients`. Treat **`1:433` as mobile**; tablet = **assumption** unless you supply a tablet frame URL.

---

## Flags (explicit)

| ID | Item |
|---|---|
| F1 | **No tablet artboard** |
| F2 | **Desktop has no site footer**; full footer only on mobile |
| F3 | **Nav active state** styles **Home**, not **New patients** |
| F4 | **Tuesday** missing from hours |
| F5 | Font **Avenir** — confirm hosting/license or substitute **Manrope** from inputs |
| F6 | **CSS load (b)** blocked — no child theme; need **a / c / d** before enqueue |
| F7 | **Manual media import** — you upload Phase B exports |
| F8 | **Link hrefs** and **forms PDF URL** missing |
| F9 | Hero / stock images — export from Figma only |
| F10 | SVG uploads supported (`elementor_unfiltered_files_upload` = 1) |

---

## CSS plan (`page-page-4`)

**Path:** `wp-content/themes/twentytwentyfive/assets/css/page-4.css` — **does not exist yet** (confirmed).

**Load method:** per `inputs.md` **(b)** — **blocked**; Phase B needs chosen method.

**Rules likely outside Elementor controls** (stylesheet only):

- Scoped reset (`p`, headings, `img display:block`).
- CSS variables: grid, spacing scale, colors, typography from Figma.
- Hero / band **image filters** or overlays if controls insufficient.
- Members logo **opacity** (0.5–0.8 per asset).
- Card **box-shadow** `0 4px 22.6px #0000001a`.
- Logo row **gradient fades** (`1:136`, `1:137`).
- Overlap helper classes for card row negative margin.
- Brown overlay `#b06d3ee6` on group photo.

**Wrapper class:** `page-page-4` on root container.

---

## Global changes

| Change | Needed? |
|---|---|
| Elementor extra breakpoints | **No** |
| Theme Builder header/footer | **No** — built on page; use Canvas |
| Elementor Site Settings layout width | **No** |
| Parent theme `functions.php` | **Only if user confirms (b) or picks (c)** |

---

## Open questions (answer before `/phase-b`)

1. **Tablet:** Approve **Option A** (mobile layout at ≤1024) or supply tablet Figma URL?
2. **Desktop footer:** Show **mobile footer on desktop**, **no footer on desktop**, or add desktop footer frame?
3. **CSS loading:** Choose **(a)** self-enqueue, **(c)** mu-plugin, or **(d)** Elementor page CSS?
4. **Font:** Use **Avenir** (how?) or **Manrope** fallback?
5. **Links:** URLs for nav, CTAs, `Privacy Policy`, card `+` buttons, **new patient forms** PDF?
6. **Nav active item:** Match Figma (**Home** styled) or correct to **New patients**?

---

## References

- `content-map.md` — all copy
- `assets-manifest.md` — images
- `spacing-map.md` — grid, spacing, layouts, edge table
- `inputs.md` — project settings

---

## Approval

Reply **“approved”** with answers to open questions (or accept defaults: **Option A tablet**, **mobile footer on all breakpoints**, **(c) mu-plugin**, **Manrope fallback**, **reproduce Figma nav active as-is**, links TBD as `#`).

Then run **`/phase-b`**.