# Phase A plan — page-2 (approval package)

Read-only analysis for run `.figma-elementor/page-2/`. **Do not build until approved.**

**Inspection method:** Browser-rendered Figma (Dev Mode) as primary visual reference; Figma MCP **`get_metadata` verified earlier**; **`get_design_context` / `get_screenshot` blocked** by MCP Starter rate limit this session.

**User directive:** Fresh plan for **page-2** — do **not** copy the **page-1** Elementor tree or another run’s plan as the build blueprint. Use supplied local `page-1-*` theme files only where they match Figma nodes (`assets-manifest.md`).

## Figma URLs (must match `inputs.md`)

| Frame | URL |
|---|---|
| Desktop | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-102 |
| Tablet | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433 (same as mobile) |
| Mobile | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433 |

Overview PNG: `page-2-desktop-overview.png` (browser capture). Mobile overview: **NOT VERIFIED** (screenshot timeout).

## Tools and safety

| Check | Result |
|---|---|
| Figma MCP | **PARTIAL** — connected but rate-limited; metadata OK |
| Browser Figma | **CONNECTED** — Dev Mode desktop frame reviewed |
| Elementor MCP | **CONNECTED** |
| Page slug `page-2` / title **page-2** | **No match** (16 Dec 2026) — safe to create draft in Phase B |
| `page-2.css` | **Does not exist** |
| SVG uploads | Supported per `inputs.md` |
| Elementor Pro | **Not installed** |
| Max upload | **2 MB** |

## Frames

| Frame | Node | Size | Use |
|---|---|---|---|
| Desktop_New Patients | `1:102` | 1640 × 4722 | Desktop layout (**metadata + browser verified**) |
| Mobile_New Patients | `1:433` | 480 × 7603 | Mobile (**metadata verified**); tablet substitute |

**No tablet artboard.** At ≤1024px interpolate; at ≤767px follow mobile frame.

## Build order (sections)

1. Header (utility + nav + logo + appointment CTA)
2. Hero (full-bleed photo + overlay + title + scroll cue)
3. Breadcrumb
4. Intro (two columns → stack mobile)
5. Full-width patient photo
6. First-visit band (background + overlay + copy + checklist)
7. Three info cards (overlap upward into band) + “+” controls
8. New patient forms (copy + illustration + photo + download CTA)
9. Members logos row
10. Closing brown CTA band
11. Footer (**present on mobile frame only** — visibility breakpoint needs approval)

**Page settings (Phase B):** Elementor **Canvas**; wrapper class `page-page-2` on root column container.

**Skeleton:** New tree for page-2 only (skill 6e) — probe Elementor MCP keys on draft, then section outers/inners before widgets.

## Typography and fonts

| Source | Finding |
|---|---|
| Figma families | **NOT VERIFIED** (Inspect unavailable via MCP) — file likely **Avenir** weights in design |
| Build default | **Manrope** per `inputs.md` unless you approve another webfont |

Sizes from metadata geometry (approximate — confirm in Dev Mode):

| Role | Desktop hints |
|---|---|
| Utility | ~8–12px text layers |
| Nav | ~11px layer heights (may be transformed uppercase) |
| Eyebrows | 36px layer (`NEW PATIENTS`) |
| H1 hero | 102px layer height `1:271` |
| Section headings | 150px / 207px block heights |
| Body blocks | 210–270px multi-line areas → ~22px equivalent |

**Case:** Reproduce Figma `text-transform` per widget (many labels uppercase).

## Colors

| Token | Value | Verified |
|---|---|---|
| Brand brown (utility bar, buttons) | ~`#b06d3e` | Browser overview **partial** |
| Nav bar background | ~`#f5f5f5` | Partial |
| Body text | ~`#58585a` | NOT VERIFIED |
| White on brown | `#ffffff` | Partial |
| Hero / band overlays | Brown with opacity | Measure fills in Phase B |

## Component inventory → Elementor (skill 6f)

| Section / component | Widget approach | Pro / notes |
|---|---|---|
| Utility contact row | Container row + Heading/Text + Icon/SVG | Links: **ask** (tel/mailto/maps) |
| Social icons | Icon or SVG widgets | URLs **ask** |
| Logo | Image (SVG) | Reuse `page-1-logo.svg` after verify |
| Desktop nav | Text/Heading links in flex row | **No Nav Menu Pro** |
| Mobile menu | Hamburger toggles nested nav container | **Ask:** CSS/JS toggle vs accordion pattern (no Pro popup) |
| Header CTA | Button | Link **ask** |
| Hero BG | Container background image + overlay | `page-1-hero.jpg` |
| Hero title / scroll | Heading + Text + Icon | |
| Breadcrumb | Text or Icon List | |
| Intro columns | Container row 2-col | |
| Patient photo | Image | `page-1-intro-smile.png` |
| First-visit BG | Container BG + overlay color | `page-1-firstvisit-bg.jpg` |
| Checklist | Icon List or icon + text rows | Export check SVGs |
| Info cards | Container + Icon Box (icon + title) | 3 cards |
| Card “+” | Icon Button or Icon | |
| Forms illustration | Image SVG | Export `1:253` |
| Forms photo | Image | `page-1-forms-patient.png` |
| Forms download | Button | File URL **ask** |
| Members | Image (`page-1-members.png`) or logo row | |
| Closing CTA | Container + Heading + Button | |
| Footer columns | Nested containers + text widgets | **Mobile-only display** |
| Hours table | Label/value rows (text widgets) | Tuesday missing in Figma |
| Back to top | Link/Button | Anchor to top |

**Not in design:** Elementor Form widget, map, carousel, accordion content.

## Overlaps (skill 6)

| Location | Treatment |
|---|---|
| Cards on brown first-visit band | Negative margin on card row container |
| Forms illustration vs photo | Layer order per Figma; possible negative margin |
| Hero image bleed | Full-width outer; inner content on grid |

## CSS plan (`page-2.css`, load method **(a)** from `inputs.md`)

| Rule class | Purpose |
|---|---|
| Variables | Grid, spacing scale, colors, type tokens |
| Scoped reset | Margin/gap zero on typography and images |
| Section rules | Overlays, filters, overlap helpers, footer `display` breakpoint |
| `@media 1024` / `767` | Tablet/mobile adjustments |

**Deliver in Phase B:** filled `templates/enqueue-snippet.php` for user to add (unless you choose **(b)/(c)/(d)** before build).

**Elementor controls first** for layout/padding; CSS only when controls insufficient.

## Local assets strategy

1. Phase B visually compares each `page-1-*` candidate to Figma node.
2. Upload **copies** to Media Library for **page-2** (manual import); use in widgets.
3. New exports named `page-2-<section>-<element>.<ext>` when reuse fails.
4. **No placeholders** when a verified local file exists.

## Flags

| Topic | Detail |
|---|---|
| Figma MCP rate limit | May delay exports; retry in Phase B or user upgrade |
| Tuesday hours | Missing in Figma — reproduce as-is |
| Nav label at x≈1117 | Verify 44px-wide `CONTACT US` node |
| Active nav | **NOT VERIFIED** — confirm in Dev Mode |
| Duplicate tablet/mobile URL | Single mobile artboard drives ≤767 |
| Footer on desktop | Absent on `1:102` — default: show footer ≤767 only (**approval**) |
| Font | Manrope vs Avenir (**approval**) |
| Link targets | Not in Figma — **do not invent** |
| `functions.php` | CSS load **(a)** — user enqueues |

## Open questions (answer to approve)

1. **Typography:** Manrope only, or load Avenir / other face?
2. **Links:** Empty `#`, leave unset, or supply real URLs for nav/CTAs/social/forms?
3. **Mobile menu:** Preferred toggle pattern without Elementor Pro?
4. **Footer:** Confirm hidden above 767px and shown on mobile frame layout at ≤767?
5. **Active nav item:** Which label is styled active in Figma?
6. **Tablet assumptions:** Approve interpolation table in `spacing-map.md`?
7. **CSS loading:** Stay with **(a)** user enqueue, or switch to **(b)** theme `functions.php`?

---

After you approve this plan and answer the questions, run **`/phase-b`** to create the draft page and build.