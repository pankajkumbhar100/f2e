# Spacing map — page-4

Figma frames: **Desktop** `1:102` — **1640 × 4722**; **Mobile** `1:433` — **480 × 7654**.  
**Tablet:** no dedicated artboard; URL points to mobile node — use **mobile rules at ≤767px**; **768–1024px ASSUMED** (blend desktop container width with mobile stacking) — **NOT VERIFIED** until approved.

---

## Global grid (skill 6c)

| Token | Desktop `1:102` | Mobile `1:433` |
|---|---|---|
| Frame width | 1640 | 480 |
| `--container-max` | **1318** | **406** (logo row ~406w; cards ~351w; use **max 406** inner or full bleed sections) |
| `--gutter-d` | **161** | — |
| `--gutter-m` | — | **37** (common left inset: 34–65px; standardize **37** from logo/forms blocks) |
| Dominant content width | CTA inner `1:108`: x=161, w=1318 | Cards w≈351 at x=65 |
| Wide image | `1:138` w=1389, x=128 (edges **not** equal to 1318 grid — **exception**) |

### Gutters / alignment notes

- Most text blocks: left **120–152px** (≈7.3–9.3% of 1640).
- Hero title centered in group `1:266` (531px wide at x=554).
- Full-bleed: hero bg, brown overlay `1:104`, gray band `1:105`, top bars, CTA backgrounds.

---

## Spacing scale (reused values)

`6, 8, 10, 11, 12, 13, 14, 16, 18, 20, 22, 26, 27, 36, 40, 50, 55, 60, 67, 81, 97, 124, 128, 152, 161, 197, 224, 379, 447, 559`

CSS variables (Phase B): map from this set only; do not invent.

---

## Section spacing — Desktop (`1:102`)

| Section | Node | Top (y) | Height | Padding/gap (from Figma) | Notes |
|---|---|---|---|---|---|
| Site header | `1:277` | 0 | 197 | Top bar 67 + nav ~130 | Full width |
| Hero | `1:262` | 197 | 379 | Title y=302, scroll y=422 | Image bleed inside |
| Breadcrumb | `1:272` | 654 | ~11 | Below hero | gap hero→crumb **~78px** (654−576) |
| Intro | `1:118` | 785 | ~210 | Eyebrow→H2 **43px** (828−785); cols gap **~199px** (861−(120+562)) | Two columns |
| Photo | `1:138` | 1152 | 559 | Gap intro→photo **~157px** | 128×1389 |
| First visit band | `1:179` | 1796 | 411 | Eyebrow→H2 **43px**; H2→body **41px** | On brown overlay |
| Checklist grid | `1:184` | 1815 | 316 | Row gaps **~74px / 70px / 70px** between items | 2-col |
| Cards | `1:146` etc. | 2307 | 447 | Cards gap **60px** (1093−(609+424)) | **Overlap** upward into brown band |
| Forms | `1:115` | 2898+ | ~515 | Eyebrow→H2 **37px**; H2→body **22px** | Gray `1:105` bg |
| Members | `1:123` | 3808 | 95 | Below forms | Logo row |
| CTA bar | `1:106` | 4051 | 224 | Inner padding top **77px** (4128−4051) | |
| Below CTA | — | 4275 | **447** empty | **No footer** in frame | White space |

---

## Section spacing — Mobile (`1:433`)

| Section | Top (y) | Notes |
|---|---|---|
| Header | 0 | 228px total |
| Hero | 228 | Title y=358 |
| Breadcrumb | 685 | |
| Intro | 757 | |
| Photo | 1315 | |
| First visit block | 1973 | On brown overlay |
| Checklist | 2394 | Stacked |
| Cards | 3089, 3499, 3909 | **gap ~40px** between cards (3499−(3089+370)) |
| Forms image | 4400 | Before forms copy block |
| Forms copy | 5094 | |
| Members | 5918 | |
| CTA | 6188 | h=265 |
| Footer | 6453 | h=1201 |

---

## Layout outlines (Phase B must match)

### Header (desktop)
- Row 1: full-width brown top bar — address | email | phone | social.
- Row 2: logo left (~124) | horizontal nav center band | brown CTA right (278×51).
- Nav order: **Home · about▼ · services▼ · New patients · pay your bill · contact us · blog**.

### Header (mobile)
- Top bar 47px + main row: logo | hamburger; **book appointment** button in design but positioned off-artboard in metadata — verify placement.

### Hero
- Full-bleed background image + warm overlay; centered **New patients** + scroll control.

### Intro
- **Desktop:** 2 cols ~43% / 50% — left headline stack, right body. **Mobile:** single column.

### First visit + checklist
- **Desktop:** left copy block + right 2×3 checklist with icons. **Mobile:** stacked.

### Cards
- **Desktop:** 3 equal cards 424px in a row, white, shadow `0 4px 22.6px #0000001a`, radius 10px (outer card) / 6px (insurance vector card).
- **Mobile:** 3 stacked cards ~351×370.

### Forms
- **Desktop:** 2 col — copy left, illustration + photo right. **Mobile:** image then copy.

### Footer (mobile only in Figma)
- Logo, contact, social, back to top, hours, pages, quick links, copyright.

---

## Edge alignment table

| Section | Figma outer L/R (desktop) | Applied container edges | Notes |
|---|---|---|---|
| Header top bar | 0 / 1640 | Full bleed | |
| Header content | 124 / 1517 | Gutter 124 | CTA to ~1517 |
| Hero | 0 / 1640 | Full bleed | |
| Breadcrumb | 124 | 124 | |
| Intro text | 120–861 | Shared **161** gutter + **1318** max | Right col to 1442 |
| Photo | 128 / 1517 | **Exception** — wider than 1318 inner | Spanning row |
| First visit | 141 / 1505 | Mostly within grid | |
| Cards row | 128 / 1517 | Exception width | |
| Forms | 152 / 1500 | Left align 152 | |
| Members | 127 / 1503 | |
| CTA inner | 161 / 1479 | **Reference grid** 1318 centered |
| Mobile sections | ~37 / ~443 | 406 content + 37 gutter | |

---

## Intentional off-grid / full-bleed

| Element | Evidence |
|---|---|
| Hero photography | `1:264` extends past frame |
| Brown / gray bands | `1:104`, `1:105` width > 1640 |
| Portrait image | 1389px wide, x=128 |
| Card band overlap | Cards y=2307 overlap brown section ending ~3656 |

---

## Overlaps (negative margins)

| Overlap | Figma measure | Mechanism |
|---|---|---|
| Cards into brown band | Cards top 2307; brown section continues below | Negative margin-top on card row |
| CTA on white | Sits below gray forms section | Normal flow; no gap in Figma between members and CTA |

---

## Elementor / theme defaults to zero

- Root wrapper + all section containers: padding 0, gap 0 (per breakpoint).
- Widget spacing 0; theme `p,h1-h6,ul,figure` margins reset in `page-page-4.css`.
- No spacer widgets.
- Container direction explicit (column root; row only for true columns).

---

## Typography & colors (from `get_design_context`)

| Role | Family | Size / weight | Color | Transform |
|---|---|---|---|---|
| Body | Avenir Book | 22px / 20px mobile | `#58585a` | none |
| Eyebrow | Avenir Roman | 26px | `#b06d3e` | uppercase |
| H2 | Avenir Medium | 55px / 40px mobile | `#58585a` | capitalize |
| Nav | Avenir Roman/Heavy | 16px | `#58585a` / active `#b06d3e` | uppercase |
| CTA heading | Avenir Roman | 40px | `#f5f5f5` on `#b06d3e` | uppercase |
| Card titles | Avenir Medium | 28px / 26px mobile | `#58585a` | uppercase |
| Top bar | Avenir Book | 12px | `#ffffff` on `#b06d3e` | none |

**Font:** Figma uses **Avenir** (not Manrope). Load Avenir or approved fallback before Phase B.

**Primary brand:** `#b06d3e`; overlay `#b06d3ee6`; neutrals `#f5f5f5`, `#f8f8f8`, `#58585a`.