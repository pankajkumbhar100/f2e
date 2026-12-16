# Spacing map — page-2

Sources: Figma metadata positions on `Desktop_New Patients` (`1:102`, frame **1640×4722**) and `Mobile_New Patients` (`1:433`, **480×7603**); desktop overview **verified** in browser Dev Mode (16 Dec 2026). Per-section padding in px is **measured from node y/x** unless marked NOT VERIFIED — confirm in Dev Mode during Phase B (±2px tolerance).

## Global grid (skill 6c)

| Token | Desktop (1640) | Tablet (assumed ≤1024) | Mobile (480) |
|---|---|---|---|
| `--container-max` | **1318px** (group `1:109` width) | Scale proportionally; max-width 1318 until viewport &lt; 1318+2×gutter | **~406px** content (cards `1:627` width 350–416, x≈37) |
| `--gutter-d` | **161px** `(1640−1318)/2` | **~48px** at 1024 (assumption: linear blend D→M) | **~37px** (36–65px from metadata) |
| Frame width | 1640 | 1024 (Elementor tablet) | 480 |

### Edge alignment table

| Section | Figma outer left→right (content) | Matches shared grid? | Notes |
|---|---|---|---|
| Header inner | Logo x≈124; nav ~431–1171; CTA to ≈1517 | Partial | Full-bleed bars `1:291`,`1:278` edge-to-edge |
| Hero | Full bleed background `1:262` | **Exception** | Inner title centered ~554–1085 |
| Breadcrumb | x≈124 | Yes (~161 gutter) | |
| Intro | x 120–1442 columns | Yes | Two-column |
| Intro photo | x 128, w 1389 | **Exception** | Nearly full bleed inside gutters |
| First visit band | BG bleeds; text x 141 / 828 | Mixed | Background `1:103` negative x |
| Three cards | x 128–1517 row | Yes | Cards overlap upward — negative margin Phase B |
| Forms | x 152 / image 841 | Yes | |
| Members | x 127–1503 | Yes | |
| CTA band | Full width bar; inner 161–1479 | Yes | |
| Footer | Mobile only, x 0–480 | Full width | Hidden on desktop per frame absence |

### Intentional off-grid / full-bleed

| Element | Evidence |
|---|---|
| Hero background image & overlays | `1:262` `1 Section`, image extends past frame (`1:264` x=−4, w=1660) |
| First-visit photographic BG | `1:103` x=−87 |
| Intro wide photo | width 1389 at x=128 on 1640 frame |
| Brown CTA + footer brown blocks | Background rectangles full width |

## Spacing scale (distinct values observed)

`8, 11, 13, 16, 22, 26, 27, 36, 43, 60, 69, 72, 102, 110, 124, 150, 161, 197, 207, 210, 224, 247, 270, 300, 316, 355, 411, 447, 559, 596`

Define subset as CSS variables on `.page-page-2` in Phase B from finalized Dev Mode reads.

## Section spacing — desktop

| Section | Top → next section (Y) | Section padding / gaps (from nodes) | Notes |
|---|---|---|---|
| Header | 0 → 197 | Utility 67px + nav 130px | Total height 197 |
| Hero | ~197 → 654 (breadcrumb) | Title `1:271` y=302; scroll `1:268` y=440 | Hero visual height NOT VERIFIED as single number |
| Breadcrumb → intro | 654 → 785 | ~131px | Crumb lh ~11px |
| Intro | 785 → 1152 (photo) | Eyebrow→heading gap ~43px (`785→828`); heading→body ~257px between columns starts | Column gap ~199px (562+99 to 861) |
| Photo band | 1152 → 1796 | Photo h=559; gap ~85px | |
| First visit | 1796 → 2307 | Heading block h=411; to cards ~100px | Includes checklist block `1:184` |
| Cards row | 2307 → 2898 | Card h=447; to forms eyebrow ~144px | **Overlap** with band above — negative margin |
| Forms | 2898 → 3808 | Eyebrow→H ~37px; H→body ~72px; body→btn ~236px | Illustration `1:253` y=2940 |
| Members | 3808 → 4051 | Row h≈95 | |
| CTA | 4051 → 4275 | Bar h=224 | Desktop frame ends 4722 with margin below |

## Section spacing — mobile (`1:433`)

| Section | Key Y positions | Notes |
|---|---|---|
| Header | 0–233 | Hamburger `1:466`; utility collapse |
| Hero | 228–681 | Title `1:457` y=358 |
| Breadcrumb | 681 | |
| Intro | 757–1315 | Stacked copy |
| Photo | 1315 | Full width 481 |
| First visit + cards | 1973–4320 | Cards stacked `1:617`,`1:582`,`1:627` |
| Forms | 5094–5918 | |
| Members | 5918 | Horizontal logo strip in frame `1:816` |
| CTA | 6188 | h=265 |
| Footer | 6453 | h=1201 |

## Layout outlines (Phase B must reproduce)

### Header (desktop)
- Row 1: utility — phone | address | email | social (dividers `Vector 44/45`).
- Row 2: logo left; horizontal nav center-right; bordered CTA far right.

### Header (mobile)
- Utility collapsed (chevron); logo + hamburger; appointment CTA below nav area per frame.

### Hero
- Full-width background + overlay; centered column: H1 + scroll row (text + circular arrow).

### Intro
- **D:** 2 columns ~43% / 54% (`562px` + `581px` within grid).
- **M:** single column eyebrow → heading → body.

### First visit
- **D:** 2-col: copy left; checklist right two-column sub-grid (label rows with check icons).
- **M:** stacked copy then checklist single column.

### Cards
- **D:** 3 equal cards in one row (`424px` each, gap from x positions ~56px).
- **M:** 3 stacked cards full content width ~351px.
- **T (assumption):** 3 columns if ≥900px else stack at ≤767.

### Forms
- **D:** Copy left; illustration + photo right (overlapping composition).
- **M:** Stacked text → button → images.

### Footer (mobile only)
- Logo → contact → hours | pages columns → quick links → divider → copyright; `back to top` + social.

## Defaults to zero (skill 6b)

- Page root + every section container: padding `0`, gap `0` until Figma values applied.
- Theme margins on `p`, headings, lists inside `.page-page-2`.
- Elementor widgets spacing between siblings.
- `img { display: block }` scoped to wrapper.

## Tablet assumptions (no artboard)

| Topic | Assumption | Needs approval |
|---|---|---|
| Gutters | Interpolate 161px → 37px between 1640 and 480 | Yes |
| Intro columns | 2-col until ≤767 then stack | Yes |
| Cards | 3-col until ≤767 (mobile frame stacks) | Yes |
| Footer | Show at ≤767 only (same as mobile frame); hidden above | Yes |
| Header nav | Collapse to mobile pattern ≤767; partial nav wrap 768–1024 **NOT VERIFIED** | Yes |