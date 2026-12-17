# Recheck log — patient (Phase D)

17 Dec 2026 — 1 pass (agent browser preview, desktop ~agent viewport, Elementor token URL).

**Legend:** Match | Fixed | Unresolved | NOT VERIFIED

## S2 Hero

| Check | Result | Notes |
|---|---|---|
| Content | Match | "New patients", scroll hint |
| Typography | NOT VERIFIED | Manrope in generated Elementor CSS |
| Colors/BG | NOT VERIFIED | Hero image from media clone |
| Spacing | NOT VERIFIED | vs spacing-map |
| Grid/edges | NOT VERIFIED | |
| Images | Match | Background renders |
| Responsive | NOT VERIFIED | |
| Links | NOT VERIFIED | scroll area |

## S3 Breadcrumb

| Check | Result |
|---|---|
| Content | Match | home / new patients |
| Links | NOT VERIFIED | `#` wiring not confirmed in UI |

## S4 Intro

| Check | Result | Notes |
|---|---|---|
| Content | Match | Eyebrow, H2, paragraphs |
| Layout | Unresolved | Preview shows overlapping text blocks — needs editor pass on column widths |
| Typography | NOT VERIFIED | |

## S5–S10 (photo, visit, cards, forms, members, CTA)

| Check | Result |
|---|---|
| Content headings | Match (snapshot) |
| Full spacing/width audit | NOT VERIFIED |
| Members grayscale | NOT VERIFIED (CSS class may be stripped with global classes) |
| Card `+` links | NOT VERIFIED |

## Theme scope

| Check | Result |
|---|---|
| No Elementor header/footer | Match |
| Theme nav "Home" active | NOT VERIFIED (theme menu is generic F2E demo, not Figma dental nav) |

## Pass count

1 pass — intro overlap **Unresolved**; Figma comparison **NOT VERIFIED**.

## Fixes applied this session

- Root column stack (MCP + `patient.css`)
- Invalid global classes stripped from JSON