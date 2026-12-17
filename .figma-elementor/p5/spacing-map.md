# Spacing map — p5

Frame references: **Desktop** `1:102` **`Desktop_New Patients`**, **Mobile** `1:433` **`Mobile_New Patients`**.  
**Tablet URL** uses the same node as mobile — no separate tablet artboard observed in browser overview.

**Measurement status:** Frame outer sizes **verified** in Figma browser (desktop **1640×4722**, mobile **480×7654**). Inner padding, gaps, and typography pixels are **NOT VERIFIED** (Figma MCP rate-limited). Values below marked *assumed* come from the same layout family as draft **p4** and must be re-measured in Phase B.

Elementor breakpoints: tablet ≤1024, mobile ≤767 (`inputs.md`).

## Global grid (skill 6c)

| Token | Desktop | Mobile | Tablet (assumption) |
|---|---:|---:|---|
| Frame width | **1640** | **480** | 1024 viewport |
| `--container-max` | *1318px assumed* (p4 inner) — **NOT VERIFIED** for `ZO2y5…` | *~406px inner* (480 − 2×37 gutter) — **NOT VERIFIED** | Same as mobile layout per shared node `1:433` |
| `--gutter-d` | *124px / 123px end* (*assumed* from p4) | *37–65px* (*assumed*) | *65px* (*assumed* p4 tablet) |
| `--gutter-t` | — | — | **ASSUMED:** follow mobile gutters unless user supplies tablet frame |
| `--gutter-m` | — | *37px* (*assumed*) | same |

Do **not** change Elementor Site Settings global layout width.

## Spacing scale (px) — partial, NOT VERIFIED

Distinct values to confirm in Figma: `8`, `11`, `13`, `22`, `27`, `36`, `47`, `50`, `57`, `60`, `67`, `72`, `75`, `95`, `102`, `119`, `120`, `130`, `161`, `197`, `224`, `265`, `299`, `379`, `411`, `424`, `447`, `559`, `596`.

Define once as CSS variables on `.page-p5` in Phase B.

## Elementor / theme defaults to zero (skill 6b)

On `.page-p5` root and every nested container before adding Figma values:

- Container padding **0**, gap **0**, widgets spacing **0**
- Theme margins on `p`, headings, lists, `figure`, buttons (scoped reset in `p5.css` once path resolved)
- `min-height` / empty spacers — none
- `img { display: block }` to kill baseline gap

One mechanism per gap (container gap **or** section padding, not both).

## Section vertical rhythm — desktop (NOT VERIFIED y/heights)

| Section | Notes |
|---|---|
| Top bar | ~67px height, full bleed |
| Main header | ~130px below top bar |
| Hero | Full-bleed image + overlay; title centered |
| Breadcrumb | Tight row under hero (~11px band in similar builds) |
| Intro | Two-column; gap between columns *~299px between column starts assumed* |
| Smile photo | Full content width band ~559px tall |
| First visit | Copper field; 2-col copy + 2×3 checklist grid |
| Cards | Three × ~424px wide cards with ~57–60px gutters |
| Forms | Photo + copy column; smile art overlap |
| Members | ~95px band |
| CTA | ~224px band |
| Footer | **Not on desktop artboard** — use p4 footer at all breakpoints |

## Mobile stacking (`1:433` — partial)

Order: header → hero → breadcrumb → intro → photo → first visit (stacked checklist) → cards (stacked) → forms → members → CTA → footer. Side padding *~34–37px* assumed from overview.

## Width map & layout outlines

### H — Header (p4 chrome, not in Figma desktop slice)

- **Outer:** full width; top bar + white nav row.
- **Inner:** max `--container-max`; logo left; nav horizontal; `Book An Appointment` ~278×51 button right.
- **Case:** mixed uppercase nav + lowercase `services`.

### B1 Hero

- Full-bleed background + warm overlay.
- Inner: centered title; scroll hint + icon below.

### B2 Breadcrumb

- Single row; lowercase labels.

### B3 Intro

- **Row:** ~50/50 columns desktop; stack mobile.
- Eyebrow + H2 left; two paragraphs right.

### B4 Photo

- Wide image; may bleed slightly past inner max — see edge table.

### B5 First visit

- Full-width brown/copper background with photo bleed.
- **Row:** copy left; checklist right in 2 columns × 3 rows.

### B6 Cards

- **Row:** three equal cards; icon top, title bottom, `+` control.

### B7 Forms

- **Row:** copy + button left; dentist photo right; smile vector overlap (*negative margin* — CSS helper).

### B8 Members

- Label + horizontal logo row (grayscale in design).

### B9 CTA

- **Row:** headline left; button right (stack on mobile).

### F1 Footer (p4 / mobile frame)

- Multi-column: contact, hours table, pages, quick links, legal, back-to-top.

## Edge alignment table

| Section | Figma outer edges | Applied in Phase B |
|---|---|---|
| Header / body sections | Align to shared `--container-max` + gutters | Match p4 edges for H/F; body per `1:102` |
| Hero BG | Full bleed | Full width outer container |
| First-visit brown band | Full bleed | Full width outer |
| B4 smile photo | Slightly wider than inner in similar builds | **Exception:** may extend ~left 128px — verify in Figma |
| Members / CTA | Inner edges on grid | Default grid |
| Footer (desktop) | Not in `1:102` artboard | p4 footer extrapolated at desktop width — **needs approval** |

## Intentional off-grid / full-bleed

| Element | Evidence |
|---|---|
| Hero background | Full viewport width in overview |
| First-visit photo wash | Extends under brown band |
| B7 smile illustration | Overlaps photo/forms boundary |