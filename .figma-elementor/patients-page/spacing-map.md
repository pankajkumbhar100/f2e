# Spacing map — patients-page

Frame references: **Desktop** `1:102` (1640×4722), **Mobile** `1:433` (480×7654).  
**Tablet:** URL points to mobile node only — no `Tablet_*` artboard found in metadata — **NOT VERIFIED** (see plan).

**Fallback (Figma MCP unavailable):** implementation spacing for parity with the approved reference build **p4** (post 113) is recorded in **`p4-measurements.md`** and **`p4-measurements-raw.json`** — prefer those Elementor/CSS values over re-guessing from this table when Figma cannot be read.

## Global grid (skill 6c)

| Token | Desktop | Mobile | Tablet (assumption) |
|---|---:|---:|---|
| Frame width | 1640 | 480 | 1024 viewport |
| `--container-max` | **1393px** (p4 build — post 113) | **406px** (mobile frame) | **65px** gutters (p4 tablet/mobile) |
| `--gutter-d` | **124px** / end **123px** (p4) | **65px** (p4) | **65px** (p4) |
| `--gutter-t` | — | — | **ASSUMED:** 48px |
| `--gutter-m` | — | 37px | 37px |

Elementor breakpoints: tablet ≤1024, mobile ≤767 (inputs.md).

## Spacing scale (distinct Figma values — px)

`8`, `11`, `13`, `22`, `27`, `36`, `47`, `50`, `60`, `67`, `72`, `75`, `95`, `102`, `120`, `130`, `161`, `197`, `224`, `265`, `379`, `411`, `447`, `559`, `596`

Define as CSS variables on `.page-patients-page` in Phase B; use only these where they match Figma gaps.

## Section vertical rhythm (desktop — from y positions)

| Section | Top (y) | Height | Notes |
|---|---:|---:|---|
| Top bar | 0 | 67 | Full bleed |
| Main header | 67 | 130 | Nav + logo + CTA |
| Hero | 197 | ~379 | Full-bleed image + overlay |
| Breadcrumb | 654 | 11 | Below hero |
| Intro copy | 785 | ~210+ | Two-column block starts |
| Intro photo | 1152 | 559 | Full-width within content |
| First visit block | 1796 | 411 | On brown field starting ~1471 |
| Cards row | 2307 | 447 | 3×424px cards + gutters |
| Forms block | 2898+ | ~608 | Heading, copy, button, imagery |
| Members | 3808 | 95 | |
| CTA band | 4051 | 224 | |

Gaps (derived): hero bottom ~576 → breadcrumb 654 ≈ **78px**; breadcrumb to intro 785−665 ≈ **120px** — treat as container padding/gap in Phase B, not theme margins.

## Section padding / gaps (desktop highlights)

| Section | Padding / gap | Source |
|---|---|---|
| Intro 2-col | Left col x≈120–152, right col x≈861, gap ≈**299px** between column starts | `1:118` vs `1:117` |
| First visit | Left block 548px wide; checklist area 677px at x=828 | `1:179` |
| Cards | 3 cards 424px wide; positions x=128, 609, 1093 → gaps **57px** and **60px** between card edges | card frames |
| CTA inner | Row gap between headline and button ≈ **119px** horizontal space in group | `1:109` |
| Header content | Logo x=124; nav cluster x=431–1117 | align to 161px gutter |

## Mobile stacking (from `1:433`)

| Section | Order | Side padding |
|---|---|---|
| Header + top | 0–228 | Full width 481 |
| Hero | 228–607 | Title x=63 |
| Breadcrumb | 685 | x=36 |
| Intro | 757–1225 | x=34–37 |
| Photo | 1315 | full width 481 |
| First visit | 1973+ | stacked checklist single column |
| Cards | 3089 / 3499 / 3909 | stacked, ~351px wide centered in ~406 inner |
| Forms | 5094+ | |
| Members | 5918 | |
| CTA | 6188 | |
| Footer | 6453 | full width |

Card vertical gaps (mobile): 3089 → 3499 ≈ **410px** includes card height + spacing — decompose in Phase B.

## Width map & layout outlines

### S0–S1 Header
- **Outer:** full width; top bar 67px; main header white.
- **Inner:** max 1318; logo left, nav center-right, appointment button 278×51 (`1:353`).
- **Columns:** utility row (address | email | phone) with vertical dividers (`Vector 44/45`).
- **Nav:** horizontal; dropdown chevrons on NEW PATIENT + services.
- **Text case:** nav mostly uppercase (`HOME`, `PAY YOUR BILL`); `services` lowercase in Figma.

### S2 Hero
- **Full-bleed** background photo + dark/warm overlay (`1:265`).
- **Inner:** centered title; scroll hint + circle arrow below.

### S3 Breadcrumb
- Single row; lowercase labels in Figma.

### S4 Intro
- **Row:** ~50% / ~50% at desktop (562px + 581px text blocks); stack on mobile.
- **Align:** left edges on container grid.

### S5 Photo
- **Span:** ~1389px wide image within section (slightly wider than 1318 — **edge exception**: bleeds within padded band; align left ~128).

### S6 First visit
- **Background:** full-width copper/brown with photo bleed (`1:103`–`1:105`).
- **Row:** copy left (~548px); checklist right 2-column grid of icon+text pairs (two logical columns of 3 items).

### S7 Cards
- **Row:** 3 equal cards 424px; icon top, title bottom, plus control centered below icon area.
- **Mobile:** column stack.

### S8 Forms
- **Row:** copy + CTA left (~562px); image right; smile vector overlaps middle (`1:253`) — **overlap** via negative margin per skill.
- **Mobile:** image then copy or stack per frame order (image at 4400, copy 5094).

### S9 Members
- **Row:** `members of:` + horizontal logo strip; grayscale logos in screenshot.

### S10 CTA
- Full-width copper bar; inner row headline + button (desktop); stacked (mobile).

### S11 Footer (mobile artboard; **also on desktop per approval**)
- Source frame: `1:659` (480×1201), y=6453 on `1:433`.
- **Desktop:** Same content; layout reflows to ~1318px inner (multi-column like mobile but wider). Browser Figma inspect if token gaps need confirmation — canvas may require login (**NOT VERIFIED** in agent browser).
- Blocks (top → bottom): logo (`1:661`); contact cluster (`1:721`); social (`1:784`); opening hours (`1:765`, 6 weekdays per Figma — no Tuesday); `pages` column (`1:741`); `Quick Links` (`1:749`); divider (`Vector 16`); copyright (`1:756`); `back to top` + arrow button (`1:757`).
- Footer background: `Rectangle 3468408` full width.

## Edge alignment table

| Section | Figma outer edges | Applied inner grid |
|---|---|---|
| Utility + header | Full bleed | Content aligns L/R at 161px inset |
| Hero | Full bleed | Title centered in viewport |
| Intro | 152px left text | Matches ~161 gutter |
| Smile photo | x=128, w=1389 | Slightly breaks strict 1318 — **intentional wider band** |
| First visit BG | Full bleed | Inner copy/checklist respect 1318 |
| Cards | x=128–1517 | Outer card row spans container |
| Forms | Mixed imagery to x=841+659 | Photo extends toward right gutter |
| Members | x=127–1503 | Near full container |
| CTA | Full bleed band | Inner 1318 |
| Footer (mobile) | Full width 480 | 37px side padding |

## Intentional off-grid / full-bleed

1. Hero background + overlay — edge to edge (`1:262`).
2. First-visit photographic background — extends past frame (`1:103` x=−87).
3. CTA copper band — full width (`1:106`).
4. Intro/feature photos wider than text column.

## Zeroing defaults (Phase B)

- Page wrapper + every container: `padding:0`, `gap:0` until Figma values applied.
- Reset theme margins on `p`, headings, lists inside `.page-patients-page`.
- Image widgets `display:block` to kill baseline gap.
- Nav menu: zero default widget spacing; set pointer/typography explicitly.
- No spacer widgets.