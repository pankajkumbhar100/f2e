# Spacing map — p6

Frame references: **Desktop** `1:102` (**1640×4722**), **Mobile** `1:433` (**480×7654**).  
**Tablet:** URL uses mobile node `1:433` — no separate tablet artboard — tablet values **ASSUMED** at 1024px viewport (see below).

**Provenance:** Frame dimensions and node positions from Patients-Page Figma metadata (captured when MCP was available on prior work). **NOT re-verified** via MCP on 17 Dec 2026 (Starter rate limit). Phase B cross-check with `download_assets` / browser when access returns.

## Global grid (skill 6c)

| Token | Desktop | Mobile (`1:433`) | Tablet (assumption) |
|---|---:|---:|---|
| Frame width | **1640** | **480** | Viewport **1024** |
| `--container-max` | **1393px** | **406px** inner content | Scale between D/M |
| `--gutter-d` | **124px** left / **123px** right | **65px** sides (mobile uses **37px** in some bands — see mobile table) | **48px** assumed |
| `--gutter-t` | — | — | **48px** **ASSUMED** |
| `--gutter-m` | — | **37px** (intro/hero text) | **37px** |

Elementor breakpoints: tablet ≤**1024**, mobile ≤**767** (`inputs.md`).

## Spacing scale (distinct px from Figma)

`8`, `11`, `13`, `22`, `27`, `36`, `47`, `50`, `60`, `67`, `72`, `75`, `95`, `102`, `120`, `130`, `161`, `197`, `224`, `265`, `379`, `411`, `447`, `559`, `596`

Define on `.page-p6` in `p6.css`; use only mapped values in Elementor.

## Section vertical rhythm (desktop — y from `1:102`)

| Section | Top y | Height | Notes |
|---|---:|---:|---|
| Top bar | 0 | 67 | Full bleed |
| Main header | 67 | 130 | Logo + nav + CTA |
| Hero | 197 | ~379 | Full-bleed image |
| Breadcrumb | 654 | 11 | Below hero |
| Intro copy | 785 | ~210+ | Two columns |
| Intro photo | 1152 | 559 | Wide image |
| First visit band | ~1471 / 1796 | 411 | Brown field + checklist |
| Cards row | 2307 | 447 | 3×424px cards |
| Forms block | 2898+ | ~608 | Copy + image overlap |
| Members | 3808 | 95 | |
| CTA band | 4051 | 224 | |
| Footer | (on `1:433` only) | — | Reflow on desktop |

Derived gaps: breadcrumb to intro ≈ **120px**; treat as container padding/gap, not theme margins.

## Section padding / gaps (desktop highlights)

| Section | Measurement | Source |
|---|---|---|
| Intro 2-col | Col starts ~120–152 vs ~861 → gap ≈ **299px** | `1:118` / `1:117` |
| First visit | Left ~548px; checklist ~677px @ x=828 | `1:179` |
| Cards | 424px wide @ x=128, 609, 1093 → gaps **57px**, **60px** | card frames |
| CTA inner | Headline to button ≈ **119px** | `1:109` |
| Header | Logo x≈124; nav cluster x=431–1117 | align to gutter |

## Mobile stacking (`1:433`)

| Section | y range | Side padding |
|---|---|---|
| Header | 0–228 | Full 481px |
| Hero | 228–607 | Title x≈63 |
| Breadcrumb | 685 | x≈36 |
| Intro | 757–1225 | x≈34–37 |
| Photo | 1315 | full width |
| First visit | 1973+ | Single-column checklist |
| Cards | 3089 / 3499 / 3909 | Stacked ~351px wide |
| Forms | 5094+ | |
| Members | 5918 | |
| CTA | 6188 | |
| Footer | 6453 | |

Card stack spacing: ≈**410px** between card tops includes card height — decompose in Phase B.

## Width map & layout outlines

### S0–S1 Header (from p4 chrome)
- **Outer:** full width; top bar **67px**; main nav **130px** white row.
- **Inner:** max **~1318–1393** content; logo left; horizontal nav; appointment button **~278×51**.
- **Utility row:** address | email | phone with dividers; social right.
- **Widget map:** `e-flexbox` rows, `e-paragraph`, `e-svg`, `e-image` (logo).
- **Active nav:** `NEW PATIENTS` (preview) — style in Phase B.

### S2 Hero
- **Full-bleed** photo + overlay.
- **Inner:** centered title; scroll hint + arrow below.
- **Widgets:** container BG + `e-heading`, `e-paragraph`, `e-svg`.

### S3 Breadcrumb
- Single row; lowercase in Figma (`home` / `new patients`); set `text-transform` explicitly.

### S4 Intro
- **Desktop:** ~50/50 columns (562px + 581px text blocks).
- **Mobile:** stack; eyebrow + H2 + paragraphs.

### S5 Photo
- **Span:** ~1389px wide within section — **edge exception:** aligns ~128px from frame left, slightly wider than strict inner grid.

### S6 First visit
- **Full-width** copper/brown + background photo.
- **Row:** copy left; **2×3** icon+text checklist grid on right (desktop).
- **Mobile:** stack checklist single column.

### S7 Cards
- **Row:** 3 equal **424px** cards; icon top, title bottom, `+` control.
- **Mobile:** column stack.

### S8 Forms
- **Row:** copy + button left; photo right; smile vector **overlaps** (`1:253`) — negative margin per skill.
- **Mobile:** image then copy (y order on `1:433`).

### S9 Members
- Label + horizontal **grayscale** logo strip (`e-image`).

### S10 CTA
- Full-width copper bar; headline + button (row desktop, stack mobile).

### S11 Footer (p4 chrome + `1:659`)
- Logo, contact cluster, social, hours (6 weekdays), pages column, quick links, divider, copyright, back-to-top.
- **Desktop:** multi-column reflow at shared container width.

## Edge alignment table

| Section | Figma outer left/right (desktop) | Applied inner edges | Notes |
|---|---|---|---|
| Utility / header | Content x≈124–1516 | `--container-max` + `--gutter-d` | Match p4 |
| Hero | Full bleed | Inner title centered | BG breaks grid |
| Breadcrumb | x≈128 | Standard grid | |
| Intro columns | 120–861 / 861–1440 | Standard grid | |
| Intro photo | x≈128, w≈1389 | **Exception:** wider than 1318 inner | See S5 |
| First visit | Full bleed BG; inner cols 128 / 828 | Standard + internal splits | |
| Cards | x=128, 552, 1036 effective | 3×424 + gaps | |
| Forms | Split ~562 / image right | Smile overlap internal | |
| Members / CTA | Standard grid | | |
| Footer | Full bleed brown; inner columns | p4 alignment | |

## Intentional off-grid / full-bleed (Figma evidence)

| Element | Evidence |
|---|---|
| Hero background photo | Edge-to-edge behind header overlap |
| First-visit background image | Full-width band |
| Intro / hero photos | Wider than min inner container |
| CTA copper band | Full viewport width |

## Elementor/theme defaults to zero (Phase B)

- Page root + every container: `padding: 0`, `gap: 0` then add Figma values.
- Widget spacing default.
- Theme margins on typography (`p`, headings, lists).
- Image baseline gap (`display: block` on images in `p6.css` reset).
- Theme page title / `.entry-content` padding — hide theme header/footer if p4 chrome duplicates (`inputs.md`).

## Reference screenshots (this run)

- `.figma-elementor/p6/p6-reference-narrow-top.png`
- `.figma-elementor/p6/p6-reference-mobile-scroll.png`

Render at **1640** desktop full-page — **NOT VERIFIED** (partial scroll captures only).