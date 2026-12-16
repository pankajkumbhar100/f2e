# Spacing map — New Patients (Phase A)

Sources: **browser Dev Mode** on P4D node `251:6116` (partial); layout geometry from related `Desktop_New Patients` metadata (`1640×4722`) used only where marked **assumption** (10px frame width delta).

## Global grid

| Token | Desktop 1650 (`251:6116`) | Tablet **and** mobile (≤1024 / ≤767) |
|---|---|---|
| Figma source | Node `251:6116` | Node **`411:2228`** only (same layout for both breakpoints — **approved**) |
| Frame width | **1650px** (browser Dev Mode) | Artboard width **NOT VERIFIED** (browser capture failed); structure per mobile frame |
| `--container-max` | **~1318px** (assumption) | Per mobile frame in Phase B Dev Mode |
| `--gutter-d` | **~166px** | Per mobile frame |
| Hero height | **~387px** (Dev Mode **386.55px**) | Per mobile frame |

## Colors (desktop, partial Dev Mode)

| Token | Value | Verified |
|---|---|---|
| Hero overlay | `#B06D3E` @ **70%** opacity | **Yes** (Dev Mode) |
| Brand orange (buttons, eyebrows) | `#B06D3E` (likely) | Partial |
| Nav bar grey | ~`#F5F5F5` | NOT VERIFIED |
| Body text grey | ~`#58585A` | NOT VERIFIED |
| Brown band overlay | Match faces band in Figma | NOT VERIFIED (measure in Phase B) |

## Section order (build stack)

1. Header utility (orange) — height **NOT VERIFIED** (estimate ~67px from sibling project)
2. Header main (grey) — **NOT VERIFIED** (~130px)
3. Hero — **387px** tall; **0 gap** to header
4. Breadcrumb
5. Intro 2-column
6. Woman photo (8px radius; negative bottom margin into band)
7. Brown faces band (full-bleed BG + single overlay container; **no band copy**)
8. Three cards (negative top margin into band)
9. Card `+` controls (negative margin on bottom edge)
10. New Patient Forms (light grey)
11. Members row + grayscale + fade masks
12. Orange CTA bar
13. Footer (grey + bottom row)

## Overlaps (negative margin only — no absolute positioning)

| Junction | Treatment |
|---|---|
| Photo → brown band | Negative `margin-bottom` on photo container |
| Cards → brown band | Negative `margin-top` on card row |
| `+` icons → section below | Negative margin on icon row |

## Spacing scale

Distinct values: **NOT VERIFIED** for P4D — finalize in Dev Mode during Phase B. Assumed reuse from dental template: `8, 16, 24, 37, 43, 72, 124, 161, 166, 447` (±2px).

## Responsive

| Topic | Desktop | Mobile | Verified |
|---|---|---|---|
| Intro | 2 columns | Stack | Assumption (no P4D mobile capture) |
| Cards | 3 columns, one-line titles | Stack | Assumption |
| Forms | Copy left, photo right | Stack | Assumption |
| Header nav | Single row, no wrap ≥1280px | Hamburger pattern | §0 + assumption |
| Footer | 4 columns (§0) | Stack columns | NOT VERIFIED |

## Tablet and mobile (approved)

At **≤1024px (tablet)** and **≤767px (mobile)**, use the **same** layout as Figma node **`411:2228`** — no desktop→tablet interpolation. Fine-tune only where Elementor breakpoints need duplicate responsive settings on the same mobile rules.

## Edge alignment

| Section | Width type | Notes |
|---|---|---|
| Header bars | Full bleed outer + inner grid | Same gutter as body |
| Hero BG | Full bleed | Inner title on shared grid |
| Intro / breadcrumb | Boxed content | |
| Woman photo | Spans content width (~full container) | §4 |
| Faces band | Full bleed image + overlay | |
| Cards | Span container | Equal thirds desktop |
| CTA | Full bleed orange | Inner boxed text + button |
| Footer | Full bleed grey | 4-col inner |