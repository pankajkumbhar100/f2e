# Approvals — p6

**Status:** **Phase A approved** (17 Dec 2026, user confirmation).

## Blocking — resolved

- [x] Approve Phase A plan, spacing/grid, and component mapping → **`/phase-b` cleared**.
- [x] **Tablet + mobile:** both use Figma node **`1:433`** (no separate tablet frame).
- [x] **Active nav:** **`NEW PATIENTS`** on p4 chrome.

## Data for Phase B

| Item | Decision |
|---|---|
| Breadcrumb / CTA / card `+` / forms button URLs | **Keep empty** (no `href`; decorative or non-linked controls unless Elementor requires a placeholder — use `#` only if the builder blocks empty links, and log in `build-log.md`) |
| `Book An Appointment` | Empty URL |
| `NEW PATIENT FORMS` | Empty URL |
| Card `+` controls | Empty URL (decorative unless Figma implies otherwise) |

## Non-blocking assumptions

- [x] **Typography:** Avenir → **Manrope** fallback.
- [x] **Tablet gutters:** **48px** assumed where only `1:433` exists.
- [x] **Desktop footer:** Mobile artboard `1:659` content, reflowed at desktop container width.
- [x] **Opening hours:** **No Tuesday** — reproduce as designed (intentional).

## Next step

Run **`/phase-b`** to create draft page `p6`, export assets, and build.