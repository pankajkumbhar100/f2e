# Assets manifest — p5

Figma file: `ZO2y5GIw7FYELoF4chZlcu`. Inventory from browser frame overviews + expected layer names consistent with nodes `1:102` / `1:433`. **Node-level export not run** (Figma MCP rate-limited). Phase B: exported via **copy from p4** → `p5-patients-*` (Figma MCP rate-limited).

Theme folder: `wp-content/themes/ipsum/assets/images/`. Use filenames `p5-<section>-<element>.<ext>`. **Do not overwrite** existing theme files (including unrelated `p5.css` contact-page assets if any).

## Raster photos / backgrounds

| Node (ref) | Layer name (typical) | Section | Approx size (desktop) | Breakpoints | Format | Status |
|---|---|---|---:|---|---|---|
| Hero BG | AdobeStock_279126956 1 | Hero | ~1660×925 | D/T/M | JPG | **exported** → `p5-patients-hero-patients.jpg` (copy p4) |
| Intro photo | AdobeStock_422265425 1 | Intro smile | ~1389×559 | D + M | JPG | planned |
| First-visit BG | young-people-relaxing… | First visit | ~1727×1071 | D + M | JPG | planned |
| Forms photo | AdobeStock_311198389 1 | Forms | ~659×596 | D + M | JPG | planned |

## Logos & marks

| Node (ref) | Layer | Section | Format | Status |
|---|---|---|---|---|
| LOGO | LOGO | Header/footer (p4 chrome) | SVG | planned |
| Members | e7c58f_…, logo-header, ncdental-logo, agd-logo_…, Group 1000006432 | Members bar | PNG/SVG | planned |

## Icons & UI vectors

| Layer / role | Section | Notes | Status |
|---|---|---|---|
| Union (×3) | Cards A/B/C | Boolean → SVG via `download_assets` | planned |
| checked (1) * | Checklist | ~38px D / 44px M | planned |
| Layer_1 | Forms smile art | Composite vector | planned |
| Arrows / chevrons | Scroll, buttons, nav | SVG | planned |
| Phone / map / email | Top bar | SVG | planned |
| Social cluster | Top + footer | SVG/PNG | planned |
| Plus / ellipse controls | Cards | SVG | planned |

## Header/footer assets

Reuse **p4** (post 113) Media Library / theme paths where visually identical to Figma exports; otherwise re-export from this file key in Phase B.

## Export tooling

| Tool | Available |
|---|---|
| Figma MCP `download_assets` | Yes, when rate limit resets |
| Browser fallback | No bulk export |

## Placeholder risk

| Risk | Reason |
|---|---|
| **Low** for named AdobeStock / LOGO layers | Standard export path when MCP works |
| **Medium** until MCP works | Cannot confirm node IDs in `ZO2y5GIw7FYELoF4chZlcu` match prior Patients-Page file |
| **No stock/AI placeholders** unless export fails | Report in Phase B |