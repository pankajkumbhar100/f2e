# Phase A plan — page-1 (approval package)

Read-only analysis. Detail: `spacing-map.md`, `content-map.md`, `assets-manifest.md`, `inputs.md`.

**Figma URLs (must match `/initial-requirement`):**

| Frame | URL |
|---|---|
| Desktop | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-102 |
| Tablet | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433 |
| Mobile | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433 |

## Tools and safety

| Check | Result |
|---|---|
| Figma MCP | **CONNECTED** (intermittent `get_design_context` failures; header `1:277`, intro `1:118`, first-visit `1:179` verified). Overview PNGs saved to RUN. |
| Elementor MCP | **CONNECTED** |
| Page slug `page-1` / title **page-1** | **No match** (re-checked 16 Dec 2026). **Safe to create draft in Phase B.** |
| `page-1.css` | **Does not exist** |
| SVG uploads | Supported per `inputs.md` |
| Elementor Pro | **Not installed** |
| Max upload | **2 MB** — large JPGs may need compression |

## Frames

| Frame | Node | Size | Use |
|---|---|---|---|
| Desktop_New Patients | `1:102` | 1640 × 4722 | Desktop layout (**verified** metadata + overview) |
| Mobile_New Patients | `1:433` | 480 × 7603 | Mobile **and** tablet substitute (**verified**) |

**No tablet artboard.** Tablet (≤1024px): interpolate layout from desktop + mobile; at ≤767px follow mobile frame.

## Build order (sections)

1. Header (utility + nav + logo + appointment CTA)
2. Hero (photo + overlay + title + scroll cue)
3. Breadcrumb
4. Intro (two columns)
5. Full-width patient photo
6. First-visit band (background image + overlay + copy + 2-col checklist)
7. Three info cards (overlap band) + “+” controls
8. New patient forms (copy + illustration + photo + download CTA)
9. Members logos row
10. Closing brown CTA band
11. Footer (**mobile frame only** — breakpoint behavior needs approval)

Page settings: **Elementor Canvas**, wrapper class `page-page-1`.

## Active nav (Figma)

**Home** is styled active (brown, Heavy), not “New patients” — see `content-map.md`. Reproduce Figma unless you override.

## Typography and fonts

| Figma families | Build default (`inputs.md`) |
|---|---|
| Avenir Roman / Book / Medium / Heavy | **Manrope** at matched sizes/weights |
| Sizes (verified subset) | Nav 16px lh 22; utility 12px; CTA 14px; eyebrows 26px; headings 55px lh 69; body 22px; breadcrumb ~11px |

**Approval needed:** Manrope-only vs loading Avenir/webfont.

## Colors (from Inspect on `1:277`, `1:118`, `1:179`)

| Token | Value |
|---|---|
| Brand brown | `#b06d3e` |
| Muted text | `#58585a` |
| Nav bar bg | `#f5f5f5` |
| Utility bar bg | `#b06d3e` |
| White on brown | `#ffffff` |

Overlays on hero / first-visit band: exact opacity **NOT fully verified** — measure in Phase B from Figma fills.

## Component inventory → Elementor

| Section / component | Widget approach | Pro / notes |
|---|---|---|
| Utility contact row | `e-div-block` row + `e-paragraph` + `e-svg` | tel/mailto/maps links **TBD** |
| Social icons | `e-svg` or `social-icons` | URLs **TBD** |
| Primary nav | Linked `e-button` / `e-paragraph` in flex row | **No Pro Nav Menu** |
| Logo | `e-image` / `e-svg` | Export `1:292` |
| Appointment CTAs | `e-button` + icon `e-svg` | URL **TBD** |
| Hero bg + overlay | Container bg image + overlay color | Full bleed |
| Hero title + scroll | `e-heading` + text + `e-svg` | |
| Breadcrumb | Flex + text + chevron `e-svg` | |
| Intro | `e-heading`, `e-paragraph` | 2 columns |
| Photo | `e-image` | cover, position per breakpoint |
| First visit | Headings + `e-paragraph` + checklist | `e-list` / rows + check `e-svg` |
| Info cards | 3× container (white card) + icon `e-svg` + title + round `e-button` | “+” may be static |
| Forms section | Text + `e-image` + `e-button` download | **Not** Elementor Form — link **TBD** |
| Members | `e-heading` + logo `e-image` row | Grayscale via page CSS |
| CTA band | `e-heading` + `e-button` | |
| Footer | Columns of text + `e-list` hours + logo | **Only on `1:433`** |
| Mobile menu | Hamburger `1:466` + toggle panel | **Approved:** JS/CSS toggle (no Pro popup); nav links empty URLs |

**Elementor Pro Form:** checked — `pro_license_required`. **Not used** on this page.

## Overlaps

| Overlap | Mechanism |
|---|---|
| Cards row into first-visit band | Negative margin on card section (~235px desktop per y positions) |
| Hero under header | Header fixed height 197; hero starts y=197 contiguous |

## CSS plan (`page-1.css`)

| Item | Value |
|---|---|
| File | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/page-1.css` (**new**) |
| Wrapper | `page-page-1` |
| Loading | **`ipsum/functions.php`** conditional enqueue (user approved 16 Dec 2026; same pattern as p3/p4/p5) |
| Rules (Elementor cannot) | CSS variables (grid, colors, type scale); scoped reset; hero/band **overlays**; photo **object-position**; members **grayscale**; card **overlap** helpers; optional `filter` on logos; back-to-top anchor styling |

## SVG status

`elementor_unfiltered_files_upload = 1` — unchanged. Manual SVG upload per user media workflow.

## Approvals (16 Dec 2026)

| # | Decision |
|---|---|
| CSS | Enqueue in **`functions.php`** (parent Ipsum theme) |
| Fonts | **Manrope only** |
| URLs | **Empty** — do not invent hrefs |
| Mobile menu | **Toggle** (hamburger show/hide nav) |
| Footer | **Per Figma** — build mobile footer `1:659`; desktop frame has no footer → display footer **≤767px** only |
| Active nav | **Home** |
| Tablet | Interpolate desktop ↔ mobile (approved) |

**Still as planned:** card “+” static; hours copy without Tuesday; empty card expand URLs.

---

## Phase B entry criteria

- [x] Plan and spacing/grid approved  
- [x] Open questions answered  
- [x] CSS load method resolved  

**Ready:** run **`/phase-b`**.