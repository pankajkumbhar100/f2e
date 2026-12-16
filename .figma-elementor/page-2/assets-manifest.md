# Assets manifest — page-2

Status: **planned** (Phase A). Export in Phase B unless an existing theme file is **visually verified** identical (per user directive). Prefer theme files below before new exports or placeholders.

**Figma MCP export:** **NOT VERIFIED** this session (Starter plan rate limit). Phase B should retry `download_assets` / browser-assisted export.

## Local theme assets (same design nodes — candidate reuse)

| Figma node / role | Existing file | Dimensions | Phase B action |
|---|---|---|---|
| LOGO `1:292` / mobile `1:661` | `page-1-logo.svg`, `page-1-logo.png`, `page-1-logo-mark.svg` | SVG/PNG per file | Reuse after side-by-side check; register in ML as copy for `page-2` if required |
| Hero bg `AdobeStock_279126956` | `page-1-hero.jpg` | 1920×1083 | Reuse |
| Intro smile photo `1:138` | `page-1-intro-smile.png` | 1389×559 | Reuse |
| First-visit band bg | `page-1-firstvisit-bg.jpg` | 1920×1254 | Reuse (verify crop vs Figma) |
| Card icons insurance/financing/specials | `page-1-icon-insurance.svg`, `page-1-icon-financing.svg`, `page-1-icon-specials.svg` | ~170×146 | Reuse |
| Forms illustration | (vector in Figma `1:253`) | — | Export SVG or rebuild from export; no single local file |
| Forms photo `1:261` | `page-1-forms-patient.png` | 659×596 | Reuse |
| Members composite row | `page-1-members.png` | 1378×95 | Reuse (contains logo strip) |
| Checkmark icons | (Figma `checked (1)`) | 38–44px | Export SVGs as `page-2-icon-check.svg` or reuse if `page-1` check exports exist |

## Full inventory (by section)

| Node id | Layer name | Section | Type | Figma size (approx) | Breakpoints | Export? |
|---|---|---|---|---|---|---|
| 1:264 | AdobeStock_279126956 | Hero | Photo BG | 1660×925 crop | D | planned |
| 1:292 | LOGO | Header | SVG/logo | 229×80 | D/T/M | planned / reuse |
| 1:359 | Layer 2 | Header CTA | Icon | 15×15 | D/M | planned |
| 1:138 | AdobeStock_422265425 | Intro photo | Photo | 1389×559 | D; M `1:534` 481×559 | planned / reuse |
| 1:103 | young-people-relaxing | First visit | Photo BG | 1727×1071 | D/M | planned / reuse bg file |
| 1:104–105 | Rectangles | First visit | Overlay fills | — | D/M | CSS overlay |
| 1:188–216 | checked icons | First visit | Icon | 38×38 | D/M | planned |
| 1:226, 1:159, 1:143 | Union | Cards | SVG icon | ~145×146 | D/M | reuse page-1 icons |
| 1:222–150 | Card panels | Cards | Shape/fill | 424×447 | D; M stacked | CSS + optional PNG |
| 1:239, 1:240, 1:245 | Ellipse/+ | Cards | UI icon | ~48px | D/M | export SVG |
| 1:253–260 | Layer_1 vectors | Forms | Illustration | 374×504 | D | export SVG |
| 1:261 | AdobeStock_311198389 | Forms | Photo | 659×596 | D/M | reuse |
| 1:133–132 | member logos | Members | Raster | various | D/M | reuse `page-1-members.png` or split exports |
| 1:262–265 | Hero stack | Hero | — | — | D | see hero bg |

## Placeholder risk

| Asset | Risk | Reason |
|---|---|---|
| Forms vector `1:253` | Medium | Complex vector; may need Figma export when MCP available |
| Individual member logos | Low | Covered by `page-1-members.png` if composite matches |
| Social / utility icons | Low | Small SVGs from Figma export |
| Nav chevrons | Low | Elementor icon font or exported SVG |

**No stock or remote placeholders** unless export fails; then local grey `placeholder-*` per skill.

## Max upload

WordPress max upload **2 MB** — compress JPGs if export exceeds limit.