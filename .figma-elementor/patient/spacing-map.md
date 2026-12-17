# Spacing map — patient

**Frames:** Desktop `1:102` (1640×4722), Mobile `1:433` (480×7654).  
**Tablet:** URL uses node `1:433` only — **no separate tablet artboard** in archive — **NOT VERIFIED**.

**Provenance:** Positions/spacing from Figma metadata captured during prior inspect of these nodes. **NOT VERIFIED** live in this run (MCP rate limit). **Implementation fallback:** read-only archive at `.figma-elementor/patients-page/p4-measurements.md` and `p4-measurements-raw.json` (same design; post **113** reference build).

**Wrapper class (Phase B):** `.page-patient`

## Global grid (skill 6c)

| Token | Desktop | Mobile | Tablet (assumption) |
|---|---:|---:|---|
| Frame width | 1640 | 480 | 1024 viewport |
| `--container-max` | **1393px** (p4 / archive) | **406px** inner content | **1393px** max with **65px** gutters |
| `--gutter-d` | **124px** (start), **123px** (end) | **65px** (p4 mobile CSS) | **65px** |
| `--gutter-t` | — | — | **ASSUMED:** match p4 **65px** unless Figma re-read differs |
| `--gutter-m` | — | **37px** (mobile frame side padding in archive) | **37px** at ≤767 |

Elementor breakpoints: tablet ≤1024, mobile ≤767 (`inputs.md`).

**Do not** change Elementor Site Settings global layout width.

## Spacing scale (distinct px — archive)

`8`, `11`, `13`, `22`, `27`, `36`, `47`, `50`, `60`, `67`, `72`, `75`, `95`, `102`, `120`, `130`, `161`, `197`, `224`, `265`, `379`, `411`, `447`, `559`, `596`

Define once as CSS variables on `.page-patient` in `patient.css`.

## Section vertical rhythm (desktop — y positions, archive)

| Section | Top (y) | Height | In Elementor page? |
|---|---:|---:|---|
| Top bar + header | 0–197 | 197 | **No** (theme) |
| Hero | 197 | ~379 | **Yes** |
| Breadcrumb | 654 | 11 | **Yes** |
| Intro copy | 785 | ~210+ | **Yes** |
| Intro photo | 1152 | 559 | **Yes** |
| First visit | ~1471–2307 | 411+ | **Yes** |
| Cards row | 2307 | 447 | **Yes** |
| Forms | 2898+ | ~608 | **Yes** |
| Members | 3808 | 95 | **Yes** |
| CTA band | 4051 | 224 | **Yes** |
| Footer (mobile artboard) | 6453+ | — | **No** (theme) |

Inter-section gaps (examples): hero→breadcrumb ~**78px**; breadcrumb→intro ~**120px** — apply via container padding/gap, not theme margins.

## Section padding / gaps (highlights)

| Section | Desktop | Mobile (archive) |
|---|---|---|
| Intro 2-col | Col starts ~152 / ~861; gap ~**299px** | Stack; side ~**34–37px** |
| First visit | Copy ~548px; checklist grid ~677px at x=828 | Single-column checklist |
| Cards | 424px wide ×3; gaps **57px** / **60px** | Stack; card ~351px wide |
| Forms | Copy ~562px; photo right; smile overlap | Image above copy (y order) |
| CTA inner | Headline + button horizontal gap ~**119px** | Stack |

## Width map & layout outlines (in scope)

### S2 Hero
- **Outer:** full width; BG photo + color overlay (`1:265`).
- **Inner:** centered uppercase title; scroll hint below with icon.
- **Layout:** one column, center-aligned.

### S3 Breadcrumb
- **Row:** `home` › `new patients`; lowercase in Figma.
- **Align:** left to content gutter.

### S4 Intro
- **Row (desktop):** ~50/50 columns (562px + 581px text blocks); **stack on mobile**.
- **Align:** left edges on grid.

### S5 Photo
- **Span:** ~1389px wide within band (wider than strict 1318 — see edge table).
- **Image:** cover, no stretch.

### S6 First visit
- **BG:** full-width copper field + photo bleed (`1:103` may extend past frame left).
- **Row:** copy left; checklist right as 2×3 icon+text grid (desktop); stack (mobile).

### S7 Cards
- **Row:** 3 equal 424px cards; icon top, title, `+` control (desktop).
- **Mobile:** vertical stack (~410px section spacing including card height).

### S8 Forms
- **Row:** copy + button left; photo right; smile vector **overlaps** (`1:253`) — negative margin helper in CSS.
- **Mobile:** photo then copy per frame order.

### S9 Members
- **Row:** `members of:` + horizontal logos; optional CSS grayscale.

### S10 CTA
- Full-width copper band; headline + `Book An Appointment` button (row desktop, stack mobile).

## Edge alignment table

| Section | Figma outer edges | Applied inner grid |
|---|---|---|
| Hero | Full bleed | Title centered in viewport |
| Breadcrumb | Inset with intro | ~124px / 37px gutters |
| Intro | ~152px left text | Matches gutter token |
| Smile photo | x≈128, w=1389 | **Wider than `--container-max`** — intentional band |
| First visit BG | Full bleed | Inner copy/checklist on grid |
| Cards | x=128–1517 | Span container width |
| Forms | Photo extends toward right | Overlap inside container |
| Members | x≈127–1503 | Near full container |
| CTA | Full bleed band | Inner max 1393px |

## Intentional full-bleed / off-grid

1. Hero background + overlay (`1:262`).
2. First-visit photo background (`1:103`, x=−87 in archive).
3. CTA copper band (`1:106`).
4. Intro/feature photo wider than text column.

## Zeroing defaults (Phase B)

- Root `.page-patient` container: `column`, width 100%, padding 0, gap 0, stretch.
- Every nested container: padding 0, gap 0 before Figma values.
- Theme margins on `p`, `h1–h6`, `ul`, `figure`, buttons inside wrapper — reset in `patient.css`.
- Widget default spacing: 0; use container gap only.
- Images: `display:block`; no spacer widgets; no compensating negative margins except documented overlaps.
- **Theme** may still render its own header/footer — page content starts below theme header (verify no double padding on `.entry-content`).