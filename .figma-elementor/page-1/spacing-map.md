# Spacing map — page-1

Frame widths: **Desktop 1640**, **Mobile 480**. No tablet frame — tablet values **assumed** (interpolate desktop→mobile between 1025px and 768px) unless approved.

## Spacing scale (distinct Figma values)

`8, 11, 12, 13, 14, 15, 16, 22, 24, 26, 36, 43, 50, 51, 57, 60, 67, 69, 76, 95, 102, 124, 130, 197, 224, 379, 559`

CSS variables on `.page-page-1` in Phase B (from measurements below).

## Global grid

| Token | Desktop (1640) | Tablet (assumed) | Mobile (480) |
|---|---|---|---|
| `--container-max` | **1393** | **894** (scale) | **415** (480−65×2) |
| `--gutter-d` / `--gutter-m` | **124** left, **123** right | **65** each side | **37–65** (content x≈37–61) |

Evidence desktop: photo `1:138` x=128 w=1389 → edges 128 / 1517; 1640−1517=123.

## Per-section spacing (desktop, y from frame top)

| Section | Top (y) | Height | Pad/gap notes |
|---|---|---|---|
| Utility bar | 0 | 67 | H padding ~124; icon row h 22 |
| Nav bar | 67 | 130 | Logo y=92; nav y=126 |
| Hero | 197 | 379 | Title block y=302; scroll row y=422; gap title→scroll ≈ **18** |
| Breadcrumb | 654 | 11 | Left **124**; gap after hero content ~**78** (654−576) |
| Intro | 785 | ~377 | Eyebrow→heading gap **43** (828−785); cols 120 vs 861, gap **179** |
| Wide photo | 1152 | 559 | Full bleed within gutters (128–1517) |
| First-visit overlay | 1471 | bleeds to ~3656 | Text block from **141** x, **1796** y |
| Cards row | 2307 | 447 | Card w **424**; gaps **57** & **60**; **overlap ↑ ~235px** into band |
| Forms block | 2898 | ~575 | Eyebrow→H **37**; H→body **22**; button top **3413** |
| Members | 3808 | 95 | Label left **258** (offset within row) |
| CTA | 4051 | 224 | Inner pad top **77**; row h **71** |

## Section gaps (desktop, between section outer bottoms/tops)

| Junction | Gap |
|---|---|
| Header → Hero | 0 (hero starts at 197, header ends 197) |
| Hero → Breadcrumb | ~78px |
| Breadcrumb → Intro | ~120px |
| Intro → Photo | ~188px |
| Photo → First-visit copy | ~85px to overlay text |
| Cards → Forms | **144** (2898−2754 card bottom) |
| Forms → Members | **223** (3808−3585 approx) |
| Members → CTA | **148** |

## Mobile differences (`1:433`)

| Area | Notes |
|---|---|
| Header | h ~233; menu icon 47×47 |
| Hero title | x=63, width 354 |
| Breadcrumb | y≈681 |
| Intro | stacked; body full width 354 |
| Photo | full width 481 |
| First visit + checklist | stacked; checklist single column |
| Cards | stack y≈3089, 3499, 3909; gap **~40** between cards |
| Forms | y≈5094 |
| Members | y≈5918 |
| CTA | y≈6188, h 265 |
| Footer | y≈6453 |

## Defaults to zero (Phase B)

- Root wrapper + all containers: padding 0, gap 0 first; then apply map.
- Theme margins on `p`, headings, lists, figures.
- Widget default margins; image inline gap (`display:block` on imgs).
- Empty min-heights; nested container padding stacking.
- Elementor column gap defaults when using explicit row gaps.

---

## Width map & layout outlines

### S1 — Header
- **Outer:** full bleed 1640.
- **Inner:** logo left ~124px; nav centered cluster ~431–1161; CTA right 1239px/278px wide.
- **Layout:** utility row 3 columns + social; nav row flex; **case:** uppercase nav labels.

### S2 — Hero
- **Outer:** full bleed; image + brown overlay full width.
- **Inner:** centered title ~531px wide block at x=554.
- **Layout:** column — H1, scroll hint + circle arrow.

### S3 — Breadcrumb
- **Inner:** left 124px; row home + chevron + new patients.

### S4 — Intro
- **Inner:** two columns — left **562px** (120–682), right **581px** (861–1442); **~43% / 57%** of container.
- **Align:** tops aligned ~785.

### S5 — Photo strip
- **Inner:** spans container width 1389.

### S6 — First visit band
- **Outer:** full bleed photo + color overlays.
- **Inner:** left text **548px**; right checklist **677px** starting 828px; checklist **2 columns** with 38px icons + text; **capitalize** list labels.

### S7 — Cards
- **Inner:** three **424px** equal cards; icons centered; + button bottom center per card.
- **Overlap:** cards sit **on** brown band (negative margin up).

### S8 — Forms
- **Inner:** left text **562px**; right image column ~659px + illustration.
- **Layout:** two columns desktop; stacked mobile.

### S9 — Members
- **Inner:** horizontal logo row spanning container; rule + “members of:” left.

### S10 — CTA
- **Outer:** full bleed brown bar 224px.
- **Inner:** heading left; button right (desktop); stacked centered mobile.

### S11 — Footer (mobile frame)
- **Inner:** single column blocks → multi-column for hours/pages/quick links per mobile layout.
- **Desktop frame:** **footer not present** — show footer below CTA only at mobile breakpoint per `1:433` unless you approve desktop footer from mobile artboard.

---

## Edge alignment table

| Section | Figma left edge | Figma right edge | Applied container edges |
|---|---|---|---|
| Header utility | 124 | ~1513 (social) | 124 / 1517 |
| Nav + logo | 124 | 1517 (CTA) | 124 / 1517 |
| Breadcrumb | 124 | — | 124 |
| Intro | 120 | 1442 | 124 / 1517 |
| Photo | 128 | 1517 | 128 / 1517 (span) |
| First visit copy | 141 | 1505 | 124 / 1517 |
| Cards | 128 | 1517 | 124 / 1517 |
| Forms | 152 | 1500 | 124 / 1517 |
| Members | 127 | 1503 | 124 / 1517 |
| CTA content | 161 | 1479 | 124 / 1517 |
| Footer (M) | 37–39 | 443 | 37 / 443 (65 gutter) |

## Intentional full-bleed / off-grid

| Element | Evidence |
|---|---|
| Hero background photo | Extends past 1640 (`1:264` wider than frame) |
| First-visit background people photo | x=−87, w=1727 |
| Brown overlays `1:104`–`1:105` | Wider than frame |
| CTA bar background | x=0 w=1640 |
| Mobile photos | x=−1 or negative offset |